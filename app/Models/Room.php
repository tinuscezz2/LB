<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use Auditable;

    protected string $auditCategory = 'room';

    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'type', // Tambahkan 'type' ke fillable
        'price',
        'status',
        'description',
        'features',
        'image',
    ];

    // PENTING: Cast features ke array agar tersimpan & terbaca sebagai Array di Blade
    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
    ];

    public function auditLabel(): string
    {
        return 'kamar "' . $this->name . '"';
    }
}
