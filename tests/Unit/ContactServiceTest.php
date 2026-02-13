<?php

namespace Tests\Unit;

use App\Models\Contact;
use App\Repositories\ContactRepository;
use App\Services\ContactAddressService;
use App\Services\ContactService;
use App\Jobs\SendContactNotificationEmail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;
use Mockery;
use Exception;

class ContactServiceTest extends TestCase
{
    private ContactService $contactService;
    private ContactRepository $contactRepository;
    private ContactAddressService $addressService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->contactRepository = Mockery::mock(ContactRepository::class);
        $this->addressService = Mockery::mock(ContactAddressService::class);
        $this->contactService = new ContactService(
            $this->contactRepository,
            $this->addressService
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_all_contacts()
    {
        $contacts = new Collection([
            new Contact(['id' => 1, 'name' => 'Contato Teste', 'email' => 'contato@example.com']),
            new Contact(['id' => 2, 'name' => 'Contato Dois', 'email' => 'contato2@example.com']),
        ]);

        $this->contactRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($contacts);

        $result = $this->contactService->getAllContacts();

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(2, $result);
        $this->assertEquals('Contato Teste', $result[0]->name);
        $this->assertEquals('Contato Dois', $result[1]->name);
    }

    public function test_get_contact_by_id()
    {
        $contact = new Contact([
            'id' => 1,
            'name' => 'Contato Teste',
            'email' => 'contato@example.com',
        ]);

        $this->contactRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($contact);

        $result = $this->contactService->getContactById(1);

        $this->assertInstanceOf(Contact::class, $result);
        $this->assertEquals('Contato Teste', $result->name);
        $this->assertEquals('contato@example.com', $result->email);
    }

    public function test_create_contact_with_addresses()
    {
        Queue::fake();
        DB::shouldReceive('beginTransaction')->once();
        DB::shouldReceive('commit')->once();
        DB::shouldReceive('rollBack')->zeroOrMoreTimes();

        $data = [
            'name' => 'Contato Teste',
            'email' => 'contato@example.com',
            'phone' => '1234567890',
            'addresses' => [
                [
                    'zip_code' => '12345-678',
                    'city' => 'Cidade Teste',
                    'state' => 'SP',
                    'address' => 'Rua Teste',
                    'address_number' => '123',
                ]
            ]
        ];

        $contact = new Contact([
            'name' => 'Contato Teste',
            'email' => 'contato@example.com',
            'phone' => '1234567890',
        ]);
        $contact->id = 1;

        $this->contactRepository
            ->shouldReceive('findByEmail')
            ->with('contato@example.com')
            ->once()
            ->andReturn(null);

        $this->contactRepository
            ->shouldReceive('create')
            ->once()
            ->andReturn($contact);

        $this->addressService
            ->shouldReceive('createAddress')
            ->once()
            ->with(Mockery::on(function ($arg) {
                return $arg['contact_id'] === 1
                    && $arg['zip_code'] === '12345-678';
            }));

        $this->contactRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($contact);

        $result = $this->contactService->createContact($data);

        $this->assertInstanceOf(Contact::class, $result);
        Queue::assertPushed(SendContactNotificationEmail::class);
    }


    public function test_update_contact()
    {
        DB::shouldReceive('beginTransaction')->once();
        DB::shouldReceive('commit')->once();
        DB::shouldReceive('rollBack')->zeroOrMoreTimes();

        $existingContact = new Contact([
            'name' => 'Contato Teste',
            'email' => 'contato@example.com',
            'phone' => '1234567890',
        ]);
        $existingContact->id = 1;
        $existingContact->addresses = new Collection();

        $updateData = [
            'name' => 'Contato Atualizado',
            'email' => 'contato_atualizado@example.com',
        ];

        $updatedContact = new Contact([
            'name' => 'Contato Atualizado',
            'email' => 'contato_atualizado@example.com',
            'phone' => '1234567890',
        ]);
        $updatedContact->id = 1;

        $this->contactRepository
            ->shouldReceive('findById')
            ->with(1)
            ->twice()
            ->andReturn($existingContact, $updatedContact);

        $this->contactRepository
            ->shouldReceive('findByEmail')
            ->with('contato_atualizado@example.com')
            ->once()
            ->andReturn($existingContact);

        $this->contactRepository
            ->shouldReceive('update')
            ->once()
            ->andReturn($updatedContact);

        $result = $this->contactService->updateContact(1, $updateData);

        $this->assertInstanceOf(Contact::class, $result);
        $this->assertEquals('Contato Atualizado', $result->name);
    }

    public function test_delete_contact()
    {
        $contact = new Contact([
            'id' => 1,
            'name' => 'Contato Teste',
            'email' => 'contato@example.com',
        ]);

        $this->contactRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($contact);

        $this->contactRepository
            ->shouldReceive('delete')
            ->with($contact)
            ->once()
            ->andReturn(true);

        $result = $this->contactService->deleteContact(1);

        $this->assertTrue($result);
    }
}
