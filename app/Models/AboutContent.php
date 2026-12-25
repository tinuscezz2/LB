<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class AboutContent extends Model
{
    use Auditable;

    protected string $auditCategory = 'content';

    protected $fillable = [
        'story_narrative', 
        'mission_statement', 
        'hero_image', 
        'gallery_images'
    ];

    // TAMBAHKAN INI jika belum ada, agar database JSON otomatis terbaca sebagai Array di PHP
    protected $casts = [
        'gallery_images' => 'array',
    ];

    public function auditLabel(): string
    {
        return 'konten halaman About Us';
    }
}
