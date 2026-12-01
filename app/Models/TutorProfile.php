<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tutor_code',
        'full_name',
        'gender',
        'cnic_gender_hint',
        'qualification',
        'experience',
        'expected_fee_min',
        'expected_fee_max',
        'availability',
        'photo_path',
        'show_photo',
        'verification_status',
        'verification_note',
        'approved_at',
    ];

    protected $hidden = [
        'photo_path',
    ];

    protected $casts = [
        'show_photo' => 'boolean',
        'approved_at' => 'datetime',
        'expected_fee_min' => 'integer',
        'expected_fee_max' => 'integer',
    ];

    public function getHasPublicPhotoAttribute(): bool
    {
        return (bool) $this->show_photo && ! empty($this->photo_path);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function catalog()
    {
        return $this->belongsToMany(CatalogItem::class, 'tutor_catalog', 'tutor_id', 'catalog_id');
    }

    public function areas()
    {
        return $this->catalog()->where('kind', 'area');
    }

    public function subjects()
    {
        return $this->catalog()->where('kind', 'subject');
    }

    public function documents()
    {
        return $this->hasMany(VerificationDocument::class, 'tutor_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'tutor_id');
    }

    public function latestApprovedReview()
    {
        return $this->hasOne(Review::class, 'tutor_id')->ofMany(
            ['id' => 'max'],
            fn ($query) => $query->where('status', Review::STATUS_APPROVED)
        );
    }

    public function scopeWithRatingSummary(Builder $query): Builder
    {
        return $query
            ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('status', Review::STATUS_APPROVED)])
            ->withAvg(['reviews as approved_reviews_avg' => fn ($q) => $q->where('status', Review::STATUS_APPROVED)], 'rating')
            ->with('latestApprovedReview');
    }

    public function exposures()
    {
        return $this->hasMany(OpportunityExposure::class, 'tutor_id');
    }

    public function isApproved(): bool
    {
        return $this->verification_status === 'Approved';
    }
}
