<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalPaymentMethods
 *
 * @ORM\Table(name="idrive_car_rental_payment_methods", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="class_name", columns={"class_name"}), @ORM\Index(name="method_enabled", columns={"payment_method_enabled"}), @ORM\Index(name="method_order", columns={"payment_method_order"}), @ORM\Index(name="online_payment", columns={"online_payment"}), @ORM\Index(name="payment_method_code", columns={"payment_method_code"}), @ORM\Index(name="unpaid_booking_expiration_time", columns={"expiration_time"})})
 * @ORM\Entity
 */
class IdriveCarRentalPaymentMethods
{
    /**
     * @var int
     *
     * @ORM\Column(name="payment_method_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $paymentMethodId;

    /**
     * @var string
     *
     * @ORM\Column(name="payment_method_code", type="string", length=50, nullable=false)
     */
    private $paymentMethodCode;

    /**
     * @var string
     *
     * @ORM\Column(name="class_name", type="string", length=128, nullable=false)
     */
    private $className;

    /**
     * @var string
     *
     * @ORM\Column(name="payment_method_name", type="string", length=255, nullable=false)
     */
    private $paymentMethodName;

    /**
     * @var string
     *
     * @ORM\Column(name="payment_method_email", type="string", length=128, nullable=false)
     */
    private $paymentMethodEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="payment_method_description", type="string", length=255, nullable=false)
     */
    private $paymentMethodDescription;

    /**
     * @var string
     *
     * @ORM\Column(name="public_key", type="string", length=255, nullable=false)
     */
    private $publicKey;

    /**
     * @var string
     *
     * @ORM\Column(name="private_key", type="string", length=255, nullable=false)
     */
    private $privateKey;

    /**
     * @var bool
     *
     * @ORM\Column(name="sandbox_mode", type="boolean", nullable=false)
     */
    private $sandboxMode = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="check_certificate", type="boolean", nullable=false)
     */
    private $checkCertificate = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="ssl_only", type="boolean", nullable=false)
     */
    private $sslOnly = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="online_payment", type="boolean", nullable=false, options={"default"="1"})
     */
    private $onlinePayment = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="payment_method_enabled", type="boolean", nullable=false)
     */
    private $paymentMethodEnabled = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="payment_method_order", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $paymentMethodOrder = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="expiration_time", type="integer", nullable=false)
     */
    private $expirationTime = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getPaymentMethodId(): ?int
    {
        return $this->paymentMethodId;
    }

    public function getPaymentMethodCode(): ?string
    {
        return $this->paymentMethodCode;
    }

    public function setPaymentMethodCode(string $paymentMethodCode): self
    {
        $this->paymentMethodCode = $paymentMethodCode;

        return $this;
    }

    public function getClassName(): ?string
    {
        return $this->className;
    }

    public function setClassName(string $className): self
    {
        $this->className = $className;

        return $this;
    }

    public function getPaymentMethodName(): ?string
    {
        return $this->paymentMethodName;
    }

    public function setPaymentMethodName(string $paymentMethodName): self
    {
        $this->paymentMethodName = $paymentMethodName;

        return $this;
    }

    public function getPaymentMethodEmail(): ?string
    {
        return $this->paymentMethodEmail;
    }

    public function setPaymentMethodEmail(string $paymentMethodEmail): self
    {
        $this->paymentMethodEmail = $paymentMethodEmail;

        return $this;
    }

    public function getPaymentMethodDescription(): ?string
    {
        return $this->paymentMethodDescription;
    }

    public function setPaymentMethodDescription(string $paymentMethodDescription): self
    {
        $this->paymentMethodDescription = $paymentMethodDescription;

        return $this;
    }

    public function getPublicKey(): ?string
    {
        return $this->publicKey;
    }

    public function setPublicKey(string $publicKey): self
    {
        $this->publicKey = $publicKey;

        return $this;
    }

    public function getPrivateKey(): ?string
    {
        return $this->privateKey;
    }

    public function setPrivateKey(string $privateKey): self
    {
        $this->privateKey = $privateKey;

        return $this;
    }

    public function getSandboxMode(): ?bool
    {
        return $this->sandboxMode;
    }

    public function setSandboxMode(bool $sandboxMode): self
    {
        $this->sandboxMode = $sandboxMode;

        return $this;
    }

    public function getCheckCertificate(): ?bool
    {
        return $this->checkCertificate;
    }

    public function setCheckCertificate(bool $checkCertificate): self
    {
        $this->checkCertificate = $checkCertificate;

        return $this;
    }

    public function getSslOnly(): ?bool
    {
        return $this->sslOnly;
    }

    public function setSslOnly(bool $sslOnly): self
    {
        $this->sslOnly = $sslOnly;

        return $this;
    }

    public function getOnlinePayment(): ?bool
    {
        return $this->onlinePayment;
    }

    public function setOnlinePayment(bool $onlinePayment): self
    {
        $this->onlinePayment = $onlinePayment;

        return $this;
    }

    public function getPaymentMethodEnabled(): ?bool
    {
        return $this->paymentMethodEnabled;
    }

    public function setPaymentMethodEnabled(bool $paymentMethodEnabled): self
    {
        $this->paymentMethodEnabled = $paymentMethodEnabled;

        return $this;
    }

    public function getPaymentMethodOrder(): ?int
    {
        return $this->paymentMethodOrder;
    }

    public function setPaymentMethodOrder(int $paymentMethodOrder): self
    {
        $this->paymentMethodOrder = $paymentMethodOrder;

        return $this;
    }

    public function getExpirationTime(): ?int
    {
        return $this->expirationTime;
    }

    public function setExpirationTime(int $expirationTime): self
    {
        $this->expirationTime = $expirationTime;

        return $this;
    }

    public function getBlogId(): ?int
    {
        return $this->blogId;
    }

    public function setBlogId(int $blogId): self
    {
        $this->blogId = $blogId;

        return $this;
    }


}
