<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

class PesanKontak extends Mailable
{
  public function __construct(
    public string $pengirim,
    public string $emailPengirim,
    public string $isi,
    public string $ip,
  ) {}

  public function envelope(): Envelope
  {
    return new Envelope(
      subject: 'Pesan dari situs KUA Paiton: ' . Str::limit($this->pengirim, 40),
      replyTo: [new Address($this->emailPengirim, $this->pengirim)],  // balas langsung ke pengirim
    );
  }

  public function content(): Content
  {
    return new Content(text: 'emails.kontak');
  }
}
