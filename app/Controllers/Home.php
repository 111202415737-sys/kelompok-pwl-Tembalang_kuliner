<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\CulinaryPlaceModel;
use App\Models\FavoriteModel;
use App\Models\ReviewModel;
use App\Models\TagModel;

class Home extends BaseController
{
    public function index()
    {
        $categoryModel      = new CategoryModel();
        $culinaryPlaceModel = new CulinaryPlaceModel();

        // Ambil data yang statusnya 'approved'
        $places = $culinaryPlaceModel->getApprovedPlacesWithPhotos()
                                     ->orderBy('distance', 'ASC')
                                     ->limit(8)
                                     ->find();

        // DEBUG: Hapus tanda // di bawah ini untuk melihat apakah data berhasil ditarik
         //dd($places); 

        $data = [
            'title'          => 'Beranda',
            'categories'     => $categoryModel->getActiveCategories(),
            'featuredPlaces' => $places,
            'hideSidebar'    => true, // AKTIFKAN FULL-WIDTH
        ];

        return view('home/index', $data);
    }

    public function browse()
    {
        $categoryModel      = new CategoryModel();
        $culinaryPlaceModel = new CulinaryPlaceModel();
        $tagModel           = new TagModel();

        $categoryId = $this->request->getGet('category');
        $tagId      = $this->request->getGet('tag');
        $keyword    = $this->request->getGet('q');
        $kecamatan  = $this->request->getGet('kecamatan');
        $minRating  = $this->request->getGet('min_rating');
        $price      = $this->request->getGet('price'); // 'murah' | 'sedang' | 'premium'
        $openNow    = $this->request->getGet('open_now');
        $sort       = $this->request->getGet('sort') ?? 'rating';
        $userLat    = $this->request->getGet('lat');
        $userLng    = $this->request->getGet('lng');

        $builder = $culinaryPlaceModel
            ->select('culinary_places.*, categories.name as category_name, users.username as contributor_name, photos.filename as primary_photo')
            ->join('categories', 'categories.id = culinary_places.category_id', 'left')
            ->join('users', 'users.id = culinary_places.user_id', 'left')
            ->join('photos', 'photos.culinary_place_id = culinary_places.id AND photos.is_primary = 1', 'left')
            ->where('culinary_places.status', 'approved')
            ->where('culinary_places.is_permanently_closed', false);

        if ($categoryId) {
            $builder->where('culinary_places.category_id', $categoryId);
        }

        // Filter by tag (many-to-many)
        if ($tagId) {
            $builder->join('culinary_place_tags', 'culinary_place_tags.culinary_place_id = culinary_places.id')
                ->where('culinary_place_tags.tag_id', $tagId);
        }

        if ($kecamatan) {
            $builder->where('culinary_places.kecamatan', $kecamatan);
        }

        if ($minRating) {
            $builder->where('culinary_places.average_rating >=', (float) $minRating);
        }

        if ($price === 'murah') {
            $builder->where('culinary_places.price_min <', 20000);
        } elseif ($price === 'sedang') {
            $builder->where('culinary_places.price_min >=', 20000)->where('culinary_places.price_min <=', 50000);
        } elseif ($price === 'premium') {
            $builder->where('culinary_places.price_min >', 50000);
        }

        if ($openNow) {
            // Only matches the common "HH:MM - HH:MM" format; places with a
            // different format are left out of this filter rather than
            // crashing the query.
            $builder->where("opening_hours REGEXP '^[0-9]{2}:[0-9]{2} *- *[0-9]{2}:[0-9]{2}$'")
                ->where('CURTIME() BETWEEN CAST(SUBSTRING(opening_hours, 1, 5) AS TIME) AND CAST(SUBSTRING(opening_hours, -5) AS TIME)', null, false);
        }

        // Keyword search - grouped to avoid bypassing status='approved' filter
        if ($keyword) {
            $builder->groupStart()
                ->like('culinary_places.name', $keyword)
                ->orLike('culinary_places.address', $keyword)
                ->orLike('culinary_places.description', $keyword)
                ->groupEnd();
        }

        if ($sort === 'terdekat' && $userLat && $userLng) {
            $builder->select("(6371 * acos(cos(radians($userLat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($userLng)) + sin(radians($userLat)) * sin(radians(latitude)))) AS distance");
            $builder->orderBy('distance', 'ASC');
        } else {
            switch ($sort) {
                case 'name':
                    $builder->orderBy('culinary_places.name', 'ASC');
                    break;
                case 'newest':
                    $builder->orderBy('culinary_places.created_at', 'DESC');
                    break;
                case 'populer':
                    $builder->orderBy('culinary_places.total_reviews', 'DESC');
                    break;
                default:
                    $builder->orderBy('culinary_places.average_rating', 'DESC');
            }
        }

        $places = $builder->paginate(12, 'default');

        $data = [
            'title'            => 'Browse Kuliner',
            'places'           => $places,
            'categories'       => $categoryModel->getActiveCategories(),
            'tags'             => $tagModel->getAllTags(),
            'kecamatanList'    => $culinaryPlaceModel->getDistinctKecamatan(),
            'pager'            => $culinaryPlaceModel->pager,
            'selectedCategory' => $categoryId,
            'selectedTag'      => $tagId,
            'selectedKecamatan'=> $kecamatan,
            'minRating'        => $minRating,
            'price'            => $price,
            'openNow'          => $openNow,
            'keyword'          => $keyword,
            'sort'             => $sort,
            'hideSidebar'      => true, // AKTIFKAN FULL-WIDTH
        ];

        return view('home/browse', $data);
    }

    /**
     * Lightweight JSON endpoint for the search autocomplete dropdown.
     */
    public function autocomplete()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        if (mb_strlen($keyword) < 2) {
            return $this->response->setJSON([]);
        }

        $culinaryPlaceModel = new CulinaryPlaceModel();

        $results = $culinaryPlaceModel
            ->select('name, slug')
            ->where('status', 'approved')
            ->like('name', $keyword)
            ->orderBy('average_rating', 'DESC')
            ->limit(8)
            ->findAll();

        return $this->response->setJSON($results);
    }

    public function detail(string $slug)
    {
        $culinaryPlaceModel = new CulinaryPlaceModel();
        $reviewModel        = new ReviewModel();
        $favoriteModel      = new FavoriteModel();

        $place = $culinaryPlaceModel->getPlaceBySlug($slug);

        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tempat kuliner tidak ditemukan');
        }

        $reviews = $reviewModel->select('reviews.*, users.username as reviewer_name')
                               ->join('users', 'users.id = reviews.user_id')
                               ->where('culinary_place_id', $place['id'])
                               ->where('is_approved', true)
                               ->orderBy('created_at', 'DESC')
                               ->findAll();
        $tags    = $culinaryPlaceModel->getTagsForPlace($place['id']);
        $photos  = $culinaryPlaceModel->getPhotosForPlace($place['id']);

        $isFavorited = false;
        if (session()->has('user_id')) {
            $isFavorited = $favoriteModel->isFavorited(session()->get('user_id'), $place['id']);
        }

        $nearbyPlaces = [];
        if ($place['latitude'] && $place['longitude']) {
            $nearbyPlaces = $culinaryPlaceModel->getNearbyPlaces((float) $place['latitude'], (float) $place['longitude'], (int) $place['id'], 5);
        }

        $data = [
            'title'        => esc($place['name']),
            'place'        => $place,
            'reviews'      => $reviews,
            'tags'         => $tags,
            'photos'       => $photos,
            'isFavorited'  => $isFavorited,
            'nearbyPlaces' => $nearbyPlaces,
        ];

        return view('home/detail', $data);
    }

    public function search()
    {
        $keyword = $this->request->getGet('q');

        if (!$keyword) {
            return redirect()->to('/browse');
        }

        $culinaryPlaceModel = new CulinaryPlaceModel();

        $results = $culinaryPlaceModel->searchPlaces($keyword)->paginate(12);

        $data = [
            'title'   => 'Hasil Pencarian: ' . esc($keyword),
            'places'  => $results,
            'keyword' => $keyword,
            'pager'   => $culinaryPlaceModel->pager,
        ];

        return view('home/search', $data);
    }
}
