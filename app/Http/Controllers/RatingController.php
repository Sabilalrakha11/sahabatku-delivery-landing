<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        // 1. Jebakan Bot (Honeypot): jika kolom tersembunyi ini terisi, berarti yang kirim adalah bot spam
        if ($request->filled('website_url')) {
            return redirect()->to(url()->previous() . '#unduh');
        }

        // 2. Cek apakah browser ini sudah punya cookie tanda pernah rating
        if ($request->hasCookie('sahabatku_has_rated')) {
            return redirect()->to(url()->previous() . '#unduh')
                ->with('rating_error', 'Kamu sudah pernah memberikan rating sebelumnya.');
        }

        // 3. Cek apakah IP Address ini sudah ada di database
        $ip = $request->ip();
        if (Rating::where('ip_address', $ip)->exists()) {
            return redirect()->to(url()->previous() . '#unduh')
                ->with('rating_error', 'Perangkat/jaringan ini sudah pernah memberikan rating.');
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        Rating::create([
            'name' => $validated['name'] ?: 'Pengguna Sahabatku',
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'ip_address' => $ip,
        ]);

        // Simpan cookie selama 1 tahun (525600 menit) agar browser tidak bisa kirim ulang
        $cookie = cookie('sahabatku_has_rated', 'true', 525600);

        return redirect()->to(url()->previous() . '#unduh')
            ->withCookie($cookie)
            ->with('rating_success', 'Terima kasih! Rating kamu berhasil dikirim.');
    }
}