<?php

namespace App\Controllers;

use App\Models\CulinaryPlaceModel;
use App\Models\FavoriteModel;

class Favorites extends BaseController
{
    protected $favoriteModel;
    protected $placeModel;

    public function __construct()
    {
        $this->favoriteModel = new FavoriteModel();
        $this->placeModel    = new CulinaryPlaceModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        $data = [
            'title'     => 'Favorit Saya',
            'favorites' => $this->favoriteModel->getUserFavorites($userId),
        ];

        return view('favorites/index', $data);
    }

    public function toggle(int $placeId)
    {
        $place = $this->placeModel->find($placeId);

        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tempat tidak ditemukan');
        }

        $userId = session()->get('user_id');

        if ($this->favoriteModel->isFavorited($userId, $placeId)) {
            $this->favoriteModel->removeFavorite($userId, $placeId);
            $msg = 'Tempat dihapus dari favorit.';
        } else {
            $this->favoriteModel->addFavorite($userId, $placeId);
            $msg = 'Tempat ditambahkan ke favorit.';
        }

        return redirect()->back()->with('success', $msg);
    }
}
