<?php

namespace App\Entity\User;


use Symfony\Component\Security\Core\User\UserInterface;

class RenterUser implements UserInterface
{
    /**
     * @var int $id
     */
    protected $id;

    /**
     * @var string $title
     */
    protected $title;

    /**
     * @var string $title
     */
    protected $name;

    /**
     * @var string $email
     */
    protected $email;

    /**
     * @var string $bookingReference
     */
    protected $bookingReference;

    public function __construct(
        int $id,
        string $title,
        string $name,
        string $email,
        string $bookingReference
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->name = $name;
        $this->email = $email;
        $this->bookingReference = $bookingReference;
    }

    /**
     * @param int $id
     * @param string $title
     * @param string $name
     * @param string $email
     * @param string $bookingReference
     * @return RenterUser
     */
    public static function create(
        int $id,
        string $title,
        string $name,
        string $email,
        string $bookingReference
    ) : self {
        return new self($id, $title, $name, $email, $bookingReference);
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @param string $email
     */
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    /**
     * @return string
     */
    public function getBookingReference(): string
    {
        return $this->bookingReference;
    }

    /**
     * @param string $bookingReference
     */
    public function setBookingReference(string $bookingReference): void
    {
        $this->bookingReference = $bookingReference;
    }

    /**
     * Returns the roles granted to the user.
     *
     * @return array (Role|string)[] The user roles
     */
    public function getRoles()
    {
        return ['ROLE_RENTER'];
    }

    /**
     * Returns the password used to authenticate the user.
     *
     * @return string|null The encoded password if any
     */
    public function getPassword()
    {
        return '';
    }

    /**
     * Returns the salt that was originally used to encode the password.
     *
     * This can return null if the password was not encoded using a salt.
     *
     * @return string|null The salt
     */
    public function getSalt()
    {
        return '';
    }

    /**
     * Returns the username used to authenticate the user.
     *
     * @return string The username
     */
    public function getUsername()
    {
        return strtolower($this->bookingReference);
    }

    /**
     * Removes sensitive data from the user.
     *
     * This is important if, at any given point, sensitive information like
     * the plain-text password is stored on this object.
     */
    public function eraseCredentials()
    {
        // TODO: Implement eraseCredentials() method.
    }
}
