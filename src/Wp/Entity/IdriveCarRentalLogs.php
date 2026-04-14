<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalLogs
 *
 * @ORM\Table(name="idrive_car_rental_logs", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="email", columns={"email"}), @ORM\Index(name="ip", columns={"ip"}), @ORM\Index(name="is_robot", columns={"is_robot"}), @ORM\Index(name="log_timestamp", columns={"log_timestamp"}), @ORM\Index(name="log_type", columns={"log_type"}), @ORM\Index(name="real_ip", columns={"real_ip"}), @ORM\Index(name="status", columns={"status"}), @ORM\Index(name="year", columns={"year"}), @ORM\Index(name="year_required", columns={"year_required"})})
 * @ORM\Entity
 */
class IdriveCarRentalLogs
{
    /**
     * @var int
     *
     * @ORM\Column(name="log_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $logId;

    /**
     * @var string
     *
     * @ORM\Column(name="log_type", type="string", length=0, nullable=false, options={"default"="customer-lookup"})
     */
    private $logType = 'customer-lookup';

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=128, nullable=false)
     */
    private $email;

    /**
     * @var int
     *
     * @ORM\Column(name="year", type="smallint", nullable=false, options={"unsigned"=true})
     */
    private $year = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="year_required", type="boolean", nullable=false)
     */
    private $yearRequired = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="error_message", type="text", length=65535, nullable=false)
     */
    private $errorMessage;

    /**
     * @var string
     *
     * @ORM\Column(name="debug_log", type="text", length=65535, nullable=false)
     */
    private $debugLog;

    /**
     * @var string
     *
     * @ORM\Column(name="ip", type="string", length=32, nullable=false, options={"default"="0.0.0.0"})
     */
    private $ip = '0.0.0.0';

    /**
     * @var string
     *
     * @ORM\Column(name="real_ip", type="string", length=32, nullable=false, options={"default"="0.0.0.0"})
     */
    private $realIp = '0.0.0.0';

    /**
     * @var string
     *
     * @ORM\Column(name="host", type="string", length=255, nullable=false)
     */
    private $host;

    /**
     * @var string
     *
     * @ORM\Column(name="agent", type="string", length=255, nullable=false)
     */
    private $agent;

    /**
     * @var string
     *
     * @ORM\Column(name="browser", type="string", length=50, nullable=false)
     */
    private $browser;

    /**
     * @var string
     *
     * @ORM\Column(name="os", type="string", length=50, nullable=false)
     */
    private $os;

    /**
     * @var int
     *
     * @ORM\Column(name="total_requests_left", type="integer", nullable=false, options={"default"="1"})
     */
    private $totalRequestsLeft = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="failed_requests_left", type="integer", nullable=false, options={"default"="1"})
     */
    private $failedRequestsLeft = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="email_attempts_left", type="integer", nullable=false, options={"default"="1"})
     */
    private $emailAttemptsLeft = 1;

    /**
     * @var bool
     *
     * @ORM\Column(name="is_robot", type="boolean", nullable=false)
     */
    private $isRobot;

    /**
     * @var bool
     *
     * @ORM\Column(name="status", type="boolean", nullable=false, options={"default"="2"})
     */
    private $status = '2';

    /**
     * @var int
     *
     * @ORM\Column(name="log_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $logTimestamp = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getLogId(): ?int
    {
        return $this->logId;
    }

    public function getLogType(): ?string
    {
        return $this->logType;
    }

    public function setLogType(string $logType): self
    {
        $this->logType = $logType;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(int $year): self
    {
        $this->year = $year;

        return $this;
    }

    public function getYearRequired(): ?bool
    {
        return $this->yearRequired;
    }

    public function setYearRequired(bool $yearRequired): self
    {
        $this->yearRequired = $yearRequired;

        return $this;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function setErrorMessage(string $errorMessage): self
    {
        $this->errorMessage = $errorMessage;

        return $this;
    }

    public function getDebugLog(): ?string
    {
        return $this->debugLog;
    }

    public function setDebugLog(string $debugLog): self
    {
        $this->debugLog = $debugLog;

        return $this;
    }

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(string $ip): self
    {
        $this->ip = $ip;

        return $this;
    }

    public function getRealIp(): ?string
    {
        return $this->realIp;
    }

    public function setRealIp(string $realIp): self
    {
        $this->realIp = $realIp;

        return $this;
    }

    public function getHost(): ?string
    {
        return $this->host;
    }

    public function setHost(string $host): self
    {
        $this->host = $host;

        return $this;
    }

    public function getAgent(): ?string
    {
        return $this->agent;
    }

    public function setAgent(string $agent): self
    {
        $this->agent = $agent;

        return $this;
    }

    public function getBrowser(): ?string
    {
        return $this->browser;
    }

    public function setBrowser(string $browser): self
    {
        $this->browser = $browser;

        return $this;
    }

    public function getOs(): ?string
    {
        return $this->os;
    }

    public function setOs(string $os): self
    {
        $this->os = $os;

        return $this;
    }

    public function getTotalRequestsLeft(): ?int
    {
        return $this->totalRequestsLeft;
    }

    public function setTotalRequestsLeft(int $totalRequestsLeft): self
    {
        $this->totalRequestsLeft = $totalRequestsLeft;

        return $this;
    }

    public function getFailedRequestsLeft(): ?int
    {
        return $this->failedRequestsLeft;
    }

    public function setFailedRequestsLeft(int $failedRequestsLeft): self
    {
        $this->failedRequestsLeft = $failedRequestsLeft;

        return $this;
    }

    public function getEmailAttemptsLeft(): ?int
    {
        return $this->emailAttemptsLeft;
    }

    public function setEmailAttemptsLeft(int $emailAttemptsLeft): self
    {
        $this->emailAttemptsLeft = $emailAttemptsLeft;

        return $this;
    }

    public function getIsRobot(): ?bool
    {
        return $this->isRobot;
    }

    public function setIsRobot(bool $isRobot): self
    {
        $this->isRobot = $isRobot;

        return $this;
    }

    public function getStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getLogTimestamp(): ?int
    {
        return $this->logTimestamp;
    }

    public function setLogTimestamp(int $logTimestamp): self
    {
        $this->logTimestamp = $logTimestamp;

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
