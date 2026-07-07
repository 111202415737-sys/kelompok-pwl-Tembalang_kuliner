<?php

namespace App\Controllers;

use App\Models\CulinaryPlaceModel;

/**
 * Utility endpoints shared across the place-CRUD flows that live in
 * ContributorController (contributor) and Admin\Places (admin). Creating,
 * editing and deleting a place is intentionally NOT duplicated here.
 */
class Places extends BaseController
{
    protected $placeModel;

    public function __construct()
    {
        $this->placeModel = new CulinaryPlaceModel();
    }

    /**
     * Geocode a free-text address via OpenStreetMap Nominatim.
     * Used by the add/edit place forms to auto-fill coordinates.
     */
    public function geocode()
    {
        $query = $this->request->getGet('address');
        if (empty($query)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Query pencarian kosong']);
        }

        $client = \Config\Services::curlrequest();

        // Tahap 1: Pencarian Spesifik (Ditambah Tembalang, Semarang)
        $specificQuery = $query . ' Tembalang, Semarang';
        $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($specificQuery) . '&format=json&addressdetails=1&limit=1';

        try {
            $response = $client->request('GET', $url, ['headers' => ['User-Agent' => 'KulinerUdinusApp/1.0']]);
            $result   = json_decode($response->getBody(), true);

            if (!empty($result)) {
                return $this->response->setJSON($this->formatGeocodeResult($result[0], 'specific'));
            }

            // Tahap 2: Fallback (Cari berdasarkan nama/query asli saja + Tembalang)
            $fallbackQuery = $query . ' Tembalang';
            $urlFallback   = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($fallbackQuery) . '&format=json&addressdetails=1&limit=1';

            $responseFallback = $client->request('GET', $urlFallback, ['headers' => ['User-Agent' => 'KulinerUdinusApp/1.0']]);
            $resultFallback   = json_decode($responseFallback->getBody(), true);

            if (!empty($resultFallback)) {
                return $this->response->setJSON($this->formatGeocodeResult($resultFallback[0], 'fallback'));
            }

            return $this->response->setJSON(['status' => 'error', 'message' => 'Lokasi tidak ditemukan. Silakan input koordinat manual atau cek ejaan.']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghubungi service geocoding']);
        }
    }

    private function formatGeocodeResult(array $result, string $method): array
    {
        $addr = $result['address'] ?? [];

        return [
            'status'      => 'success',
            'method'      => $method,
            'lat'         => $result['lat'],
            'lon'         => $result['lon'],
            'display_name'=> $result['display_name'] ?? null,
            'kecamatan'   => $addr['suburb'] ?? $addr['city_district'] ?? $addr['town'] ?? null,
            'kota'        => $addr['city'] ?? $addr['county'] ?? null,
            'provinsi'    => $addr['state'] ?? null,
            'kode_pos'    => $addr['postcode'] ?? null,
            'negara'      => $addr['country'] ?? 'Indonesia',
        ];
    }

    /**
     * Contributor/owner reports their place as permanently closed. Kept as
     * "pending" so an admin reviews and confirms the closure rather than it
     * disappearing from the catalog unilaterally.
     */
    public function reportClosed(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place || (int) $place['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $this->placeModel->update($id, [
            'status'      => 'pending',
            'description' => $place['description'] . "\n\n[LAPORAN TUTUP PERMANEN OLEH KONTRIBUTOR]",
        ]);

        return redirect()->back()->with('success', 'Laporan tutup sudah dikirim ke admin untuk ditinjau.');
    }

    /**
     * Immediate hide (owner/admin only) - hides the place from listings
     * right away, no admin review needed.
     */
    public function markClosed(int $id)
    {
        $place = $this->placeModel->find($id);

        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tempat tidak ditemukan');
        }

        if ((int) $place['user_id'] !== (int) session()->get('user_id') && session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses.');
        }

        $this->placeModel->update($id, ['is_permanently_closed' => true]);

        return redirect()->back()->with('success', 'Tempat ditandai sebagai tutup permanen.');
    }
}
