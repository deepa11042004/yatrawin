<?php
/** @var Router $router @var callable $csrf */
$router->get('/csrf', [PublicController::class, 'csrf']);
$router->get('/settings', [PublicController::class, 'settings']);

$router->get('/destinations', [PublicController::class, 'destinations']);
$router->get('/destinations/{slug}', [PublicController::class, 'destination']);

$router->get('/tours/search', [PublicController::class, 'tours']);
$router->get('/tours', [PublicController::class, 'tours']);
$router->get('/tours/{slug}', [PublicController::class, 'tour']);
$router->get('/featured-tours', [PublicController::class, 'featuredTours']);
$router->get('/group-tours', [PublicController::class, 'groupTours']);
$router->get('/tour-categories', [PublicController::class, 'categories']);

$router->post('/bookings', [BookingController::class, 'create'], [$csrf]);
$router->get('/bookings/{reference}', [BookingController::class, 'show']);
$router->post('/enquiries', [EnquiryController::class, 'create'], [$csrf]);

$router->get('/testimonials', [PublicController::class, 'testimonials']);
$router->get('/faqs', [PublicController::class, 'faqs']);
$router->get('/gallery', [PublicController::class, 'gallery']);
$router->get('/blogs', [PublicController::class, 'blogs']);
$router->get('/blogs/{slug}', [PublicController::class, 'blog']);
