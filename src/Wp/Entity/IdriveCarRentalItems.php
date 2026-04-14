<?php

namespace App\Wp\Entity;

use App\Entity\Vehicle\Vehicle;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalItems - Model de voitures
 *
 * @ORM\Table(name="idrive_car_rental_items", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="body_type_id", columns={"body_type_id"}), @ORM\Index(name="display_in_calendar", columns={"display_in_calendar"}), @ORM\Index(name="display_in_item_list", columns={"display_in_item_list"}), @ORM\Index(name="display_in_price_table", columns={"display_in_price_table"}), @ORM\Index(name="display_in_slider", columns={"display_in_slider"}), @ORM\Index(name="enabled", columns={"enabled"}), @ORM\Index(name="fuel_type_id", columns={"fuel_type_id"}), @ORM\Index(name="item_description_page_id", columns={"item_page_id"}), @ORM\Index(name="item_sku", columns={"item_sku"}), @ORM\Index(name="manufacturer_id", columns={"manufacturer_id"}), @ORM\Index(name="max_units_per_booking", columns={"max_units_per_booking"}), @ORM\Index(name="partner_id", columns={"partner_id"}), @ORM\Index(name="price_group_id", columns={"price_group_id"}), @ORM\Index(name="transmission_type_id", columns={"transmission_type_id"}), @ORM\Index(name="units_in_stock", columns={"units_in_stock"})})
 * @ORM\Entity
 */
class IdriveCarRentalItems
{
    /**
     * @var int
     *
     * @ORM\Column(name="item_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $itemId;

    /**
     * @var string
     *
     * @ORM\Column(name="item_sku", type="string", length=50, nullable=false)
     */
    private $itemSku;

    /**
     * @var int
     *
     * @ORM\Column(name="item_page_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $itemPageId = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="partner_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $partnerId = '0';

    /**
     * @var IdriveCarRentalManufacturers|null
     * @ORM\ManyToOne(targetEntity=IdriveCarRentalManufacturers::class)
     * @ORM\JoinColumn(name="manufacturer_id", referencedColumnName="manufacturer_id", nullable=false)
     */
    private $manufacturer = null;

    /**
     * @var IdriveCarRentalBodyTypes|null
     * @ORM\ManyToOne(targetEntity=IdriveCarRentalBodyTypes::class)
     * @ORM\JoinColumn(name="body_type_id", referencedColumnName="body_type_id", nullable=true)
     */
    private $bodyType = null;

    /**
     * @var IdriveCarRentalTransmissionTypes|null
     * @ORM\ManyToOne(targetEntity=IdriveCarRentalTransmissionTypes::class)
     * @ORM\JoinColumn(name="transmission_type_id", referencedColumnName="transmission_type_id", nullable=true)
     */
    private $transmissionType = null;

    /**
     * @var IdriveCarRentalFuelTypes|null
     * @ORM\ManyToOne(targetEntity=IdriveCarRentalFuelTypes::class)
     * @ORM\JoinColumn(name="fuel_type_id", referencedColumnName="fuel_type_id", nullable=true)
     */
    private $fuelType = null;

    /**
     * @var string
     *
     * @ORM\Column(name="model_name", type="string", length=255, nullable=false)
     */
    private $modelName;

    /**
     * @var string
     *
     * @ORM\Column(name="item_image_1", type="string", length=255, nullable=false)
     */
    private $itemImage1 = '';

    /**
     * @var string
     *
     * @ORM\Column(name="item_image_2", type="string", length=255, nullable=false)
     */
    private $itemImage2 = '';

    /**
     * @var string
     *
     * @ORM\Column(name="item_image_3", type="string", length=255, nullable=false)
     */
    private $itemImage3 = '';

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_item_image_1", type="boolean", nullable=false)
     */
    private $demoItemImage1 = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_item_image_2", type="boolean", nullable=false)
     */
    private $demoItemImage2 = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_item_image_3", type="boolean", nullable=false)
     */
    private $demoItemImage3 = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="mileage", type="string", length=50, nullable=false)
     */
    private $mileage;

    /**
     * @var string
     *
     * @ORM\Column(name="fuel_consumption", type="string", length=255, nullable=false)
     */
    private $fuelConsumption;

    /**
     * @var string
     *
     * @ORM\Column(name="engine_capacity", type="string", length=255, nullable=false)
     */
    private $engineCapacity;

    /**
     * @var int
     *
     * @ORM\Column(name="max_passengers", type="integer", nullable=false, options={"default"="5","unsigned"=true})
     */
    private $maxPassengers = 5;

    /**
     * @var int
     *
     * @ORM\Column(name="max_luggage", type="integer", nullable=false, options={"default"="2","unsigned"=true})
     */
    private $maxLuggage = 2;

    /**
     * @var int
     *
     * @ORM\Column(name="item_doors", type="integer", nullable=false, options={"default"="5","unsigned"=true})
     */
    private $itemDoors = 5;

    /**
     * @var int
     *
     * @ORM\Column(name="min_driver_age", type="integer", nullable=false, options={"default"="18","unsigned"=true})
     */
    private $minDriverAge = 18;


    /**
     * @var IdriveCarRentalPriceGroups|null
     * @ORM\ManyToOne(targetEntity=IdriveCarRentalPriceGroups::class)
     * @ORM\JoinColumn(name="price_group_id", referencedColumnName="price_group_id", nullable=true)
     */
    private $priceGroup = null;

    /**
     * @var string
     *
     * @ORM\Column(name="fixed_rental_deposit", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $fixedRentalDeposit = '0.00';

    /**
     * @var int
     *
     * @ORM\Column(name="units_in_stock", type="integer", nullable=false, options={"default"="1","unsigned"=true})
     */
    private $unitsInStock = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="max_units_per_booking", type="integer", nullable=false, options={"default"="1","unsigned"=true})
     */
    private $maxUnitsPerBooking = 1;

    /**
     * @var bool
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=false, options={"default"="1"})
     */
    private $enabled = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="display_in_slider", type="boolean", nullable=false, options={"default"="1"})
     */
    private $displayInSlider = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="display_in_item_list", type="boolean", nullable=false, options={"default"="1"})
     */
    private $displayInItemList = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="display_in_price_table", type="boolean", nullable=false, options={"default"="1"})
     */
    private $displayInPriceTable = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="display_in_calendar", type="boolean", nullable=false, options={"default"="1"})
     */
    private $displayInCalendar = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="options_display_mode", type="boolean", nullable=false, options={"default"="1"})
     */
    private $optionsDisplayMode = true;

    /**
     * @var string
     *
     * @ORM\Column(name="options_measurement_unit", type="string", length=25, nullable=false)
     */
    private $optionsMeasurementUnit;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="terms_conditions", type="text", length=0, nullable=true)
     */
    private $termsConditions;

    /**
     * @var IdriveCarRentalItemFeatures[]|null
     * @ORM\OneToMany(targetEntity=IdriveCarRentalItemFeatures::class, mappedBy="item")
     */
    private $features;

    public function __construct()
    {
        $this->features = new ArrayCollection();
    }


    /**
     * @return Collection<int, IdriveCarRentalItemFeatures>
     */
    public function getFeatures(): Collection
    {
        return $this->features;
    }

    public function addFeature(IdriveCarRentalItemFeatures $feature): self
    {
        if (!$this->features->contains($feature)) {
            $this->features[] = $feature;
            $feature->setItem($this);
        }

        return $this;
    }

    public function removeFeature(IdriveCarRentalItemFeatures $feature): self
    {
        if ($this->features->removeElement($feature)) {
            // set the owning side to null (unless already changed)
            if ($feature->getItem() === $this) {
                $feature->setItem(null);
            }
        }

        return $this;
    }

    public function getItemId(): ?int
    {
        return $this->itemId;
    }

    public function getItemSku(): ?string
    {
        return $this->itemSku;
    }

    public function setItemSku(string $itemSku): self
    {
        $this->itemSku = $itemSku;

        return $this;
    }

    public function getItemPageId(): ?int
    {
        return $this->itemPageId;
    }

    public function setItemPageId(int $itemPageId): self
    {
        $this->itemPageId = $itemPageId;

        return $this;
    }

    public function getPartnerId(): ?int
    {
        return $this->partnerId;
    }

    public function setPartnerId(int $partnerId): self
    {
        $this->partnerId = $partnerId;

        return $this;
    }

    public function getManufacturer(): ?IdriveCarRentalManufacturers
    {
        return $this->manufacturer;
    }

    public function setManufacturer(IdriveCarRentalManufacturers $manufacturer): self
    {
        $this->manufacturer = $manufacturer;

        return $this;
    }

    public function getModelName(): ?string
    {
        return $this->modelName;
    }

    public function setModelName(string $modelName): self
    {
        $this->modelName = $modelName;

        return $this;
    }

    public function getItemImage1(): ?string
    {
        return $this->itemImage1;
    }

    public function setItemImage1(string $itemImage1): self
    {
        $this->itemImage1 = $itemImage1;

        return $this;
    }

    public function getItemImage2(): ?string
    {
        return $this->itemImage2;
    }

    public function setItemImage2(string $itemImage2): self
    {
        $this->itemImage2 = $itemImage2;

        return $this;
    }

    public function getItemImage3(): ?string
    {
        return $this->itemImage3;
    }

    public function setItemImage3(string $itemImage3): self
    {
        $this->itemImage3 = $itemImage3;

        return $this;
    }

    public function getDemoItemImage1(): ?bool
    {
        return $this->demoItemImage1;
    }

    public function setDemoItemImage1(bool $demoItemImage1): self
    {
        $this->demoItemImage1 = $demoItemImage1;

        return $this;
    }

    public function getDemoItemImage2(): ?bool
    {
        return $this->demoItemImage2;
    }

    public function setDemoItemImage2(bool $demoItemImage2): self
    {
        $this->demoItemImage2 = $demoItemImage2;

        return $this;
    }

    public function getDemoItemImage3(): ?bool
    {
        return $this->demoItemImage3;
    }

    public function setDemoItemImage3(bool $demoItemImage3): self
    {
        $this->demoItemImage3 = $demoItemImage3;

        return $this;
    }

    public function getMileage(): ?string
    {
        return $this->mileage;
    }

    public function setMileage(string $mileage): self
    {
        $this->mileage = $mileage;

        return $this;
    }

    public function getFuelConsumption(): ?string
    {
        return $this->fuelConsumption;
    }

    public function setFuelConsumption(string $fuelConsumption): self
    {
        $this->fuelConsumption = $fuelConsumption;

        return $this;
    }

    public function getEngineCapacity(): ?string
    {
        return $this->engineCapacity;
    }

    public function setEngineCapacity(string $engineCapacity): self
    {
        $this->engineCapacity = $engineCapacity;

        return $this;
    }

    public function getMaxPassengers(): ?int
    {
        return $this->maxPassengers;
    }

    public function setMaxPassengers(int $maxPassengers): self
    {
        $this->maxPassengers = $maxPassengers;

        return $this;
    }

    public function getMaxLuggage(): ?int
    {
        return $this->maxLuggage;
    }

    public function setMaxLuggage(int $maxLuggage): self
    {
        $this->maxLuggage = $maxLuggage;

        return $this;
    }

    public function getItemDoors(): ?int
    {
        return $this->itemDoors;
    }

    public function setItemDoors(int $itemDoors): self
    {
        $this->itemDoors = $itemDoors;

        return $this;
    }

    public function getMinDriverAge(): ?int
    {
        return $this->minDriverAge;
    }

    public function setMinDriverAge(int $minDriverAge): self
    {
        $this->minDriverAge = $minDriverAge;

        return $this;
    }

    public function getPriceGroupId(): ?int
    {
        return $this->priceGroupId;
    }

    public function setPriceGroupId(int $priceGroupId): self
    {
        $this->priceGroupId = $priceGroupId;

        return $this;
    }

    public function getFixedRentalDeposit(): ?string
    {
        return $this->fixedRentalDeposit;
    }

    public function setFixedRentalDeposit(string $fixedRentalDeposit): self
    {
        $this->fixedRentalDeposit = $fixedRentalDeposit;

        return $this;
    }

    public function getUnitsInStock(): ?int
    {
        return $this->unitsInStock;
    }

    public function setUnitsInStock(int $unitsInStock): self
    {
        $this->unitsInStock = $unitsInStock;

        return $this;
    }

    public function getMaxUnitsPerBooking(): ?int
    {
        return $this->maxUnitsPerBooking;
    }

    public function setMaxUnitsPerBooking(int $maxUnitsPerBooking): self
    {
        $this->maxUnitsPerBooking = $maxUnitsPerBooking;

        return $this;
    }

    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }

    public function setEnabled(bool $enabled): self
    {
        $this->enabled = $enabled;

        return $this;
    }

    public function getDisplayInSlider(): ?bool
    {
        return $this->displayInSlider;
    }

    public function setDisplayInSlider(bool $displayInSlider): self
    {
        $this->displayInSlider = $displayInSlider;

        return $this;
    }

    public function getDisplayInItemList(): ?bool
    {
        return $this->displayInItemList;
    }

    public function setDisplayInItemList(bool $displayInItemList): self
    {
        $this->displayInItemList = $displayInItemList;

        return $this;
    }

    public function getDisplayInPriceTable(): ?bool
    {
        return $this->displayInPriceTable;
    }

    public function setDisplayInPriceTable(bool $displayInPriceTable): self
    {
        $this->displayInPriceTable = $displayInPriceTable;

        return $this;
    }

    public function getDisplayInCalendar(): ?bool
    {
        return $this->displayInCalendar;
    }

    public function setDisplayInCalendar(bool $displayInCalendar): self
    {
        $this->displayInCalendar = $displayInCalendar;

        return $this;
    }

    public function getOptionsDisplayMode(): ?bool
    {
        return $this->optionsDisplayMode;
    }

    public function setOptionsDisplayMode(bool $optionsDisplayMode): self
    {
        $this->optionsDisplayMode = $optionsDisplayMode;

        return $this;
    }

    public function getOptionsMeasurementUnit(): ?string
    {
        return $this->optionsMeasurementUnit;
    }

    public function setOptionsMeasurementUnit(string $optionsMeasurementUnit): self
    {
        $this->optionsMeasurementUnit = $optionsMeasurementUnit;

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

    public function getTermsConditions(): ?string
    {
        return $this->termsConditions;
    }

    public function setTermsConditions(?string $termsConditions): self
    {
        $this->termsConditions = $termsConditions;

        return $this;
    }

    public function getFullName(): string
    {
        $fullName = $this->getManufacturer() ? $this->getManufacturer()->getManufacturerTitle() . ' - ' : '';
        $fullName .= $this->getModelName();
        return $fullName;
    }

    public function __toString(): string
    {
        return $this->getFullName();
    }

    public function getBodyType(): ?IdriveCarRentalBodyTypes
    {
        return $this->bodyType;
    }

    public function setBodyType(?IdriveCarRentalBodyTypes $bodyType): IdriveCarRentalItems
    {
        $this->bodyType = $bodyType;
        return $this;
    }

    public function getTransmissionType(): ?IdriveCarRentalTransmissionTypes
    {
        return $this->transmissionType;
    }

    public function setTransmissionType(?IdriveCarRentalTransmissionTypes $transmissionType): IdriveCarRentalItems
    {
        $this->transmissionType = $transmissionType;
        return $this;
    }

    public function getFuelType(): ?IdriveCarRentalFuelTypes
    {
        return $this->fuelType && $this->fuelType->getFuelTypeId() === 0 ? null : $this->fuelType;
    }

    public function setFuelType(?IdriveCarRentalFuelTypes $fuelType): IdriveCarRentalItems
    {
        $this->fuelType = $fuelType;
        return $this;
    }

    public function getPriceGroup(): ?IdriveCarRentalPriceGroups
    {
        return $this->priceGroup;
    }

    public function setPriceGroup(?IdriveCarRentalPriceGroups $priceGroup): IdriveCarRentalItems
    {
        $this->priceGroup = $priceGroup;
        return $this;
    }

    public function getMake(): ?string
    {
        return $this->getManufacturer()->getManufacturerTitle();
    }
}
