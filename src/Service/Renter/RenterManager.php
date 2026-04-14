<?php


namespace App\Service\Renter;


use Endroid\QrCode\Builder\BuilderRegistryInterface;

class RenterManager
{
    /**
     * @var BuilderRegistryInterface
     */
    private $builderRegistry;

    public function __construct(
        BuilderRegistryInterface $builderRegistry
    ) {
        $this->builderRegistry = $builderRegistry;
    }

    public function getRenterQRCodePath(string $renterId, string $data)
    {
        $builder = $this->builderRegistry->getBuilder('default');
        $result  = $builder->data($data)->build();

        return $result->getDataUri();
    }

    public function getRenterQRCodePathString(string $renterId, string $data)
    {
        $builder = $this->builderRegistry->getBuilder('default');
        $result  = $builder->data($data)->build();

        return $result->getString();
    }
}
