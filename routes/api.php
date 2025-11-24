<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogController as ApiBlogController;
use App\Http\Controllers\Api\BlogCommentController;
use App\Http\Controllers\Api\CarrerController as ApiCarrerController;
use App\Http\Controllers\Api\CommentController as ApiCommentController;
use App\Http\Controllers\Api\ContactController as ApiContactController;
use App\Http\Controllers\Api\ContactMessageController as ApiContactMessageController;
use App\Http\Controllers\Api\NewsletterController;
use App\Http\Controllers\Api\PageController as ApiPageController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\Api\ServiceController as ApiServiceController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserProfileController;
use App\Http\Controllers\StripeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/stripe/checkout/session', [StripeController::class, 'createCheckoutSession']);
});
// Public routes (no authentication required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/auth/google', [AuthController::class, 'google']);
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);

// Public Blog Routes
Route::get('/blogs', [ApiBlogController::class, 'index']);
Route::get('/blogs/{id}', [ApiBlogController::class, 'show']);
Route::get('/blogs/{slug}', [ApiBlogController::class, 'showBySlug']);
Route::get('/blogs/categories/list', [ApiBlogController::class, 'categories']);
Route::get('/blogs/recent/list', [ApiBlogController::class, 'recent']);
Route::get('/blogs/popular/list', [ApiBlogController::class, 'popular']);
Route::get('/blogs/latest', [ApiBlogController::class, 'latest']);
Route::get('/blogs/{blog}/comments', [BlogCommentController::class, 'index']);

// Protected Blog Comment Route (prioritized for authenticated users)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/blogs/{id}/comments', [ApiCommentController::class, 'store']);
});

// Public Blog Comment Route (for guest comments - comes after protected route)
Route::post('/blogs/{blog}/comments', [BlogCommentController::class, 'store']);

// Public Product Routes
Route::get('/products', [ApiProductController::class, 'index']);
Route::get('/products/{id}', [ApiProductController::class, 'show']);
Route::get('/products/featured/list', [ApiProductController::class, 'featured']);

// Public Page Routes
Route::get('/pages', [ApiPageController::class, 'index']);
Route::get('/pages/{slug}', [ApiPageController::class, 'show']); // Get any page by slug (home, about, services, products, contact)
Route::get('/services/page', [ApiPageController::class, 'services']); // Convenience route for services CMS page

// Public Service Routes (Service Management)
Route::get('/services', [ApiServiceController::class, 'index']);
Route::get('/services/{id}', [ApiServiceController::class, 'show']);
Route::get('/services/featured/list', [ApiServiceController::class, 'featured']);

// Public Contact Form Routes
Route::post('/contact/submit', [ApiContactController::class, 'submit']);
Route::post('/contact', [ApiContactController::class, 'submit']); // Alias for frontend compatibility

// Public Vacancy Routes
Route::get('/vacancies', [ApiCarrerController::class, 'index']);

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // User Profile Management
    Route::get('/profile', [UserProfileController::class, 'show']);
    Route::put('/profile', [UserProfileController::class, 'update']);
    Route::post('/profile/change-password', [UserProfileController::class, 'changePassword']);
    Route::delete('/profile', [UserProfileController::class, 'destroy']);
    Route::get('/profile/activity', [UserProfileController::class, 'activity']);
    Route::get('/profile/subscriptions', [UserProfileController::class, 'subscriptions']);
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    
    // Handle successful checkout
    Route::get('/checkout/success', function () {
        return 'Subscription successful!';
    })->name('checkout.success');

    Route::get('/checkout/cancel', function () {
        return 'Subscription canceled.';
    })->name('checkout.cancel');


    // Subscription Management
    Route::get('/subscriptions', function (Request $request) {
        $subscriptions = $request->user()->subscriptions()->orderByDesc('created_at')->get()->map(function ($subscription) {
            return [
                'id' => $subscription->id,
                'name' => $subscription->name,
                'stripe_id' => $subscription->stripe_id,
                'status' => $subscription->stripe_status,
                'price_id' => $subscription->stripe_price,
                'quantity' => $subscription->quantity,
                'trial_ends_at' => $subscription->trial_ends_at?->toISOString(),
                'ends_at' => $subscription->ends_at?->toISOString(),
                'created_at' => $subscription->created_at->toISOString(),
                'updated_at' => $subscription->updated_at->toISOString(),
            ];
        });
        return response()->json([
            'subscriptions' => $subscriptions,
            'has_active_subscription' => $request->user()->subscriptions()->whereIn('stripe_status', ['active', 'trialing'])->exists(),
        ]);
    });

    Route::delete('/subscriptions/{id}', function (Request $request, $id) {
        $subscription = $request->user()->subscriptions()->findOrFail($id);
        $subscription->cancel();
        return response()->json(['message' => 'Subscription canceled successfully']);
    });



    // Contact Messages Management (Admin only)
    Route::prefix('contact-messages')->group(function () {
        Route::get('/', [ApiContactMessageController::class, 'index']);
        Route::get('/stats', [ApiContactMessageController::class, 'stats']);
        Route::get('/{message}', [ApiContactMessageController::class, 'show']);
        Route::post('/{message}/read', [ApiContactMessageController::class, 'markAsRead']);
        Route::delete('/{message}', [ApiContactMessageController::class, 'destroy']);
    });
});
