<?php

namespace App\Services;

use App\Models\ContactAddress;
use App\Repositories\ContactAddressRepository;
use Illuminate\Database\Eloquent\Collection;

class ContactAddressService
{
    public function __construct(
        private ContactAddressRepository $addressRepository
    ) {}

    public function getAddressesByContactId(int $contactId): Collection
    {
        return $this->addressRepository->getByContactId($contactId);
    }

    public function getAddressById(int $id): ?ContactAddress
    {
        return $this->addressRepository->findById($id);
    }

    public function createAddress(array $data): ContactAddress
    {
        return $this->addressRepository->create($data);
    }

    public function updateAddress(int $id, array $data): ?ContactAddress
    {
        $address = $this->addressRepository->findById($id);

        if (!$address) {
            return null;
        }

        return $this->addressRepository->update($address, $data);
    }

    public function deleteAddress(int $id): bool
    {
        $address = $this->addressRepository->findById($id);

        if (!$address) {
            return false;
        }

        return $this->addressRepository->delete($address);
    }
}
