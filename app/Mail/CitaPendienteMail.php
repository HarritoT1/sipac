<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Helpers;

class CitaPendienteMail extends Mailable
{
    use Queueable, SerializesModels;

    public Appointment $appointment;
    // Hacemos pública la variable para usarla directo en la vista Markdown
    public function __construct(
        Appointment $appointment
    ) {
        $appointment->psychologist->specialty = implode(' / ', explode(',', $appointment->psychologist->specialty));
        $this->appointment = $appointment;
    }

    // 1. Personalización del Asunto y Remitente
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recordatorio y Comprobante de Cita: ' . $this->appointment->scheduled_at->format('Y-m-d H:i'),
        );
    }

    // 2. Definición de la vista Markdown
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.cita-pendiente',
            with: [
                'appointment' => $this->appointment,
                'status' => Helpers::$status[$this->appointment->status],
                'modality' => Helpers::$modality[$this->appointment->modality],
            ],
        );
    }

    // 3. Generación y adjunto del PDF en memoria
    public function attachments(): array
    {
        // Cambia 'pdfs.comprobante-cita' por la ruta de tu vista blade para el PDF
        $pdf = Pdf::loadView('pdfs.cita', ['appointment' => $this->appointment, 'status' => Helpers::$status, 'modality' => Helpers::$modality]);

        return [
            Attachment::fromData(fn() => $pdf->output(), 'comprobante_cita.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
