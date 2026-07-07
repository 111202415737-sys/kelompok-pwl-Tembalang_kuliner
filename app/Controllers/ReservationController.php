<?php

namespace App\Controllers;

use App\Libraries\WahaService;
use App\Models\CulinaryPlaceModel;
use App\Models\ReservationModel;
use App\Models\UserModel;

class ReservationController extends BaseController
{
    protected ReservationModel $reservationModel;
    protected CulinaryPlaceModel $placeModel;
    protected WahaService $waha;

    public function __construct()
    {
        $this->reservationModel = new ReservationModel();
        $this->placeModel       = new CulinaryPlaceModel();
        $this->waha             = new WahaService();
    }

    /**
     * "Riwayat Reservasi" - list of the logged-in user's reservations.
     */
    public function index()
    {
        $data = [
            'title'        => 'Riwayat Reservasi',
            'reservations' => $this->reservationModel->getUserReservations((int) session()->get('user_id')),
        ];

        return view('reservations/index', $data);
    }

    public function create(int $placeId)
    {
        $place = $this->placeModel->find($placeId);

        if (!$place || $place['status'] !== 'approved') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tempat kuliner tidak ditemukan');
        }

        return view('reservations/create', ['title' => 'Reservasi Tempat', 'place' => $place]);
    }

    public function store(int $placeId)
    {
        $place = $this->placeModel->find($placeId);

        if (!$place || $place['status'] !== 'approved') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tempat kuliner tidak ditemukan');
        }

        $rules = [
            'reservation_date' => 'required|valid_date',
            'reservation_time' => 'required',
            'party_size'       => 'required|is_natural_no_zero|less_than_equal_to[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $reservationId = $this->reservationModel->insert([
            'reservation_code'  => $this->reservationModel->generateCode(),
            'user_id'           => session()->get('user_id'),
            'culinary_place_id' => $placeId,
            'reservation_date'  => $this->request->getPost('reservation_date'),
            'reservation_time'  => $this->request->getPost('reservation_time'),
            'party_size'        => $this->request->getPost('party_size'),
            'notes'             => $this->request->getPost('notes'),
            'status'            => 'pending',
        ], true);

        if (!$reservationId) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat reservasi, silakan coba lagi.');
        }

        $reservation = $this->reservationModel->find($reservationId);
        $user        = (new UserModel())->find(session()->get('user_id'));

        $this->waha->sendMessage(
            $user['phone'] ?? null,
            "📅 Reservasi dibuat!\nKode: {$reservation['reservation_code']}\nTempat: {$place['name']}\nTanggal: {$reservation['reservation_date']} {$reservation['reservation_time']}\nJumlah orang: {$reservation['party_size']}\n\nSelesaikan pembayaran biaya booking untuk konfirmasi."
        );

        return redirect()->to('/payment/checkout/' . $reservationId)
            ->with('success', 'Reservasi dibuat! Selesaikan pembayaran biaya booking untuk konfirmasi.');
    }
}
