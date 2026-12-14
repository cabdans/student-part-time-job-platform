<?php

namespace App\Mail;

use App\Models\User;
use App\Services\KodeVerifikasi;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Email kode verifikasi (MHS-02). Dikirim lewat mailer di .env (MAIL_MAILER). */
class KodeVerifikasiMail extends Mailable
{
    public function __construct(public User $user, public string $kode) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Kode verifikasi: {$this->kode}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.kode-verifikasi',
            text: 'emails.kode-verifikasi-teks',
            with: ['menit' => KodeVerifikasi::MENIT_BERLAKU],
        );
    }
}
