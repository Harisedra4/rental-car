<?php

namespace App\DataFixtures\Term;

use App\Entity\TermsConditions\Terms;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;


class TermFixtures extends Fixture
{
    const TERMS = [
        'DEFINITIONS',
        'RISK, DELIVERY AND RETURN',
        'WARRANTIES BY YOU',
        'PAYMENTS',
        'LIABILITY WAIVERS',
        'EXTENSION OF RENTAL PERIOD',
        'TERMINATION',
        'INDEMNITY',
        'RESPONSIBILITY AFTER LOSS OR DAMAGE TO VEHICLE',
        'GENERAL'
    ];
    public function load(ObjectManager $manager)
    {
        foreach (self::TERMS as $term) {
            $termEntity = new Terms();
            $termEntity->setTitle($term);
            $termEntity->setDescription('');

            $manager->persist($termEntity);
        }

        $manager->flush();
    }
}
