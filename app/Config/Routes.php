<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public routes
$routes->get('/', 'Home::index');
$routes->get('browse', 'Home::browse');
$routes->get('search', 'Home::search');
$routes->get('autocomplete', 'Home::autocomplete');
$routes->get('detail/(:segment)', 'Home::detail/$1');

// Auth routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');
$routes->get('verify-email/(:segment)', 'Auth::verifyEmail/$1');
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::processForgotPassword');
$routes->get('reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reset-password/(:segment)', 'Auth::processResetPassword/$1');

// Shared Dashboard Redirect
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Geocoding utility (used by contributor/admin place forms)
$routes->get('places/geocode', 'Places::geocode', ['filter' => 'auth']);
$routes->post('places/report-closed/(:num)', 'Places::reportClosed/$1', ['filter' => 'auth']);
$routes->post('places/mark-closed/(:num)', 'Places::markClosed/$1', ['filter' => 'auth']);

// Favorites (any logged-in role: admin, contributor, pengunjung)
$routes->get('favorites', 'Favorites::index', ['filter' => 'auth']);
$routes->post('favorites/toggle/(:num)', 'Favorites::toggle/$1', ['filter' => 'auth']);

// Reviews (owner CRUD, any logged-in role)
$routes->post('reviews/store/(:num)', 'Reviews::store/$1', ['filter' => 'auth']);
$routes->get('reviews/edit/(:num)', 'Reviews::edit/$1', ['filter' => 'auth']);
$routes->post('reviews/update/(:num)', 'Reviews::update/$1', ['filter' => 'auth']);
$routes->post('reviews/delete/(:num)', 'Reviews::delete/$1', ['filter' => 'auth']);

// "Review saya" list - any logged-in role (not contributor-only)
$routes->get('contributor/reviews', 'ContributorController::myOwnReviews', ['filter' => 'auth']);

// Notifications (any logged-in role)
$routes->get('notifications', 'NotificationController::index', ['filter' => 'auth']);
$routes->post('notifications/mark-read', 'NotificationController::markRead', ['filter' => 'auth']);

// Reservations (any logged-in role)
$routes->get('reservations', 'ReservationController::index', ['filter' => 'auth']);
$routes->get('reservations/create/(:num)', 'ReservationController::create/$1', ['filter' => 'auth']);
$routes->post('reservations/store/(:num)', 'ReservationController::store/$1', ['filter' => 'auth']);

// Payment (Midtrans Snap)
$routes->get('payment/checkout/(:num)', 'PaymentController::checkout/$1', ['filter' => 'auth']);
$routes->post('payment/notification', 'PaymentController::notification'); // server-to-server, signature-verified, no session
$routes->get('payment/finish', 'PaymentController::finish', ['filter' => 'auth']);
$routes->get('payment/unfinish', 'PaymentController::unfinish', ['filter' => 'auth']);
$routes->get('payment/error', 'PaymentController::error', ['filter' => 'auth']);
$routes->get('payment/history', 'PaymentController::history', ['filter' => 'auth']);

// ==========================================
// ADMIN ROUTES
// ==========================================
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('moderation', 'AdminController::moderation');
    $routes->post('approve/(:num)', 'AdminController::approve/$1');
    $routes->post('reject/(:num)', 'AdminController::reject/$1');

    $routes->get('categories', 'Admin\Categories::index');
    $routes->post('categories/store', 'Admin\Categories::store');
    $routes->get('categories/edit/(:num)', 'Admin\Categories::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Categories::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\Categories::delete/$1');

    $routes->get('tags', 'Admin\Tags::index');
    $routes->post('tags/store', 'Admin\Tags::store');
    $routes->post('tags/delete/(:num)', 'Admin\Tags::delete/$1');

    $routes->get('places', 'Admin\Places::index');
    $routes->get('places/create', 'Admin\Places::create');
    $routes->post('places/store', 'Admin\Places::store');
    $routes->get('places/edit/(:num)', 'Admin\Places::edit/$1');
    $routes->post('places/update/(:num)', 'Admin\Places::update/$1');
    $routes->post('places/delete/(:num)', 'Admin\Places::delete/$1');

    $routes->get('reviews', 'AdminController::indexReview');
    $routes->post('reviews/delete/(:num)', 'AdminController::deleteReview/$1');
    $routes->post('reviews/reply/(:num)', 'AdminController::replyReview/$1');
});

// ==========================================
// CONTRIBUTOR ROUTES
// ==========================================
$routes->group('contributor', ['filter' => 'role:contributor'], static function ($routes) {
    $routes->get('dashboard', 'ContributorController::dashboard');
    $routes->get('customer-reviews', 'ContributorController::customerReviews');

    $routes->get('places/add', 'ContributorController::addPlace');
    $routes->post('places/store', 'ContributorController::storePlace');
    $routes->get('places/edit/(:num)', 'ContributorController::editPlace/$1');
    $routes->post('places/update/(:num)', 'ContributorController::updatePlace/$1');
    $routes->post('places/photos/delete/(:num)', 'ContributorController::deletePhoto/$1');
});

// ==========================================
// REST API (namespaced controllers, JSON envelope, rate-limited)
// GET is public/read-only; POST/PUT/DELETE require header X-API-KEY.
// ==========================================
$routes->group('api', ['namespace' => 'App\Controllers\Api', 'filter' => 'apithrottle'], static function ($routes) {
    foreach (['kuliner' => 'KulinerController', 'kategori' => 'KategoriController', 'review' => 'ReviewController'] as $path => $controller) {
        $routes->get($path, $controller . '::index');
        $routes->get($path . '/(:segment)', $controller . '::show/$1');
        $routes->post($path, $controller . '::create', ['filter' => 'apikey']);
        $routes->put($path . '/(:num)', $controller . '::update/$1', ['filter' => 'apikey']);
        $routes->delete($path . '/(:num)', $controller . '::delete/$1', ['filter' => 'apikey']);
    }

    // User data is sensitive: every verb requires the API key.
    $routes->get('user', 'UserController::index', ['filter' => 'apikey']);
    $routes->get('user/(:num)', 'UserController::show/$1', ['filter' => 'apikey']);
    $routes->post('user', 'UserController::create', ['filter' => 'apikey']);
    $routes->put('user/(:num)', 'UserController::update/$1', ['filter' => 'apikey']);
    $routes->delete('user/(:num)', 'UserController::delete/$1', ['filter' => 'apikey']);
});
