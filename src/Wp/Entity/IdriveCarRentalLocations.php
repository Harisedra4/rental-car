<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalLocations
 *
 * @ORM\Table(name="idrive_car_rental_locations", indexes={@ORM\Index(name="afterhours_pickup_allowed", columns={"afterhours_pickup_allowed"}), @ORM\Index(name="afterhours_pickup_location_id", columns={"afterhours_pickup_location_id"}), @ORM\Index(name="afterhours_return_allowed", columns={"afterhours_return_allowed"}), @ORM\Index(name="afterhours_return_location_id", columns={"afterhours_return_location_id"}), @ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="location_code", columns={"location_code"}), @ORM\Index(name="location_order", columns={"location_order"}), @ORM\Index(name="location_page_id", columns={"location_page_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalLocations
{
    /**
     * @var int
     *
     * @ORM\Column(name="location_id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $locationId;

    /**
     * @var string
     *
     * @ORM\Column(name="location_code", type="string", length=50, nullable=false)
     */
    private $locationCode;

    /**
     * @var int
     *
     * @ORM\Column(name="location_page_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $locationPageId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="location_name", type="string", length=255, nullable=false)
     */
    private $locationName;

    /**
     * @var string
     *
     * @ORM\Column(name="location_image_1", type="string", length=255, nullable=false)
     */
    private $locationImage1;

    /**
     * @var string
     *
     * @ORM\Column(name="location_image_2", type="string", length=255, nullable=false)
     */
    private $locationImage2;

    /**
     * @var string
     *
     * @ORM\Column(name="location_image_3", type="string", length=255, nullable=false)
     */
    private $locationImage3;

    /**
     * @var string
     *
     * @ORM\Column(name="location_image_4", type="string", length=255, nullable=false)
     */
    private $locationImage4;

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_location_image_1", type="boolean", nullable=false)
     */
    private $demoLocationImage1 = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_location_image_2", type="boolean", nullable=false)
     */
    private $demoLocationImage2 = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_location_image_3", type="boolean", nullable=false)
     */
    private $demoLocationImage3 = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_location_image_4", type="boolean", nullable=false)
     */
    private $demoLocationImage4 = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="street_address", type="string", length=255, nullable=false)
     */
    private $streetAddress;

    /**
     * @var string
     *
     * @ORM\Column(name="city", type="string", length=64, nullable=false)
     */
    private $city;

    /**
     * @var string
     *
     * @ORM\Column(name="state", type="string", length=128, nullable=false)
     */
    private $state;

    /**
     * @var string
     *
     * @ORM\Column(name="zip_code", type="string", length=64, nullable=false)
     */
    private $zipCode;

    /**
     * @var string
     *
     * @ORM\Column(name="country", type="string", length=64, nullable=false)
     */
    private $country;

    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=64, nullable=false)
     */
    private $phone;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=128, nullable=false)
     */
    private $email;

    /**
     * @var string
     *
     * @ORM\Column(name="pickup_fee", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $pickupFee = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="return_fee", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $returnFee = '0.00';

    /**
     * @var bool
     *
     * @ORM\Column(name="open_mondays", type="boolean", nullable=false, options={"default"="1"})
     */
    private $openMondays = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="open_tuesdays", type="boolean", nullable=false, options={"default"="1"})
     */
    private $openTuesdays = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="open_wednesdays", type="boolean", nullable=false, options={"default"="1"})
     */
    private $openWednesdays = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="open_thursdays", type="boolean", nullable=false, options={"default"="1"})
     */
    private $openThursdays = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="open_fridays", type="boolean", nullable=false, options={"default"="1"})
     */
    private $openFridays = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="open_saturdays", type="boolean", nullable=false, options={"default"="1"})
     */
    private $openSaturdays = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="open_sundays", type="boolean", nullable=false, options={"default"="1"})
     */
    private $openSundays = true;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="open_time_mon", type="time", nullable=false, options={"default"="08:00:00"})
     */
    private $openTimeMon = '08:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="open_time_tue", type="time", nullable=false, options={"default"="08:00:00"})
     */
    private $openTimeTue = '08:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="open_time_wed", type="time", nullable=false, options={"default"="08:00:00"})
     */
    private $openTimeWed = '08:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="open_time_thu", type="time", nullable=false, options={"default"="08:00:00"})
     */
    private $openTimeThu = '08:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="open_time_fri", type="time", nullable=false, options={"default"="08:00:00"})
     */
    private $openTimeFri = '08:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="open_time_sat", type="time", nullable=false, options={"default"="08:00:00"})
     */
    private $openTimeSat = '08:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="open_time_sun", type="time", nullable=false, options={"default"="08:00:00"})
     */
    private $openTimeSun = '08:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="close_time_mon", type="time", nullable=false, options={"default"="19:00:00"})
     */
    private $closeTimeMon = '19:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="close_time_tue", type="time", nullable=false, options={"default"="19:00:00"})
     */
    private $closeTimeTue = '19:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="close_time_wed", type="time", nullable=false, options={"default"="19:00:00"})
     */
    private $closeTimeWed = '19:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="close_time_thu", type="time", nullable=false, options={"default"="19:00:00"})
     */
    private $closeTimeThu = '19:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="close_time_fri", type="time", nullable=false, options={"default"="19:00:00"})
     */
    private $closeTimeFri = '19:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="close_time_sat", type="time", nullable=false, options={"default"="19:00:00"})
     */
    private $closeTimeSat = '19:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="close_time_sun", type="time", nullable=false, options={"default"="19:00:00"})
     */
    private $closeTimeSun = '19:00:00';

    /**
     * @var bool
     *
     * @ORM\Column(name="lunch_enabled", type="boolean", nullable=false)
     */
    private $lunchEnabled = '0';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="lunch_start_time", type="time", nullable=false, options={"default"="12:00:00"})
     */
    private $lunchStartTime = '12:00:00';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="lunch_end_time", type="time", nullable=false, options={"default"="13:00:00"})
     */
    private $lunchEndTime = '13:00:00';

    /**
     * @var bool
     *
     * @ORM\Column(name="afterhours_pickup_allowed", type="boolean", nullable=false)
     */
    private $afterhoursPickupAllowed = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="afterhours_pickup_location_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $afterhoursPickupLocationId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="afterhours_pickup_fee", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $afterhoursPickupFee = '0.00';

    /**
     * @var bool
     *
     * @ORM\Column(name="afterhours_return_allowed", type="boolean", nullable=false)
     */
    private $afterhoursReturnAllowed = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="afterhours_return_location_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $afterhoursReturnLocationId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="afterhours_return_fee", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $afterhoursReturnFee = '0.00';

    /**
     * @var int
     *
     * @ORM\Column(name="location_order", type="integer", nullable=false, options={"default"="1","unsigned"=true})
     */
    private $locationOrder = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getLocationId(): ?int
    {
        return $this->locationId;
    }

    public function getLocationCode(): ?string
    {
        return $this->locationCode;
    }

    public function setLocationCode(string $locationCode): self
    {
        $this->locationCode = $locationCode;

        return $this;
    }

    public function getLocationPageId(): ?int
    {
        return $this->locationPageId;
    }

    public function setLocationPageId(int $locationPageId): self
    {
        $this->locationPageId = $locationPageId;

        return $this;
    }

    public function getLocationName(): ?string
    {
        return $this->locationName;
    }

    public function setLocationName(string $locationName): self
    {
        $this->locationName = $locationName;

        return $this;
    }

    public function getLocationImage1(): ?string
    {
        return $this->locationImage1;
    }

    public function setLocationImage1(string $locationImage1): self
    {
        $this->locationImage1 = $locationImage1;

        return $this;
    }

    public function getLocationImage2(): ?string
    {
        return $this->locationImage2;
    }

    public function setLocationImage2(string $locationImage2): self
    {
        $this->locationImage2 = $locationImage2;

        return $this;
    }

    public function getLocationImage3(): ?string
    {
        return $this->locationImage3;
    }

    public function setLocationImage3(string $locationImage3): self
    {
        $this->locationImage3 = $locationImage3;

        return $this;
    }

    public function getLocationImage4(): ?string
    {
        return $this->locationImage4;
    }

    public function setLocationImage4(string $locationImage4): self
    {
        $this->locationImage4 = $locationImage4;

        return $this;
    }

    public function getDemoLocationImage1(): ?bool
    {
        return $this->demoLocationImage1;
    }

    public function setDemoLocationImage1(bool $demoLocationImage1): self
    {
        $this->demoLocationImage1 = $demoLocationImage1;

        return $this;
    }

    public function getDemoLocationImage2(): ?bool
    {
        return $this->demoLocationImage2;
    }

    public function setDemoLocationImage2(bool $demoLocationImage2): self
    {
        $this->demoLocationImage2 = $demoLocationImage2;

        return $this;
    }

    public function getDemoLocationImage3(): ?bool
    {
        return $this->demoLocationImage3;
    }

    public function setDemoLocationImage3(bool $demoLocationImage3): self
    {
        $this->demoLocationImage3 = $demoLocationImage3;

        return $this;
    }

    public function getDemoLocationImage4(): ?bool
    {
        return $this->demoLocationImage4;
    }

    public function setDemoLocationImage4(bool $demoLocationImage4): self
    {
        $this->demoLocationImage4 = $demoLocationImage4;

        return $this;
    }

    public function getStreetAddress(): ?string
    {
        return $this->streetAddress;
    }

    public function setStreetAddress(string $streetAddress): self
    {
        $this->streetAddress = $streetAddress;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(string $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function getZipCode(): ?string
    {
        return $this->zipCode;
    }

    public function setZipCode(string $zipCode): self
    {
        $this->zipCode = $zipCode;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): self
    {
        $this->country = $country;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): self
    {
        $this->phone = $phone;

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

    public function getPickupFee(): ?string
    {
        return $this->pickupFee;
    }

    public function setPickupFee(string $pickupFee): self
    {
        $this->pickupFee = $pickupFee;

        return $this;
    }

    public function getReturnFee(): ?string
    {
        return $this->returnFee;
    }

    public function setReturnFee(string $returnFee): self
    {
        $this->returnFee = $returnFee;

        return $this;
    }

    public function getOpenMondays(): ?bool
    {
        return $this->openMondays;
    }

    public function setOpenMondays(bool $openMondays): self
    {
        $this->openMondays = $openMondays;

        return $this;
    }

    public function getOpenTuesdays(): ?bool
    {
        return $this->openTuesdays;
    }

    public function setOpenTuesdays(bool $openTuesdays): self
    {
        $this->openTuesdays = $openTuesdays;

        return $this;
    }

    public function getOpenWednesdays(): ?bool
    {
        return $this->openWednesdays;
    }

    public function setOpenWednesdays(bool $openWednesdays): self
    {
        $this->openWednesdays = $openWednesdays;

        return $this;
    }

    public function getOpenThursdays(): ?bool
    {
        return $this->openThursdays;
    }

    public function setOpenThursdays(bool $openThursdays): self
    {
        $this->openThursdays = $openThursdays;

        return $this;
    }

    public function getOpenFridays(): ?bool
    {
        return $this->openFridays;
    }

    public function setOpenFridays(bool $openFridays): self
    {
        $this->openFridays = $openFridays;

        return $this;
    }

    public function getOpenSaturdays(): ?bool
    {
        return $this->openSaturdays;
    }

    public function setOpenSaturdays(bool $openSaturdays): self
    {
        $this->openSaturdays = $openSaturdays;

        return $this;
    }

    public function getOpenSundays(): ?bool
    {
        return $this->openSundays;
    }

    public function setOpenSundays(bool $openSundays): self
    {
        $this->openSundays = $openSundays;

        return $this;
    }

    public function getOpenTimeMon(): ?\DateTimeInterface
    {
        return $this->openTimeMon;
    }

    public function setOpenTimeMon(\DateTimeInterface $openTimeMon): self
    {
        $this->openTimeMon = $openTimeMon;

        return $this;
    }

    public function getOpenTimeTue(): ?\DateTimeInterface
    {
        return $this->openTimeTue;
    }

    public function setOpenTimeTue(\DateTimeInterface $openTimeTue): self
    {
        $this->openTimeTue = $openTimeTue;

        return $this;
    }

    public function getOpenTimeWed(): ?\DateTimeInterface
    {
        return $this->openTimeWed;
    }

    public function setOpenTimeWed(\DateTimeInterface $openTimeWed): self
    {
        $this->openTimeWed = $openTimeWed;

        return $this;
    }

    public function getOpenTimeThu(): ?\DateTimeInterface
    {
        return $this->openTimeThu;
    }

    public function setOpenTimeThu(\DateTimeInterface $openTimeThu): self
    {
        $this->openTimeThu = $openTimeThu;

        return $this;
    }

    public function getOpenTimeFri(): ?\DateTimeInterface
    {
        return $this->openTimeFri;
    }

    public function setOpenTimeFri(\DateTimeInterface $openTimeFri): self
    {
        $this->openTimeFri = $openTimeFri;

        return $this;
    }

    public function getOpenTimeSat(): ?\DateTimeInterface
    {
        return $this->openTimeSat;
    }

    public function setOpenTimeSat(\DateTimeInterface $openTimeSat): self
    {
        $this->openTimeSat = $openTimeSat;

        return $this;
    }

    public function getOpenTimeSun(): ?\DateTimeInterface
    {
        return $this->openTimeSun;
    }

    public function setOpenTimeSun(\DateTimeInterface $openTimeSun): self
    {
        $this->openTimeSun = $openTimeSun;

        return $this;
    }

    public function getCloseTimeMon(): ?\DateTimeInterface
    {
        return $this->closeTimeMon;
    }

    public function setCloseTimeMon(\DateTimeInterface $closeTimeMon): self
    {
        $this->closeTimeMon = $closeTimeMon;

        return $this;
    }

    public function getCloseTimeTue(): ?\DateTimeInterface
    {
        return $this->closeTimeTue;
    }

    public function setCloseTimeTue(\DateTimeInterface $closeTimeTue): self
    {
        $this->closeTimeTue = $closeTimeTue;

        return $this;
    }

    public function getCloseTimeWed(): ?\DateTimeInterface
    {
        return $this->closeTimeWed;
    }

    public function setCloseTimeWed(\DateTimeInterface $closeTimeWed): self
    {
        $this->closeTimeWed = $closeTimeWed;

        return $this;
    }

    public function getCloseTimeThu(): ?\DateTimeInterface
    {
        return $this->closeTimeThu;
    }

    public function setCloseTimeThu(\DateTimeInterface $closeTimeThu): self
    {
        $this->closeTimeThu = $closeTimeThu;

        return $this;
    }

    public function getCloseTimeFri(): ?\DateTimeInterface
    {
        return $this->closeTimeFri;
    }

    public function setCloseTimeFri(\DateTimeInterface $closeTimeFri): self
    {
        $this->closeTimeFri = $closeTimeFri;

        return $this;
    }

    public function getCloseTimeSat(): ?\DateTimeInterface
    {
        return $this->closeTimeSat;
    }

    public function setCloseTimeSat(\DateTimeInterface $closeTimeSat): self
    {
        $this->closeTimeSat = $closeTimeSat;

        return $this;
    }

    public function getCloseTimeSun(): ?\DateTimeInterface
    {
        return $this->closeTimeSun;
    }

    public function setCloseTimeSun(\DateTimeInterface $closeTimeSun): self
    {
        $this->closeTimeSun = $closeTimeSun;

        return $this;
    }

    public function getLunchEnabled(): ?bool
    {
        return $this->lunchEnabled;
    }

    public function setLunchEnabled(bool $lunchEnabled): self
    {
        $this->lunchEnabled = $lunchEnabled;

        return $this;
    }

    public function getLunchStartTime(): ?\DateTimeInterface
    {
        return $this->lunchStartTime;
    }

    public function setLunchStartTime(\DateTimeInterface $lunchStartTime): self
    {
        $this->lunchStartTime = $lunchStartTime;

        return $this;
    }

    public function getLunchEndTime(): ?\DateTimeInterface
    {
        return $this->lunchEndTime;
    }

    public function setLunchEndTime(\DateTimeInterface $lunchEndTime): self
    {
        $this->lunchEndTime = $lunchEndTime;

        return $this;
    }

    public function getAfterhoursPickupAllowed(): ?bool
    {
        return $this->afterhoursPickupAllowed;
    }

    public function setAfterhoursPickupAllowed(bool $afterhoursPickupAllowed): self
    {
        $this->afterhoursPickupAllowed = $afterhoursPickupAllowed;

        return $this;
    }

    public function getAfterhoursPickupLocationId(): ?int
    {
        return $this->afterhoursPickupLocationId;
    }

    public function setAfterhoursPickupLocationId(int $afterhoursPickupLocationId): self
    {
        $this->afterhoursPickupLocationId = $afterhoursPickupLocationId;

        return $this;
    }

    public function getAfterhoursPickupFee(): ?string
    {
        return $this->afterhoursPickupFee;
    }

    public function setAfterhoursPickupFee(string $afterhoursPickupFee): self
    {
        $this->afterhoursPickupFee = $afterhoursPickupFee;

        return $this;
    }

    public function getAfterhoursReturnAllowed(): ?bool
    {
        return $this->afterhoursReturnAllowed;
    }

    public function setAfterhoursReturnAllowed(bool $afterhoursReturnAllowed): self
    {
        $this->afterhoursReturnAllowed = $afterhoursReturnAllowed;

        return $this;
    }

    public function getAfterhoursReturnLocationId(): ?int
    {
        return $this->afterhoursReturnLocationId;
    }

    public function setAfterhoursReturnLocationId(int $afterhoursReturnLocationId): self
    {
        $this->afterhoursReturnLocationId = $afterhoursReturnLocationId;

        return $this;
    }

    public function getAfterhoursReturnFee(): ?string
    {
        return $this->afterhoursReturnFee;
    }

    public function setAfterhoursReturnFee(string $afterhoursReturnFee): self
    {
        $this->afterhoursReturnFee = $afterhoursReturnFee;

        return $this;
    }

    public function getLocationOrder(): ?int
    {
        return $this->locationOrder;
    }

    public function setLocationOrder(int $locationOrder): self
    {
        $this->locationOrder = $locationOrder;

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
