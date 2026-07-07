<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new \App\Models\UserModel();
        $culinaryPlaceModel = new \App\Models\CulinaryPlaceModel();
        $reviewModel = new \App\Models\ReviewModel();

        $data = [
            'title'          => 'Dashboard Admin',
            'totalUsers'     => $userModel->countActiveUsers(),
            'totalPlaces'    => $culinaryPlaceModel->countAllResults(),
            'pendingPlaces'  => $culinaryPlaceModel->where('status', 'pending')->countAllResults(),
            'pendingReviews' => $reviewModel->countPendingReviews(),
            'recentPlaces'   => $culinaryPlaceModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
            'topPlaces'      => $culinaryPlaceModel->getTopRatedPlaces(5),
            'categories'     => (new \App\Models\CategoryModel())->findAll(),
            'placeModel'     => $culinaryPlaceModel,
            'breadcrumb'     => ['Dashboard' => ''],
        ];

        return view('admin/dashboard', $data);
    }
}
