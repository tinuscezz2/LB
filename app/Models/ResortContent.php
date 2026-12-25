<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class ResortContent extends Model
{
    use Auditable;

    protected string $auditCategory = 'contact';

    protected $fillable = [
        'location_address',
        'whatsapp_1',
        'whatsapp_2',
        'whatsapp_3',
        'email_address',
        'map_iframe_url',
    ];

    /**
     * Nomor WhatsApp utama dalam format angka saja (untuk link wa.me).
     */
    public function primaryWhatsappDigits(): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->whatsapp_1);

        if ($digits === '') {
            return null;
        }

        // Ubah format lokal 08xx menjadi 628xx agar link wa.me valid
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return $digits;
    }

    public function auditLabel(): string
    {
        return 'Contact Info resort';
    }
}
