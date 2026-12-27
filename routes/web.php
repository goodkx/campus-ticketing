<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\CaptchaController;
use App\Controllers\EventController;
use App\Controllers\HomeController;
use App\Controllers\OrganizerController;
use App\Controllers\StudentController;
use App\Core\Router;

/** @var Router $router */

$router->get('/', [HomeController::class, 'index']);
$router->get('/events', [EventController::class, 'index']);
$router->get('/events/{id}', [EventController::class, 'show']);
$router->get('/announcements', [HomeController::class, 'announcements']);
$router->get('/announcements/{id}', [HomeController::class, 'announcement']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/captcha', [CaptchaController::class, 'image']);

$router->get('/student', [StudentController::class, 'dashboard']);
$router->post('/student/events/{id}/register', [StudentController::class, 'register']);
$router->post('/student/registrations/{id}/cancel', [StudentController::class, 'cancel']);
$router->get('/student/tickets', [StudentController::class, 'tickets']);
$router->get('/student/tickets/{id}', [StudentController::class, 'ticket']);
$router->get('/student/tickets/{id}/download', [StudentController::class, 'downloadTicket']);
$router->get('/student/tickets/{id}/barcode', [StudentController::class, 'barcode']);
$router->get('/student/tickets/{id}/status', [StudentController::class, 'ticketStatus']);
$router->post('/student/events/{id}/feedback', [StudentController::class, 'feedback']);
$router->get('/student/profile', [StudentController::class, 'profile']);
$router->post('/student/profile', [StudentController::class, 'updateProfile']);
$router->post('/student/profile/avatar', [StudentController::class, 'updateAvatar']);

$router->get('/organizer', [OrganizerController::class, 'dashboard']);
$router->get('/organizer/events', [OrganizerController::class, 'events']);
$router->get('/organizer/events/create', [OrganizerController::class, 'create']);
$router->post('/organizer/events', [OrganizerController::class, 'store']);
$router->get('/organizer/events/{id}/edit', [OrganizerController::class, 'edit']);
$router->post('/organizer/events/{id}', [OrganizerController::class, 'update']);
$router->post('/organizer/events/{id}/delete', [OrganizerController::class, 'delete']);
$router->post('/organizer/events/{id}/submit', [OrganizerController::class, 'submit']);
$router->get('/organizer/events/{id}/registrations', [OrganizerController::class, 'registrations']);
$router->get('/organizer/events/{id}/registrations/export', [OrganizerController::class, 'export']);
$router->get('/organizer/events/{id}/checkin', [OrganizerController::class, 'checkinPage']);
$router->post('/organizer/events/{id}/checkin', [OrganizerController::class, 'checkin']);
$router->get('/organizer/profile', [OrganizerController::class, 'profile']);
$router->post('/organizer/profile', [OrganizerController::class, 'updateProfile']);
$router->post('/organizer/profile/avatar', [OrganizerController::class, 'updateAvatar']);

$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/events', [AdminController::class, 'events']);
$router->post('/admin/events/{id}/approve', [AdminController::class, 'approve']);
$router->post('/admin/events/{id}/reject', [AdminController::class, 'reject']);
$router->get('/admin/users', [AdminController::class, 'users']);
$router->post('/admin/users/{id}/role', [AdminController::class, 'updateRole']);
$router->post('/admin/users/{id}/status', [AdminController::class, 'toggleStatus']);
$router->get('/admin/categories', [AdminController::class, 'categories']);
$router->post('/admin/categories', [AdminController::class, 'storeCategory']);
$router->post('/admin/categories/{id}', [AdminController::class, 'updateCategory']);
$router->post('/admin/categories/{id}/delete', [AdminController::class, 'deleteCategory']);
$router->get('/admin/venues', [AdminController::class, 'venues']);
$router->post('/admin/venues', [AdminController::class, 'storeVenue']);
$router->post('/admin/venues/{id}', [AdminController::class, 'updateVenue']);
$router->post('/admin/venues/{id}/delete', [AdminController::class, 'deleteVenue']);
$router->get('/admin/announcements', [AdminController::class, 'announcements']);
$router->post('/admin/announcements', [AdminController::class, 'storeAnnouncement']);
$router->post('/admin/announcements/{id}/delete', [AdminController::class, 'deleteAnnouncement']);
$router->get('/admin/audit', [AdminController::class, 'auditLogs']);
$router->get('/admin/export/registrations', [AdminController::class, 'exportAll']);
$router->get('/admin/profile', [AdminController::class, 'profile']);
$router->post('/admin/profile', [AdminController::class, 'updateProfile']);
$router->post('/admin/profile/avatar', [AdminController::class, 'updateAvatar']);
