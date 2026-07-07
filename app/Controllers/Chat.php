<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Chat extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Tanya AI Tembalang',
        ];

        return view('chat/index', $data);
    }

    public function send()
    {
        $message = $this->request->getPost('message');
        
        // Catatan: Di sini kita akan mengintegrasikan System Instruction Anda
        // "Anda adalah asisten AI yang berlokasi di Tembalang, Semarang (area Universitas Diponegoro)..."
        
        // Simulasi respon AI (Karena integrasi API memerlukan API Key dari pengguna)
        $systemInstruction = "Lokasi pengguna saat ini adalah Tembalang, Semarang, di sekitar kampus Universitas Diponegoro (Undip). Berikan rekomendasi atau jawaban yang relevan dengan radius area tersebut.";
        
        // Logika untuk mengirim ke API Gemini bisa diletakkan di sini
        
        return $this->response->setJSON([
            'status' => 'success',
            'reply' => 'Halo! Saya asisten lokal Tembalang Anda. Berdasarkan instruksi lokasi saya, jika Anda mencari tempat dekat Gerbang Belakang (Polines), saya rekomendasikan Penyetan Kuah Mas Mono di Sirojudin. Mau saya carikan rute tercepat dari Patung Kuda?'
        ]);
    }
}
