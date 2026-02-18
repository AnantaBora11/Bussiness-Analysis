<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    /**
     * Show the content editor.
     */
    public function index()
    {
        $hero = SiteContent::get('hero', [
            'title' => 'Identifikasi Potensi Bisnis Anda',
            'title_highlight' => 'Secara Akurat',
            'subtitle' => 'Sistem Pakar canggih untuk analisis bisnis yang presisi dan identifikasi produk, membantu pengambilan keputusan berdasarkan data nyata.',
        ]);

        $features = SiteContent::get('features', [
            [
                'title' => 'Analisis Sistem Pakar',
                'description' => 'Menggunakan basis pengetahuan pakar untuk mengidentifikasi karakteristik produk dengan akurasi terpercaya.',
            ],
            [
                'title' => 'Hasil Instan',
                'description' => 'Dapatkan laporan terperinci segera setelah menyelesaikan proses identifikasi.',
            ],
            [
                'title' => 'Mudah Digunakan',
                'description' => 'Dirancang dengan kesederhanaan, membuat analisis kompleks dapat diakses oleh semua orang.',
            ],
        ]);

        $about = SiteContent::get('about', [
            'title' => 'Tentang',
            'title_highlight' => 'Tim Kami',
            'paragraph1' => 'Kami adalah sekelompok ilmuwan data dan analis bisnis yang berdedikasi melalukan demokratisasi analisis produk tingkat ahli.',
            'paragraph2' => 'Didirikan pada tahun 2024, misi kami adalah memberikan wawasan yang mudah diakses, akurat, dan dapat ditindaklanjuti untuk bisnis dari semua ukuran.',
        ]);

        $contact = SiteContent::get('contact', [
            'title' => 'Hubungi Kami',
            'subtitle' => 'Punya pertanyaan atau siap menganalisis produk Anda? Kami di sini untuk membantu Anda.',
            'email' => 'contact@expertsystem.com',
            'phone' => '+62 812 3456 7890',
            'location' => 'Jakarta, Indonesia',
        ]);

        return view('admin.content', compact('hero', 'features', 'about', 'contact'));
    }

    /**
     * Update site content.
     */
    public function update(Request $request)
    {
        // Save Hero
        SiteContent::set('hero', [
            'title' => $request->input('hero_title'),
            'title_highlight' => $request->input('hero_title_highlight'),
            'subtitle' => $request->input('hero_subtitle'),
        ]);

        // Save Features
        $features = [];
        for ($i = 0; $i < 3; $i++) {
            $features[] = [
                'title' => $request->input("feature_{$i}_title"),
                'description' => $request->input("feature_{$i}_description"),
            ];
        }
        SiteContent::set('features', $features);

        // Save About
        SiteContent::set('about', [
            'title' => $request->input('about_title'),
            'title_highlight' => $request->input('about_title_highlight'),
            'paragraph1' => $request->input('about_paragraph1'),
            'paragraph2' => $request->input('about_paragraph2'),
        ]);

        // Save Contact
        SiteContent::set('contact', [
            'title' => $request->input('contact_title'),
            'subtitle' => $request->input('contact_subtitle'),
            'email' => $request->input('contact_email'),
            'phone' => $request->input('contact_phone'),
            'location' => $request->input('contact_location'),
        ]);

        return redirect()->back()->with('success', 'Konten berhasil diperbarui!');
    }
}
