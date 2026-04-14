<?php

namespace App\Tests\Controller\Admin\Vehicle;

use App\Entity\Booking\BookingStatus;
use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleBlockingPeriod;
use App\Entity\Vehicle\VehicleOccupation;
use App\Repository\Vehicle\VehicleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class BlockingPeriodControllerTest extends WebTestCase
{
    private $entityManager;
    private $vehicleRepository;
    private $testVehicle;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        $this->vehicleRepository = $this->entityManager->getRepository(Vehicle::class);
        
        // Créer un véhicule de test
        $this->testVehicle = $this->createTestVehicle();
    }

    protected function tearDown(): void
    {
        // Nettoyer les données de test
        $this->cleanupTestData();
        parent::tearDown();
    }

    public function testNewBlockingPeriodFormRenders(): void
    {
        $client = static::createClient();
        
        // Tester l'accès au formulaire de création
        $crawler = $client->request('GET', '/vehicle/blocking-period/new');
        
        $this->assertEquals(Response::HTTP_OK, $client->getResponse()->getStatusCode());
        $this->assertSelectorExists('form');
        $this->assertSelectorExists('select[name="vehicle_blocking_period[vehicle]"]');
        $this->assertSelectorExists('input[name="vehicle_blocking_period[startDate]"]');
        $this->assertSelectorExists('input[name="vehicle_blocking_period[endDate]"]');
        $this->assertSelectorExists('textarea[name="vehicle_blocking_period[description]"]');
    }

    public function testNewBlockingPeriodWithVehicleParameter(): void
    {
        $client = static::createClient();
        
        // Tester l'accès au formulaire avec un véhicule pré-sélectionné
        $crawler = $client->request('GET', '/vehicle/blocking-period/new?vehicle=' . $this->testVehicle->getId());
        
        $this->assertEquals(Response::HTTP_OK, $client->getResponse()->getStatusCode());
        $this->assertSelectorExists('form');
        
        // Vérifier que le véhicule est pré-sélectionné
        $vehicleSelect = $crawler->filter('select[name="vehicle_blocking_period[vehicle]"] option[selected]');
        $this->assertCount(1, $vehicleSelect);
    }

    public function testSuccessfulBlockingPeriodCreation(): void
    {
        $client = static::createClient();
        
        $crawler = $client->request('GET', '/vehicle/blocking-period/new');
        
        $form = $crawler->selectButton('Submit')->form([
            'vehicle_blocking_period[vehicle]' => $this->testVehicle->getId(),
            'vehicle_blocking_period[startDate]' => '2025-12-01T10:00:00',
            'vehicle_blocking_period[endDate]' => '2025-12-10T18:00:00',
            'vehicle_blocking_period[description]' => 'Test blocking period'
        ]);

        $client->submit($form);
        
        // Vérifier la redirection après création réussie
        $this->assertResponseRedirects();
        $client->followRedirect();
        
        // Vérifier que la période de blocage a été créée
        $blockingPeriod = $this->entityManager->getRepository(VehicleBlockingPeriod::class)
            ->findOneBy(['vehicle' => $this->testVehicle]);
        
        $this->assertNotNull($blockingPeriod);
        $this->assertEquals('Test blocking period', $blockingPeriod->getDescription());
        $this->assertEquals(new \DateTime('2025-12-01T10:00:00'), $blockingPeriod->getStartDate());
        $this->assertEquals(new \DateTime('2025-12-10T18:00:00'), $blockingPeriod->getEndDate());
    }

    public function testBlockingPeriodCreationWithOccupiedVehicle(): void
    {
        $client = static::createClient();
        
        // Créer une occupation active pour le véhicule de test
        $this->createTestOccupation(
            $this->testVehicle,
            new \DateTime('2025-12-05T10:00:00'),
            new \DateTime('2025-12-15T18:00:00'),
            'TEST-BOOKING-001',
            'accepted'
        );
        
        $crawler = $client->request('GET', '/vehicle/blocking-period/new');
        
        // Essayer de créer une période de blocage qui chevauche avec l'occupation
        $form = $crawler->selectButton('Submit')->form([
            'vehicle_blocking_period[vehicle]' => $this->testVehicle->getId(),
            'vehicle_blocking_period[startDate]' => '2025-12-01T10:00:00',
            'vehicle_blocking_period[endDate]' => '2025-12-10T18:00:00',
            'vehicle_blocking_period[description]' => 'Test blocking period with conflict'
        ]);

        $client->submit($form);
        
        // Vérifier que la validation échoue
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorExists('.alert-danger');
        $this->assertStringContainsString('not available for the selected period', $client->getResponse()->getContent());
        
        // Vérifier qu'aucune période de blocage n'a été créée
        $blockingPeriod = $this->entityManager->getRepository(VehicleBlockingPeriod::class)
            ->findOneBy(['vehicle' => $this->testVehicle]);
        $this->assertNull($blockingPeriod);
    }

    public function testBlockingPeriodCreationWithExistingBlockingPeriod(): void
    {
        $client = static::createClient();
        
        // Créer une période de blocage existante
        $existingBlockingPeriod = new VehicleBlockingPeriod();
        $existingBlockingPeriod->setVehicle($this->testVehicle);
        $existingBlockingPeriod->setStartDate(new \DateTime('2025-12-05T10:00:00'));
        $existingBlockingPeriod->setEndDate(new \DateTime('2025-12-15T18:00:00'));
        $existingBlockingPeriod->setDescription('Existing blocking period');
        
        $this->entityManager->persist($existingBlockingPeriod);
        $this->entityManager->flush();
        
        $crawler = $client->request('GET', '/vehicle/blocking-period/new');
        
        // Essayer de créer une période de blocage qui chevauche
        $form = $crawler->selectButton('Submit')->form([
            'vehicle_blocking_period[vehicle]' => $this->testVehicle->getId(),
            'vehicle_blocking_period[startDate]' => '2025-12-01T10:00:00',
            'vehicle_blocking_period[endDate]' => '2025-12-10T18:00:00',
            'vehicle_blocking_period[description]' => 'Test blocking period with conflict'
        ]);

        $client->submit($form);
        
        // Vérifier que la validation échoue
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorExists('.alert-danger');
        $this->assertStringContainsString('not available for the selected period', $client->getResponse()->getContent());
    }

    public function testBlockingPeriodCreationWithCanceledOccupation(): void
    {
        $client = static::createClient();
        
        // Créer une occupation annulée pour le véhicule de test
        $this->createTestOccupation(
            $this->testVehicle,
            new \DateTime('2025-12-05T10:00:00'),
            new \DateTime('2025-12-15T18:00:00'),
            'TEST-BOOKING-002',
            'canceled'
        );
        
        $crawler = $client->request('GET', '/vehicle/blocking-period/new');
        
        // Essayer de créer une période de blocage qui chevauche avec l'occupation annulée
        $form = $crawler->selectButton('Submit')->form([
            'vehicle_blocking_period[vehicle]' => $this->testVehicle->getId(),
            'vehicle_blocking_period[startDate]' => '2025-12-01T10:00:00',
            'vehicle_blocking_period[endDate]' => '2025-12-10T18:00:00',
            'vehicle_blocking_period[description]' => 'Test blocking period with canceled occupation'
        ]);

        $client->submit($form);
        
        // Vérifier que la création réussit (occupation annulée ne bloque pas)
        $this->assertResponseRedirects();
        $client->followRedirect();
        
        // Vérifier que la période de blocage a été créée
        $blockingPeriod = $this->entityManager->getRepository(VehicleBlockingPeriod::class)
            ->findOneBy(['vehicle' => $this->testVehicle]);
        
        $this->assertNotNull($blockingPeriod);
        $this->assertEquals('Test blocking period with canceled occupation', $blockingPeriod->getDescription());
    }

    public function testEditBlockingPeriod(): void
    {
        $client = static::createClient();
        
        // Créer une période de blocage existante
        $blockingPeriod = new VehicleBlockingPeriod();
        $blockingPeriod->setVehicle($this->testVehicle);
        $blockingPeriod->setStartDate(new \DateTime('2025-12-01T10:00:00'));
        $blockingPeriod->setEndDate(new \DateTime('2025-12-10T18:00:00'));
        $blockingPeriod->setDescription('Original blocking period');
        
        $this->entityManager->persist($blockingPeriod);
        $this->entityManager->flush();
        
        // Tester l'édition
        $crawler = $client->request('GET', '/vehicle/blocking-period/' . $blockingPeriod->getId() . '/edit');
        
        $this->assertEquals(Response::HTTP_OK, $client->getResponse()->getStatusCode());
        $this->assertSelectorExists('form');
        
        // Modifier la description
        $form = $crawler->selectButton('Submit')->form([
            'vehicle_blocking_period[vehicle]' => $this->testVehicle->getId(),
            'vehicle_blocking_period[startDate]' => '2025-12-01T10:00:00',
            'vehicle_blocking_period[endDate]' => '2025-12-10T18:00:00',
            'vehicle_blocking_period[description]' => 'Modified blocking period'
        ]);

        $client->submit($form);
        
        // Vérifier la redirection après modification
        $this->assertResponseRedirects();
        
        // Vérifier que la modification a été sauvegardée
        $this->entityManager->refresh($blockingPeriod);
        $this->assertEquals('Modified blocking period', $blockingPeriod->getDescription());
    }

    public function testDeleteBlockingPeriod(): void
    {
        $client = static::createClient();
        
        // Créer une période de blocage existante
        $blockingPeriod = new VehicleBlockingPeriod();
        $blockingPeriod->setVehicle($this->testVehicle);
        $blockingPeriod->setStartDate(new \DateTime('2025-12-01T10:00:00'));
        $blockingPeriod->setEndDate(new \DateTime('2025-12-10T18:00:00'));
        $blockingPeriod->setDescription('Blocking period to delete');
        
        $this->entityManager->persist($blockingPeriod);
        $this->entityManager->flush();
        $blockingPeriodId = $blockingPeriod->getId();
        
        // Tester la suppression
        $client->request('GET', '/vehicle/blocking-period/' . $blockingPeriodId . '/delete');
        
        // Vérifier la redirection après suppression
        $this->assertResponseRedirects();
        
        // Vérifier que la période de blocage a été supprimée
        $deletedBlockingPeriod = $this->entityManager->getRepository(VehicleBlockingPeriod::class)
            ->find($blockingPeriodId);
        $this->assertNull($deletedBlockingPeriod);
    }

    private function createTestVehicle(): Vehicle
    {
        $vehicle = new Vehicle();
        $vehicle->setNumber('TEST-VEHICLE-001');
        $vehicle->setStatus('ACTIVE');
        $vehicle->setModel('Test Model');
        // $vehicle->setLegacyModel('Test Legacy Model'); // Commenté car peut causer des erreurs de type
        
        $this->entityManager->persist($vehicle);
        $this->entityManager->flush();
        
        return $vehicle;
    }

    private function createTestOccupation(
        Vehicle $vehicle,
        \DateTime $startDate,
        \DateTime $endDate,
        string $bookingReference,
        string $status
    ): void {
        $occupation = new VehicleOccupation();
        $occupation->setVehicle($vehicle);
        $occupation->setStartDate($startDate);
        $occupation->setEndDate($endDate);
        $occupation->setBookingReference($bookingReference);
        
        $this->entityManager->persist($occupation);
        
        // Créer le statut de réservation
        $bookingStatus = new BookingStatus();
        $bookingStatus->setBookingReference($bookingReference);
        $bookingStatus->setStatus($status);
        
        $this->entityManager->persist($bookingStatus);
        $this->entityManager->flush();
    }

    private function cleanupTestData(): void
    {
        // Supprimer toutes les données de test
        $this->entityManager->createQuery('DELETE FROM App\Entity\Vehicle\VehicleBlockingPeriod bp WHERE bp.vehicle = :vehicle')
            ->setParameter('vehicle', $this->testVehicle)
            ->execute();
            
        $this->entityManager->createQuery('DELETE FROM App\Entity\Vehicle\VehicleOccupation vo WHERE vo.vehicle = :vehicle')
            ->setParameter('vehicle', $this->testVehicle)
            ->execute();
            
        $this->entityManager->createQuery('DELETE FROM App\Entity\Booking\BookingStatus bs WHERE bs.bookingReference LIKE :pattern')
            ->setParameter('pattern', 'TEST-BOOKING-%')
            ->execute();
            
        $this->entityManager->remove($this->testVehicle);
        $this->entityManager->flush();
    }
}
