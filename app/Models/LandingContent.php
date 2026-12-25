<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class LandingContent extends Model
{
    use Auditable;

    protected string $auditCategory = 'content';

    protected $fillable = [
        'hero_title', 'hero_subtitle', 'accommodation_title', 'brand_narrative', 'hero_image',
        'story_image',
        'room1_name', 'room1_type', 'room1_price', 'room1_features', 'room1_image',
        'room2_name', 'room2_type', 'room2_price', 'room2_features', 'room2_image',
        'room3_name', 'room3_type', 'room3_price', 'room3_features', 'room3_image'
    ];

    public function auditLabel(): string
    {
        return 'konten halaman Home';
    }
}
