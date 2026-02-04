<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Tampilkan halaman contact
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Handle form submission
     */
    public function submit(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'phone.required' => 'Nomor telepon harus diisi',
            'message.required' => 'Pesan harus diisi',
            'message.max' => 'Pesan maksimal 1000 karakter',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Mohon periksa kembali form Anda');
        }

        try {
            // Di sini Anda bisa menambahkan logic untuk:
            // 1. Simpan ke database
            // 2. Kirim email ke admin
            // 3. Kirim notifikasi
            
            // Contoh simpan ke database (optional)
            // ContactMessage::create([
            //     'name' => $request->name,
            //     'email' => $request->email,
            //     'phone' => $request->phone,
            //     'message' => $request->message,
            // ]);

            // Contoh kirim email (optional - requires mail configuration)
            // Mail::send('emails.contact', [
            //     'name' => $request->name,
            //     'email' => $request->email,
            //     'phone' => $request->phone,
            //     'messageContent' => $request->message,
            // ], function($message) {
            //     $message->to('warungaerz@gmail.com')
            //             ->subject('Pesan Baru dari Website');
            // });

            return back()->with('success', 'Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan. Silakan coba lagi atau hubungi kami via WhatsApp.');
        }
    }
}