<?php

namespace App\DataFixtures\User;

use App\Entity\User\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class UserFixtures extends Fixture
{
    /**
     * @var UserPasswordEncoderInterface $userPasswordEncoder
     */
    private $userPasswordEncoder;

    /**
     * UserFixtures constructor.
     * @param UserPasswordEncoderInterface $userPasswordEncoder
     */
    public function __construct(
        UserPasswordEncoderInterface $userPasswordEncoder
    ) {
        $this->userPasswordEncoder = $userPasswordEncoder;
    }

    public function load(ObjectManager $manager)
    {
        $superAdmin = new User();
        $superAdmin->setUuid(Uuid::uuid4()->toString());
        $superAdmin->setEmail('mnrosun@gmail.com');
        $superAdmin->setUsername('superadmin');
        $superAdmin->setName('Admin');
        $superAdmin->setIsActive(true);
        $superAdmin->setRoles(['ROLE_SUPER_ADMIN']);
        $superAdmin->setPassword($this->userPasswordEncoder->encodePassword($superAdmin, 'superadmin'));

        $zone88Admin = new User();
        $zone88Admin->setUuid(Uuid::uuid4()->toString());
        $zone88Admin->setEmail('cris@zone88.biz');
        $zone88Admin->setUsername('cris');
        $zone88Admin->setName('Crisnen Aurmoogum');
        $zone88Admin->setIsActive(true);
        $zone88Admin->setRoles(['ROLE_SUPER_ADMIN']);
        $zone88Admin->setPassword($this->userPasswordEncoder->encodePassword($zone88Admin, 'cris'));

        $manager->persist($superAdmin);
        $manager->persist($zone88Admin);

        $manager->flush();
    }
}
