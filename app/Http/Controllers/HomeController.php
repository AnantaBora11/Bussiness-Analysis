<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;

class HomeController extends Controller
{
    /**
     * Show the homepage.
     */
    public function index()
    {
        $hero = SiteContent::get('hero', [
            'title' => 'Identifikasi Potensi Bisnis Anda',
            'title_highlight' => 'Secara Akurat',
            'subtitle' => 'Sistem Pakar canggih untuk analisis bisnis yang presisi dan identifikasi produk.',
        ]);

        $features = SiteContent::get('features', []);

        $about = SiteContent::get('about', [
            'title' => 'Tentang',
            'title_highlight' => 'Tim Kami',
            'paragraph1' => '',
            'paragraph2' => '',
        ]);

        $contact = SiteContent::get('contact', [
            'title' => 'Hubungi Kami',
            'subtitle' => '',
            'email' => '',
            'phone' => '',
            'location' => '',
        ]);

        return view('public.home', compact('hero', 'features', 'about', 'contact'));
    }
}
