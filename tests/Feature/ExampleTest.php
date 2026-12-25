<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/profil', '/fasilitas', '/kamar', '/kamar-laut', '/contact', '/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
