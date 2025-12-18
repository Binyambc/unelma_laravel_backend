<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use Billable, HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'is_admin',
        'profile_picture',
    ];
    // all comments written by this user
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }


    /**
     * Get all product ratings by this user
     */
    public function productRatings(): HasMany
    {
        return $this->hasMany(ProductRating::class);
    }

    /**
     * Get all one-time purchases by this user
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Check if user has purchased a specific product.
     *
     * A product is considered purchased if EITHER:
     * - The user has a completed one-time purchase record referencing this product (by product_id OR stripe_price_id), OR
     * - The user has a payment subscription (Stripe) with this product's stripe_price_id.
     *
     * Note: This checks payment subscriptions and one-time purchases (Stripe),
     * not newsletter/email subscriptions (Unelma Mail).
     */
    public function hasPurchasedProduct(Product $product): bool
    {
        // First, check one-time purchases table for this product by product_id
        $hasOneTimePurchase = $this->purchases()
            ->where('product_id', $product->id)
            ->where('status', 'completed')
            ->exists();

        if ($hasOneTimePurchase) {
            return true;
        }

        // If product has a stripe_price_id, also check purchases by stripe_price_id (fallback)
        // This handles cases where product_id wasn't set in the purchase record
        if ($product->stripe_price_id) {
            $hasPurchaseByPriceId = $this->purchases()
                ->where('stripe_price_id', $product->stripe_price_id)
                ->where('status', 'completed')
                ->exists();

            if ($hasPurchaseByPriceId) {
                return true;
            }

            // Check if user has any payment subscription (active or completed) with this product's price
            // Note: subscriptions() is Laravel Cashier's relationship for payment subscriptions
            $hasSubscription = $this->subscriptions()
                ->where('stripe_price', $product->stripe_price_id)
                ->whereIn('stripe_status', ['active', 'trialing', 'past_due', 'canceled', 'complete'])
                ->exists();

            if ($hasSubscription) {
                return true;
            }
        }

        return false;
    }


    public function hasFavorited(string $type, int $itemId): bool
    {
        return $this->favorites()
            ->where('favorite_type', $type)
            ->where('item_id', $itemId)
            ->exists();
    }

    /**
     * Get the full URL for the user's profile picture.
     * Returns null if no profile picture exists.
     * Handles both Google OAuth avatars (full URLs) and uploaded images (relative paths).
     */
    public function getProfilePictureUrlAttribute()
    {
        if (!$this->profile_picture) {
            return null;
        }

        // If it's already a full URL (Google OAuth avatar), return as is
        if (str_starts_with($this->profile_picture, 'http://') || str_starts_with($this->profile_picture, 'https://')) {
            return $this->profile_picture;
        }

        // For uploaded images, convert relative path to full URL
        try {
            return asset('storage/' . $this->profile_picture);
        } catch (\Exception $e) {
            \Log::warning('Failed to generate profile picture URL for user: ' . $e->getMessage());
            return $this->profile_picture ? asset('storage/' . $this->profile_picture) : null;
        }
    }

    // A user can Apply for the Job
    public function careerApplication()
    {
        return $this->hasMany(Career_Apply::class);
    }
}
