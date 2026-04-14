<?php

namespace App\Entity\Interfacable;

interface CommonRenterInfoInterface
{
    public function getEncodedId(): string;
    public function getFullName(): string;

    public function getFirstName(): string;

    public function getLastName(): string;

    public function getStreet(): ?string;

    public function getCity(): ?string;

    public function getCountry(): ?string;

    public function getEmail(): ?string;

    public function getPhone(): ?string;
    public function getAddress(): ?string;
}