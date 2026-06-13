<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use App\Models\Mails;
use Illuminate\Support\Facades\Storage;

class EmailPengguna extends Mailable
{
    use Queueable, SerializesModels;

    public $mail;
    public $lampiranPath;

    public function __construct(Mails $mail, $lampiranPath)
    {
        $this->mail = $mail;
        $this->lampiranPath = $lampiranPath;
    }

    // public function build()
    // {
    //     $email = $this->from($this->mail->email, $this->mail->nama)
    //         ->subject($this->mail->subjek)
    //         ->view('emails.mail')
    //         ->with('mail', $this->mail);

    //     // Tambahkan lampiran jika ada
    //     if ($this->mail->lampiran) {
    //         $email->attach(Storage::path($this->mail->lampiran));
    //     }

    //     return $email;
    // }
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [new Address($this->mail->email, $this->mail->nama)],
            subject: $this->mail->subjek
        );
    }


    public function content(): Content
    {
        return new Content(
            view: 'emails.mail',
            with: [
                'mail' => $this->mail
            ]
        );
    }

    public function attachments(): array
    {
        return $this->lampiranPath
            ? [Attachment::fromPath(Storage::path($this->mail->lampiran))]
            : [];
    }
}
