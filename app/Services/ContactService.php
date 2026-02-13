<?php

namespace App\Services;

use App\Models\Contact;
use App\Repositories\ContactRepository;
use App\Jobs\SendContactNotificationEmail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

class ContactService
{
    public function __construct(
        private ContactRepository $contactRepository,
        private ContactAddressService $addressService
    ) {}

    public function getAllContacts(): Collection
    {
        return $this->contactRepository->getAll();
    }


    public function getContactById(int $id): ?Contact
    {
        return $this->contactRepository->findById($id);
    }


    public function createContact(array $data): Contact
    {
        try {
            DB::beginTransaction();

            if ($this->contactRepository->findByEmail($data['email'])) {
                throw new Exception('Email já existe');
            }

            $contactData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
            ];

            $contact = $this->contactRepository->create($contactData);

            if (isset($data['addresses']) && is_array($data['addresses'])) {
                foreach ($data['addresses'] as $addressData) {
                    $addressData['contact_id'] = $contact->id;
                    $this->addressService->createAddress($addressData);
                }
            }

            DB::commit();

            SendContactNotificationEmail::dispatch($contact)->onQueue('back_emails');

            return $this->contactRepository->findById($contact->id);
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateContact(int $id, array $data): ?Contact
    {
        try {
            DB::beginTransaction();

            $contact = $this->contactRepository->findById($id);

            if (!$contact) {
                return null;
            }

            if (isset($data['email'])) {
                $existingContact = $this->contactRepository->findByEmail($data['email']);

                if ($existingContact && $existingContact->id !== $id) {
                    throw new Exception('Email já existe');
                }
            }

            $contactData = array_filter([
                'name' => $data['name'] ?? $contact->name,
                'email' => $data['email'] ?? $contact->email,
                'phone' => $data['phone'] ?? $contact->phone,
            ]);

            $contact = $this->contactRepository->update($contact, $contactData);

            if (isset($data['addresses']) && is_array($data['addresses'])) {
                foreach ($contact->addresses as $address) {
                    $this->addressService->deleteAddress($address->id);
                }

                foreach ($data['addresses'] as $addressData) {
                    $addressData['contact_id'] = $contact->id;
                    $this->addressService->createAddress($addressData);
                }
            }

            DB::commit();

            return $this->contactRepository->findById($contact->id);
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteContact(int $id): bool
    {
        $contact = $this->contactRepository->findById($id);

        if (!$contact) {
            return false;
        }

        return $this->contactRepository->delete($contact);
    }
}
