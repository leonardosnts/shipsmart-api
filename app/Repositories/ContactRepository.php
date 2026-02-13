<?php

namespace App\Repositories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Collection;

class ContactRepository
{
    public function getAll(): Collection
    {
        return Contact::with('addresses')->get();
    }

    public function findById(int $id): ?Contact
    {
        return Contact::with('addresses')->find($id);
    }

    public function create(array $data): Contact
    {
        return Contact::create($data);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $contact->update($data);
        return $contact->fresh('addresses');
    }

    public function delete(Contact $contact): bool
    {
        return $contact->delete();
    }

    public function findByEmail(string $email): ?Contact
    {
        return Contact::where('email', $email)->first();
    }
}
