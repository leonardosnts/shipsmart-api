<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendContactNotificationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Contact $contact
    ) {}


    public function handle(): void
    {
        try {
            $notificationEmail = env('NOTIFICATION_MAIL');

            if (!$notificationEmail) {
                return;
            }

            Mail::raw(
                "Um novo contato foi cadastrado:\n\n" .
                    "Nome: {$this->contact->name}\n" .
                    "E-mail: {$this->contact->email}\n" .
                    "Telefone: " . ($this->contact->phone ?? 'Não informado') . "\n" .
                    "Data de cadastro: {$this->contact->created_at->format('d/m/Y H:i:s')}",
                function ($message) use ($notificationEmail) {
                    $message->to($notificationEmail)
                        ->subject('Novo Contato Cadastrado - ' . $this->contact->name);
                }
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Falha no job de email: {$this->contact->id}: {$exception->getMessage()}");
    }
}
