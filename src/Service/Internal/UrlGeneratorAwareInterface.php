<?php

namespace App\Service\Internal;

use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

interface UrlGeneratorAwareInterface
{
    public function setUrlGenerator(UrlGeneratorInterface $urlGenerator);
    public function getUrlGenerator(): ?UrlGeneratorInterface;
}