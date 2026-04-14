<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclLocaleMap
 *
 * @ORM\Table(name="idrive_icl_locale_map")
 * @ORM\Entity
 */
class IdriveIclLocaleMap
{
    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=7, nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="locale", type="string", length=35, nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     */
    private $locale;

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getLocale(): ?string
    {
        return $this->locale;
    }


}
