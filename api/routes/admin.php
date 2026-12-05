<?php
/** @var Router $router @var callable $csrf */
$router->post('/admin/login', [AuthController::class, 'login'], [$csrf]);
$router->get('/admin/me', [AuthController::class, 'me']);
$router->post('/admin/logout', [AuthController::class, 'logout'], [$csrf]);
$router->post('/admin/change-password', [AuthController::class, 'changePassword'], [Auth::guard('dashboard')]);

$router->get('/admin/dashboard', [AdminController::class, 'dashboard'], [Auth::guard('dashboard')]);
$router->get('/admin/options', [AdminController::class, 'options'], [Auth::guard('dashboard')]);
$router->post('/admin/uploads', [AdminController::class, 'upload'], [Auth::guard('uploads')]);
$router->get('/admin/settings', [AdminController::class, 'settings'], [Auth::guard('settings')]);
$router->put('/admin/settings', [AdminController::class, 'saveSettings'], [Auth::guard('settings')]);

// Bookings (no delete: financial records are kept)
$g = Auth::guard('bookings');
$router->get('/admin/bookings/export', [AdminController::class, 'exportBookings'], [$g]);
$router->get('/admin/bookings', [AdminController::class, 'bookings'], [$g]);
$router->get('/admin/bookings/{id}', [AdminController::class, 'booking'], [$g]);
$router->put('/admin/bookings/{id}', [AdminController::class, 'updateBooking'], [$g]);

// Enquiries
$g = Auth::guard('enquiries');
$router->get('/admin/enquiries/export', [AdminController::class, 'exportEnquiries'], [$g]);
$router->get('/admin/enquiries', [AdminController::class, 'enquiries'], [$g]);
$router->get('/admin/enquiries/{id}', [AdminController::class, 'enquiry'], [$g]);
$router->put('/admin/enquiries/{id}', [AdminController::class, 'updateEnquiry'], [$g]);
$router->delete('/admin/enquiries/{id}', [AdminController::class, 'deleteEnquiry'], [$g]);

// Admin users
$g = Auth::guard('users');
$router->get('/admin/users', [AdminController::class, 'users'], [$g]);
$router->post('/admin/users', [AdminController::class, 'createUser'], [$g]);
$router->get('/admin/users/{id}', [AdminController::class, 'user'], [$g]);
$router->put('/admin/users/{id}', [AdminController::class, 'updateUser'], [$g]);
$router->delete('/admin/users/{id}', [AdminController::class, 'deleteUser'], [$g]);

// Generic CRUD resources: api key => [module for permissions]
$resources = [
    'tours' => 'tours', 'destinations' => 'destinations', 'departures' => 'departures', 'testimonials' => 'testimonials',
    'gallery' => 'gallery', 'faqs' => 'faqs', 'blogs' => 'blogs', 'blog-categories' => 'blogs',
];
foreach ($resources as $key => $module) {
    $crud = AdminResources::get($key); $g = Auth::guard($module);
    $router->get("/admin/$key", [$crud, 'list'], [$g]);
    $router->get("/admin/$key/{id}", [$crud, 'show'], [$g]);
    $router->post("/admin/$key", [$crud, 'create'], [$g]);
    $router->put("/admin/$key/{id}", [$crud, 'update'], [$g]);
    $router->delete("/admin/$key/{id}", [$crud, 'delete'], [$g]);
}
