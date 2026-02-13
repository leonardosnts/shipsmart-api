<?php

namespace Tests\Unit;

use App\Jobs\SendContactNotificationEmail;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Tests\TestCase;
use Mockery;

class SendContactNotificationEmailTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_it_sends_notification_email()
    {
        Mail::spy();

        $contact = new Contact([
            'name' => 'Usuário Teste',
            'email' => 'usuario@example.com',
            'phone' => '1234567890',
        ]);
        $contact->id = 1;
        $contact->created_at = Carbon::now();

        putenv('NOTIFICATION_MAIL=notification@example.com');

        $job = new SendContactNotificationEmail($contact);
        $job->handle();

        Mail::shouldHaveReceived('raw')->once();
        $this->addToAssertionCount(1);
    }
}
