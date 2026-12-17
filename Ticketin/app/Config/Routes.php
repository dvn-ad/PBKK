<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

//--------------------------------------------------------------------
// Public routes
//--------------------------------------------------------------------
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

//--------------------------------------------------------------------
// Authentication
//--------------------------------------------------------------------
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->match(['get', 'post'], 'logout', 'AuthController::logout');

// Redirect ke dashboard sesuai role
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

//--------------------------------------------------------------------
// Customer (auth required)
//--------------------------------------------------------------------
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::customer');
    $routes->get('bookings', 'BookingController::index');
    $routes->get('bookings/(:segment)', 'BookingController::detail/$1');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('events/(:num)/book', 'BookingController::create/$1');
    $routes->get('payment/(:segment)', 'PaymentController::create/$1');
    $routes->post('payment', 'PaymentController::store');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
});

//--------------------------------------------------------------------
// Organizer dashboard
//--------------------------------------------------------------------
$routes->get('organizer/dashboard', 'DashboardController::organizer', ['filter' => ['auth', 'role:Event Organizer,Super Admin']]);

//--------------------------------------------------------------------
// Ticket Officer
//--------------------------------------------------------------------
$routes->group('officer', ['filter' => ['auth', 'role:Ticket Officer,Super Admin,Event Organizer']], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::officer');
    $routes->get('validate', 'ValidationController::validatePage');
    $routes->post('verify', 'ValidationController::verify');
    $routes->get('history', 'ValidationController::history');
});

//--------------------------------------------------------------------
// Admin
//--------------------------------------------------------------------
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin', ['filter' => 'role:Super Admin']);

    // Super Admin only
    $routes->group('', ['filter' => 'role:Super Admin'], static function ($routes) {
        // Users management
        $routes->get('users', 'UsersController::index');
        $routes->get('users/create', 'UsersController::create');
        $routes->post('users', 'UsersController::store');
        $routes->get('users/(:num)/edit', 'UsersController::edit/$1');
        $routes->post('users/(:num)', 'UsersController::update/$1');
        $routes->post('users/(:num)/delete', 'UsersController::delete/$1');
        $routes->post('users/(:num)/toggle', 'UsersController::toggle/$1');

        // Event categories
        $routes->get('event-categories', 'EventCategoryController::index');
        $routes->post('event-categories', 'EventCategoryController::store');
        $routes->post('event-categories/(:num)', 'EventCategoryController::update/$1');
        $routes->post('event-categories/(:num)/delete', 'EventCategoryController::delete/$1');

        // Payments
        $routes->get('payments', 'PaymentController::adminIndex');
        $routes->post('payments/(:num)/verify', 'PaymentController::verify/$1');

        // Reports
        $routes->get('reports', 'ReportController::index');
        $routes->get('reports/sales', 'ReportController::sales');
        $routes->get('reports/sales/pdf', 'ReportController::salesPdf');
        $routes->get('reports/attendees', 'ReportController::attendees');
        $routes->get('reports/attendees/(:num)', 'ReportController::attendees/$1');
        $routes->get('reports/attendance', 'ReportController::attendance');
    });

    // Super Admin + Organizer (dibatasi kepemilikan data di controller)
    $routes->group('', ['filter' => 'role:Super Admin,Event Organizer'], static function ($routes) {
        $routes->get('events', 'EventController::adminIndex');
        $routes->get('events/create', 'EventController::create');
        $routes->post('events', 'EventController::store');
        $routes->get('events/(:num)/edit', 'EventController::edit/$1');
        $routes->post('events/(:num)', 'EventController::update/$1');
        $routes->post('events/(:num)/delete', 'EventController::delete/$1');

        // Ticket categories per event
        $routes->get('events/(:num)/tickets', 'TicketController::index/$1');
        $routes->post('events/(:num)/tickets', 'TicketController::store/$1');
        $routes->post('tickets/(:num)', 'TicketController::update/$1');
        $routes->post('tickets/(:num)/delete', 'TicketController::delete/$1');
    });
});

//--------------------------------------------------------------------
// Payment webhook (no session)
//--------------------------------------------------------------------
$routes->post('webhooks/payment', 'PaymentController::webhook');

//--------------------------------------------------------------------
// Default 404
//--------------------------------------------------------------------
$routes->set404Override('App\Controllers\HomeController');

//--------------------------------------------------------------------
// Auto route (disabled for security)
//--------------------------------------------------------------------
if (isset($routes->autoRoute)) {
    $routes->setAutoRoute(false);
}
