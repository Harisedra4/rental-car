<?php

namespace App\Entity\User;


use Symfony\Component\Security\Core\User\UserInterface;

class VendorUser implements UserInterface
{
    /**
     * @var string
     */
    protected $vendorCode;

    /**
     * @var string
     */
    private $vendorName;

    public function __construct(string $vendorCode, string $vendorName)
    {
        $this->vendorCode = $vendorCode;
        $this->vendorName = $vendorName;
    }

    public static function create(string $vendorCode, string $vendorName): self
    {
        return new self($vendorCode, $vendorName);
    }

    /**
     * @return string
     */
    public function getVendorCode(): string
    {
        return $this->vendorCode;
    }

    /**
     * @param string $vendorCode
     */
    public function setVendorCode(string $vendorCode): void
    {
        $this->vendorCode = $vendorCode;
    }

    /**
     * @return string
     */
    public function getVendorName(): string
    {
        return $this->vendorName;
    }

    /**
     * @param string $vendorName
     */
    public function setVendorName(string $vendorName): void
    {
        $this->vendorName = $vendorName;
    }

    public function getRoles()
    {
        return ['ROLE_VENDOR'];
    }

    public function getPassword()
    {
        return '';
    }

    public function getSalt()
    {
        return '';
    }

    public function getUsername()
    {
        return strtoupper($this->vendorCode);
    }

    public function eraseCredentials()
    {
        // TODO: Implement eraseCredentials() method.
    }
}
