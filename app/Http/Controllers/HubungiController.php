<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HubungiController extends Controller
{
    public function index()
    {
        return view('hubungi');
    }

    public function kirimPesan(Request $request)
{
    // ✅ Cek reCAPTCHA terlebih dahulu sebelum validasi lain
    $recaptchaResponse = $request->input('g-recaptcha-response');
    
    if (empty($recaptchaResponse)) {
        return back()->withErrors(['captcha' => 'Mohon verifikasi reCAPTCHA terlebih dahulu!'])->withInput();
    }

    // Validasi input
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'perusahaan' => 'nullable|string|max:255',
        'telepon' => 'nullable|string|max:20|regex:/^[0-9+\-\s()]+$/',
        'isi_pesan' => 'required|string',
    ], [
        'nama.required' => 'Nama harus diisi',
        'email.required' => 'Email harus diisi',
        'email.email' => 'Format email tidak valid',
        'telepon.regex' => 'Nomor telepon hanya boleh berisi angka, +, -, spasi, dan tanda kurung',
        'isi_pesan.required' => 'Isi pesan harus diisi',
    ]);

    // Verifikasi reCAPTCHA ke Google
    $recaptchaSecret = env('RECAPTCHA_SECRET_KEY');

    try {
        $response = Http::withOptions([
            'verify' => false,
        ])->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecret,
            'response' => $recaptchaResponse,
            'remoteip' => $request->ip()
        ]);

        $result = $response->json();

        if (!isset($result['success']) || !$result['success']) {
            return back()->withErrors(['captcha' => 'Verifikasi reCAPTCHA gagal. Silakan centang ulang.'])->withInput();
        }

        // ✅ GUNAKAN $validated - Simpan ke database
        // ContactMessage::create($validated);
        
        // ✅ ATAU kirim email dengan data validated
        // Mail::to('admin@inaklug.com')->send(new ContactMail($validated));
        
        // ✅ ATAU log data untuk testing
        Log::info('Form Contact:', $validated);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.');

    } catch (\Exception $e) {
        Log::error('reCAPTCHA Error: ' . $e->getMessage());
        return back()->withErrors(['captcha' => 'Terjadi kesalahan saat verifikasi. Silakan coba lagi.'])->withInput();
    }
}
}