<?php

namespace App\Legacy\Entity\Extra\Collection;


use App\Legacy\Entity\Extra\ExtraPrice;
use Doctrine\Common\Collections\ArrayCollection;

class ExtraPriceCollection extends ArrayCollection
{
    public function getExtraPrice(string $extraName): ?ExtraPrice
    {
        $filtered =  $this->filter(function(ExtraPrice $extraPrice) use ($extraName) {
            return $extraPrice->getName() == $extraName;
        })->toArray();

        if (is_array($filtered)) {
            return array_pop($filtered);
        }

        return null;
    }

}