<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\DayAvailabilityController;
use App\Http\Controllers\Api\DecorationController;
use App\Http\Controllers\Api\EventTypeController;
use App\Http\Controllers\Api\FlexBuilderController;
use App\Http\Controllers\Api\HeaderFooterController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\WebsiteController;
use App\Http\Controllers\Api\BookingCapacityController;
use App\Http\Controllers\Api\HomeSectionController;
use App\Http\Controllers\Api\WilayaController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────
// Public routes (no auth)
// ──────────────────────────────────────────────

// Auth
Route::post('auth/admin/login', [AuthController::class, 'adminLogin']);
Route::post('auth/customer/login', [AuthController::class, 'customerLogin']);
Route::post('auth/customer/register', [AuthController::class, 'customerRegister']);
Route::post('auth/seed', [AuthController::class, 'seed']);

// Event Types
Route::get('event-types', [EventTypeController::class, 'index']);
Route::get('event-types/active', [EventTypeController::class, 'active']);
Route::get('event-types/{id}', [EventTypeController::class, 'show']);

// Decorations
Route::get('decorations', [DecorationController::class, 'index']);
Route::get('decorations/event-type/{eventTypeId}', [DecorationController::class, 'byEventType']);
Route::get('decorations/{id}', [DecorationController::class, 'show']);

// Contact
Route::post('contact', function (Illuminate\Http\Request $request) {
    try {
        $notification = new \App\Models\Notification();
        $notification->type = 'contact';
        $notification->message = "رسالة من {$request->name} ({$request->phone}): {$request->message}";
        $notification->read = false;
        $notification->save();
    } catch (\Exception $e) {}
    return response()->json(['success' => true]);
});

// Bookings
Route::post('bookings/public', [BookingController::class, 'createPublic']);
Route::get('bookings/check-availability', [BookingController::class, 'checkAvailability']);

// Wilayas (public - active only)
Route::get('wilayas/active', [WilayaController::class, 'active']);

// Calendar
Route::get('calendar/month', [CalendarController::class, 'month']);
Route::get('calendar/waiting-list', [CalendarController::class, 'waitingList']);

// Day Availability
Route::get('day-availability', [DayAvailabilityController::class, 'index']);
Route::get('day-availability/{dayOfWeek}', [DayAvailabilityController::class, 'show']);
Route::get('day-availability/available/{year}/{month}', [DayAvailabilityController::class, 'availableDates']);

// Wilayas
Route::get('wilayas', [WilayaController::class, 'index']);
Route::get('wilayas/{id}', [WilayaController::class, 'show']);

// Website
Route::get('website/site-data', [WebsiteController::class, 'siteData']);
Route::get('website/page/{slug}', [WebsiteController::class, 'page']);

// Header / Footer
Route::get('header', [HeaderFooterController::class, 'getActiveHeader']);
Route::get('footer', [HeaderFooterController::class, 'getActiveFooter']);

// Pages
Route::get('pages', [PageController::class, 'index']);
Route::get('pages/{slug}', [PageController::class, 'show']);

// Home Sections
Route::get('home-sections', [HomeSectionController::class, 'index']);
Route::get('home-sections/hero', [HomeSectionController::class, 'hero']);
Route::get('home-sections/{key}', [HomeSectionController::class, 'show']);

// ──────────────────────────────────────────────
// Customer auth routes (sanctum)
// ──────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    // Customer profile
    Route::get('auth/customer/profile', [AuthController::class, 'profile']);
    Route::put('auth/customer/change-password', [AuthController::class, 'changePassword']);

    // Customer bookings
    Route::get('bookings/my', [BookingController::class, 'myBookings']);
    Route::get('bookings/{id}', [BookingController::class, 'show']);
});

// ──────────────────────────────────────────────
// Admin auth routes (sanctum + admin ability)
// ──────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    // Admin profile
    Route::get('auth/admin/me', [AuthController::class, 'me']);

    // Bookings
    Route::post('bookings', [BookingController::class, 'store']);
    Route::get('bookings', [BookingController::class, 'index']);
    Route::put('bookings/{id}/status', [BookingController::class, 'updateStatus']);
    Route::put('bookings/{id}', [BookingController::class, 'update']);
    Route::get('bookings/stats/all', [BookingController::class, 'stats']);
    Route::get('bookings/analytics/monthly', [BookingController::class, 'monthlyAnalytics']);

    // Event Types (admin)
    Route::post('admin/event-types', [EventTypeController::class, 'store']);
    Route::put('admin/event-types/{id}', [EventTypeController::class, 'update']);
    Route::delete('admin/event-types/{id}', [EventTypeController::class, 'destroy']);
    Route::post('admin/event-types/seed', [EventTypeController::class, 'seed']);

    // Decorations (admin)
    Route::post('decorations', [DecorationController::class, 'store']);
    Route::put('decorations/{id}', [DecorationController::class, 'update']);
    Route::delete('decorations/{id}', [DecorationController::class, 'destroy']);
    Route::post('decorations/{id}/images', [DecorationController::class, 'addImage']);
    Route::delete('decorations/images/{imageId}', [DecorationController::class, 'removeImage']);

    // Calendar (admin)
    Route::put('calendar/capacity/{date}', [CalendarController::class, 'updateCapacity']);

    // Day Availability (admin)
    Route::put('day-availability/{dayOfWeek}', [DayAvailabilityController::class, 'update']);
    Route::put('day-availability', [DayAvailabilityController::class, 'bulkUpdate']);
    Route::post('day-availability/seed', [DayAvailabilityController::class, 'seed']);

    // Wilayas (admin)
    Route::post('wilayas', [WilayaController::class, 'store']);
    Route::put('wilayas/{id}', [WilayaController::class, 'update']);
    Route::delete('wilayas/{id}', [WilayaController::class, 'destroy']);
    Route::post('wilayas/communes', [WilayaController::class, 'storeCommune']);
    Route::put('wilayas/communes/{id}', [WilayaController::class, 'updateCommune']);
    Route::delete('wilayas/communes/{id}', [WilayaController::class, 'destroyCommune']);
    Route::post('wilayas/seed', [WilayaController::class, 'seed']);
    Route::post('wilayas/{id}/toggle-active', [WilayaController::class, 'toggleActive']);

    // Booking Capacities (admin)
    Route::get('booking-capacities', [BookingCapacityController::class, 'index']);
    Route::post('booking-capacities', [BookingCapacityController::class, 'store']);
    Route::get('booking-capacities/{id}', [BookingCapacityController::class, 'show']);
    Route::put('booking-capacities/{id}', [BookingCapacityController::class, 'update']);
    Route::delete('booking-capacities/{id}', [BookingCapacityController::class, 'destroy']);

    // Header (admin)
    Route::get('admin/headers', [HeaderFooterController::class, 'indexHeaders']);
    Route::get('admin/headers/{id}', [HeaderFooterController::class, 'showHeader']);
    Route::post('admin/headers', [HeaderFooterController::class, 'storeHeader']);
    Route::put('admin/headers/{id}', [HeaderFooterController::class, 'updateHeader']);
    Route::put('admin/headers/{id}/activate', [HeaderFooterController::class, 'activateHeader']);
    Route::delete('admin/headers/{id}', [HeaderFooterController::class, 'deleteHeader']);

    // Footer (admin)
    Route::get('admin/footers', [HeaderFooterController::class, 'indexFooters']);
    Route::get('admin/footers/{id}', [HeaderFooterController::class, 'showFooter']);
    Route::post('admin/footers', [HeaderFooterController::class, 'storeFooter']);
    Route::put('admin/footers/{id}', [HeaderFooterController::class, 'updateFooter']);
    Route::put('admin/footers/{id}/activate', [HeaderFooterController::class, 'activateFooter']);
    Route::delete('admin/footers/{id}', [HeaderFooterController::class, 'deleteFooter']);
    Route::post('admin/header-footer/seed', [HeaderFooterController::class, 'seed']);

    // Pages (admin)
    Route::get('admin/pages', [PageController::class, 'adminIndex']);
    Route::get('admin/pages/{id}', [PageController::class, 'adminShow']);
    Route::post('admin/pages', [PageController::class, 'store']);
    Route::put('admin/pages/{id}', [PageController::class, 'update']);
    Route::delete('admin/pages/{id}', [PageController::class, 'destroy']);
    Route::post('admin/pages/{id}/publish', [PageController::class, 'publish']);
    Route::post('admin/pages/{id}/rollback/{version}', [PageController::class, 'rollback']);
    Route::get('admin/pages/{id}/versions', [PageController::class, 'versions']);
    Route::post('admin/pages/{pageId}/sections', [PageController::class, 'addSection']);
    Route::put('admin/sections/{uuid}', [PageController::class, 'updateSection']);
    Route::delete('admin/sections/{uuid}', [PageController::class, 'deleteSection']);
    Route::patch('admin/pages/{pageId}/sections/reorder', [PageController::class, 'reorderSections']);
    Route::post('admin/pages/seed', [PageController::class, 'seed']);

    // Flex Builder (admin)
    Route::get('admin/flex-builder/pages/{pageId}/nodes', [FlexBuilderController::class, 'getNodes']);
    Route::post('admin/flex-builder/pages/{pageId}/nodes', [FlexBuilderController::class, 'addNode']);
    Route::put('admin/flex-builder/nodes/{uuid}', [FlexBuilderController::class, 'updateNode']);
    Route::delete('admin/flex-builder/nodes/{uuid}', [FlexBuilderController::class, 'deleteNode']);
    Route::post('admin/flex-builder/nodes/{uuid}/duplicate', [FlexBuilderController::class, 'duplicateNode']);
    Route::patch('admin/flex-builder/pages/{pageId}/nodes/reorder', [FlexBuilderController::class, 'reorderNodes']);

    // Home Sections (admin)
    Route::get('admin/home-sections', [HomeSectionController::class, 'adminIndex']);
    Route::put('admin/home-sections/{key}', [HomeSectionController::class, 'update']);
    Route::post('admin/home-sections/upload-image', [HomeSectionController::class, 'uploadImage']);

    // Media (admin)
    Route::get('admin/media', [MediaController::class, 'index']);
    Route::post('admin/media/upload', [MediaController::class, 'upload']);
    Route::delete('admin/media/{id}', [MediaController::class, 'destroy']);

    // Notifications (admin)
    Route::get('customer/notifications', [NotificationController::class, 'index']);
    Route::put('customer/notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::put('customer/notifications/read-all', [NotificationController::class, 'markAllRead']);
});
