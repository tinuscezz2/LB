<?php

namespace App\Http\Controllers;

use App\Models\ResortContent;

class PageController extends Controller
{
    /**
     * Halaman Contact Us, datanya diatur dari Admin > Contact Info.
     */
    public function showContact()
    {
        $contact = ResortContent::first() ?? new ResortContent();

        return view('contact', compact('contact'));
    }
}
