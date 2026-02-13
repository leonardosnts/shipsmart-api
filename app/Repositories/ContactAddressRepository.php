<?php

namespace App\Repositories;

use App\Models\ContactAddress;
use Illuminate\Database\Eloquent\Collection;

class ContactAddressRepository
{
    public function getByContactId(int $contactId): Collection
    {
        return ContactAddress::where('contact_id', $contactId)->get();
    }

    public function findById(int $id): ?ContactAddress
    {
        return ContactAddress::find($id);
    }

    public function create(array $data): ContactAddress
    {
        return ContactAddress::create($data);
    }

    public function update(ContactAddress $address, array $data): ContactAddress
    {
        $address->update($data);
        return $address->fresh();
    }

    public function delete(ContactAddress $address): bool
    {
        return $address->delete();
    }
}
