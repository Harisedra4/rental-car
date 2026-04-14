<?php

namespace App\Legacy\Repository\Extra;


use App\Legacy\Entity\Extra\Collection\ExtraPriceCollection;
use App\Legacy\Repository\AbstractRepository;
use App\Legacy\Service\Database\Connector;
use App\Legacy\Transformer\Extra\ExtraPriceTransformer;

class ExtraPriceRepository extends AbstractRepository
{
    /**
     * @var ExtraPriceTransformer
     */
    private $extraPriceTransformer;

    public function __construct(
        Connector $databaseConnector,
        ExtraPriceTransformer $extraPriceTransformer
    ) {
        parent::__construct($databaseConnector);

        $this->extraPriceTransformer = $extraPriceTransformer;
    }

    public function getExtras(): ExtraPriceCollection
    {
        $sql = 'SELECT e.extra_name, e.extra_sku, e.extra_id, e.extra_id, e.price '.
               'FROM idrive_car_rental_extras e '
        ;

        $extras = $this->findAll($sql);

        $transformedExtras = [];
        if (is_array($extras)) {
            $transformedExtras = array_map(function($extra) {
                return $this->extraPriceTransformer->fromDb($extra);
            }, $extras);
        }

        return new ExtraPriceCollection($transformedExtras);
    }
}