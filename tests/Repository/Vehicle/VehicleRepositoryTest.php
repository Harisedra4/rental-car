<?php

namespace App\Tests\Repository\Vehicle;

use App\Entity\Booking\BookingStatus;
use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleBlockingPeriod;
use App\Entity\Vehicle\VehicleOccupation;
use App\Repository\Vehicle\VehicleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class VehicleRepositoryTest extends KernelTestCase
{
    private $entityManager;
    private $vehicleRepository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        $this->vehicleRepository = $this->entityManager->getRepository(Vehicle::class);
    }

    public function testGetFreeVehiclesQueryBuilderWithNoConflicts(): void
    {
        $startDate = new \DateTime('2025-12-01T10:00:00');
        $endDate = new \DateTime('2025-12-10T18:00:00');
        
        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        
        $this->assertInstanceOf(QueryBuilder::class, $qb);
        
        // Vérifier que la requête contient les bonnes conditions
        $dql = $qb->getDQL();
        $this->assertStringContainsString('NOT EXISTS', $dql);
        $this->assertStringContainsString('VehicleOccupation', $dql);
        $this->assertStringContainsString('VehicleBlockingPeriod', $dql);
    }

    public function testGetFreeVehiclesQueryBuilderWithCurrentVehicle(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-12-01T10:00:00');
        $endDate = new \DateTime('2025-12-10T18:00:00');
        
        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate, $vehicle);
        
        $this->assertInstanceOf(QueryBuilder::class, $qb);
        
        // Vérifier que la requête contient la condition pour le véhicule actuel
        $dql = $qb->getDQL();
        $this->assertStringContainsString('v.id = :currentVehicleId', $dql);
        
        // Nettoyer
        $this->entityManager->remove($vehicle);
        $this->entityManager->flush();
    }

    public function testGetFreeVehiclesQueryBuilderWithVehicleType(): void
    {
        $startDate = new \DateTime('2025-12-01T10:00:00');
        $endDate = new \DateTime('2025-12-10T18:00:00');
        $vehicleType = 'Test Model';
        
        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate, null, $vehicleType);
        
        $this->assertInstanceOf(QueryBuilder::class, $qb);
        
        // Vérifier que la requête contient la condition pour le type de véhicule
        $dql = $qb->getDQL();
        $this->assertStringContainsString('v.model = :vehType', $dql);
    }

    public function testGetFreeVehiclesQueryBuilderExcludesOccupiedVehicles(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-12-01T10:00:00');
        $endDate = new \DateTime('2025-12-10T18:00:00');
        
        // Créer une occupation active qui chevauche
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-12-05T10:00:00'),
            new \DateTime('2025-12-15T18:00:00'),
            'TEST-BOOKING-001',
            'accepted'
        );
        
        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();
        
        // Le véhicule occupé ne devrait pas être dans les résultats
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);
        
        $this->assertNotContains($vehicle->getId(), $vehicleIds);
        
        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    public function testGetFreeVehiclesQueryBuilderIncludesVehiclesWithCanceledOccupations(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-12-01T10:00:00');
        $endDate = new \DateTime('2025-12-10T18:00:00');
        
        // Créer une occupation annulée qui chevauche
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-12-05T10:00:00'),
            new \DateTime('2025-12-15T18:00:00'),
            'TEST-BOOKING-002',
            'canceled'
        );
        
        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();
        
        // Le véhicule avec occupation annulée devrait être dans les résultats
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);
        
        $this->assertContains($vehicle->getId(), $vehicleIds);
        
        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    public function testGetFreeVehiclesQueryBuilderExcludesVehiclesWithBlockingPeriods(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-12-01T10:00:00');
        $endDate = new \DateTime('2025-12-10T18:00:00');
        
        // Créer une période de blocage qui chevauche
        $blockingPeriod = new VehicleBlockingPeriod();
        $blockingPeriod->setVehicle($vehicle);
        $blockingPeriod->setStartDate(new \DateTime('2025-12-05T10:00:00'));
        $blockingPeriod->setEndDate(new \DateTime('2025-12-15T18:00:00'));
        $blockingPeriod->setDescription('Test blocking period');
        
        $this->entityManager->persist($blockingPeriod);
        $this->entityManager->flush();
        
        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();
        
        // Le véhicule avec période de blocage ne devrait pas être dans les résultats
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);
        
        $this->assertNotContains($vehicle->getId(), $vehicleIds);
        
        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    private function createTestVehicle(): Vehicle
    {
        $vehicle = new Vehicle();
        $vehicle->setNumber('TEST-VEHICLE-REPO-' . uniqid());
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

    /**
     * Test que les véhicules libres à la date de début sont retournés,
     * même s'ils ont une occupation future dans la période
     */
    public function testGetFreeVehiclesQueryBuilderIncludesVehiclesFreeAtStartDateWithFutureOccupation(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-10-01T10:00:00');
        $endDate = new \DateTime('2025-10-08T18:00:00');

        // Créer une occupation qui commence APRÈS la date de début (05/10)
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-10-05T10:00:00'),
            new \DateTime('2025-10-15T18:00:00'),
            'TEST-BOOKING-FUTURE-001',
            'accepted'
        );

        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();

        // Le véhicule DEVRAIT être dans les résultats car il est libre le 01/10
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);

        $this->assertContains($vehicle->getId(), $vehicleIds,
            'Le véhicule libre à la date de début devrait être retourné même avec occupation future');

        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    /**
     * Test que les véhicules occupés à la date de début sont exclus
     */
    public function testGetFreeVehiclesQueryBuilderExcludesVehiclesOccupiedAtStartDate(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-10-01T10:00:00');
        $endDate = new \DateTime('2025-10-08T18:00:00');

        // Créer une occupation qui chevauche la date de début (commence avant et finit après)
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-09-25T10:00:00'),
            new \DateTime('2025-10-05T18:00:00'),
            'TEST-BOOKING-OVERLAP-001',
            'accepted'
        );

        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();

        // Le véhicule NE DEVRAIT PAS être dans les résultats car il est occupé le 01/10
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);

        $this->assertNotContains($vehicle->getId(), $vehicleIds,
            'Le véhicule occupé à la date de début ne devrait pas être retourné');

        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    /**
     * Test que les véhicules avec occupation exactement à la date de début sont exclus
     */
    public function testGetFreeVehiclesQueryBuilderExcludesVehiclesWithOccupationStartingExactlyAtStartDate(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-10-01T10:00:00');
        $endDate = new \DateTime('2025-10-08T18:00:00');

        // Créer une occupation qui commence exactement à la date de début
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-10-01T10:00:00'),
            new \DateTime('2025-10-10T18:00:00'),
            'TEST-BOOKING-EXACT-001',
            'accepted'
        );

        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();

        // Le véhicule NE DEVRAIT PAS être dans les résultats
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);

        $this->assertNotContains($vehicle->getId(), $vehicleIds,
            'Le véhicule avec occupation commençant exactement à startDate ne devrait pas être retourné');

        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    /**
     * Test que les véhicules avec occupation se terminant exactement à la date de début sont retournés
     */
    public function testGetFreeVehiclesQueryBuilderIncludesVehiclesWithOccupationEndingExactlyAtStartDate(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-10-01T10:00:00');
        $endDate = new \DateTime('2025-10-08T18:00:00');

        // Créer une occupation qui se termine exactement à la date de début
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-09-25T10:00:00'),
            new \DateTime('2025-10-01T10:00:00'),
            'TEST-BOOKING-ENDING-001',
            'accepted'
        );

        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();

        // Le véhicule DEVRAIT être dans les résultats (occupation terminée)
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);

        $this->assertContains($vehicle->getId(), $vehicleIds,
            'Le véhicule avec occupation se terminant à startDate devrait être retourné');

        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    /**
     * Test que les véhicules avec occupation passée (avant startDate) sont retournés
     */
    public function testGetFreeVehiclesQueryBuilderIncludesVehiclesWithPastOccupation(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-10-01T10:00:00');
        $endDate = new \DateTime('2025-10-08T18:00:00');

        // Créer une occupation complètement dans le passé
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-09-10T10:00:00'),
            new \DateTime('2025-09-20T18:00:00'),
            'TEST-BOOKING-PAST-001',
            'accepted'
        );

        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();

        // Le véhicule DEVRAIT être dans les résultats
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);

        $this->assertContains($vehicle->getId(), $vehicleIds,
            'Le véhicule avec occupation passée devrait être retourné');

        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    /**
     * Test scénario complet: véhicule avec occupation passée, libre au début, occupation future
     */
    public function testGetFreeVehiclesQueryBuilderComplexScenario(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-10-01T10:00:00');
        $endDate = new \DateTime('2025-10-08T18:00:00');

        // Occupation passée
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-09-10T10:00:00'),
            new \DateTime('2025-09-20T18:00:00'),
            'TEST-BOOKING-COMPLEX-PAST',
            'accepted'
        );

        // Occupation future (dans la période demandée mais après startDate)
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-10-05T10:00:00'),
            new \DateTime('2025-10-10T18:00:00'),
            'TEST-BOOKING-COMPLEX-FUTURE',
            'accepted'
        );

        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate);
        $results = $qb->getQuery()->getResult();

        // Le véhicule DEVRAIT être dans les résultats car libre le 01/10
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);

        $this->assertContains($vehicle->getId(), $vehicleIds,
            'Le véhicule libre à startDate devrait être retourné malgré occupations passées et futures');

        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    /**
     * Test que currentVehicle est inclus même s'il est occupé à startDate
     */
    public function testGetFreeVehiclesQueryBuilderIncludesCurrentVehicleEvenIfOccupied(): void
    {
        $vehicle = $this->createTestVehicle();
        $startDate = new \DateTime('2025-10-01T10:00:00');
        $endDate = new \DateTime('2025-10-08T18:00:00');

        // Créer une occupation qui chevauche startDate
        $this->createTestOccupation(
            $vehicle,
            new \DateTime('2025-09-25T10:00:00'),
            new \DateTime('2025-10-05T18:00:00'),
            'TEST-BOOKING-CURRENT-001',
            'accepted'
        );

        // Rechercher avec ce véhicule comme currentVehicle
        $qb = $this->vehicleRepository->getFreeVehiclesQueryBuilder($startDate, $endDate, $vehicle);
        $results = $qb->getQuery()->getResult();

        // Le véhicule DEVRAIT être dans les résultats car c'est le currentVehicle
        $vehicleIds = array_map(function($result) {
            return $result instanceof Vehicle ? $result->getId() : $result['id'];
        }, $results);

        $this->assertContains($vehicle->getId(), $vehicleIds,
            'Le currentVehicle devrait être retourné même s\'il est occupé');

        // Nettoyer
        $this->cleanupTestData($vehicle);
    }

    private function cleanupTestData(Vehicle $vehicle): void
    {
        // Supprimer toutes les données de test
        $this->entityManager->createQuery('DELETE FROM App\Entity\Vehicle\VehicleBlockingPeriod bp WHERE bp.vehicle = :vehicle')
            ->setParameter('vehicle', $vehicle)
            ->execute();

        $this->entityManager->createQuery('DELETE FROM App\Entity\Vehicle\VehicleOccupation vo WHERE vo.vehicle = :vehicle')
            ->setParameter('vehicle', $vehicle)
            ->execute();

        $this->entityManager->createQuery('DELETE FROM App\Entity\Booking\BookingStatus bs WHERE bs.bookingReference LIKE :pattern')
            ->setParameter('pattern', 'TEST-BOOKING-%')
            ->execute();

        $this->entityManager->remove($vehicle);
        $this->entityManager->flush();
    }
}
