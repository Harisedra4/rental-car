<?php

namespace App\Tests\Validator;

use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleBlockingPeriod;
use App\Repository\Vehicle\VehicleBlockingPeriodRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Validator\Constraints\VehicleAvailabilityValidator;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Violation\ConstraintViolationBuilderInterface;

class VehicleAvailabilityValidatorTest extends TestCase
{
    private $validator;
    private $vehicleOccupationRepository;
    private $vehicleBlockingPeriodRepository;
    private $context;
    private $violationBuilder;

    protected function setUp(): void
    {
        $this->vehicleOccupationRepository = $this->createMock(VehicleOccupationRepository::class);
        $this->vehicleBlockingPeriodRepository = $this->createMock(VehicleBlockingPeriodRepository::class);
        $this->context = $this->createMock(ExecutionContextInterface::class);
        $this->violationBuilder = $this->createMock(ConstraintViolationBuilderInterface::class);
        
        $this->validator = new VehicleAvailabilityValidator(
            $this->vehicleOccupationRepository,
            $this->vehicleBlockingPeriodRepository
        );
        $this->validator->initialize($this->context);
    }

    public function testValidateWithNullValue(): void
    {
        $this->context->expects($this->never())->method('buildViolation');
        
        $this->validator->validate(null, $this->createConstraint());
    }

    public function testValidateWithIncompleteData(): void
    {
        $blockingPeriod = new VehicleBlockingPeriod();
        // Pas de véhicule, dates ou véhicule manquant
        
        $this->context->expects($this->never())->method('buildViolation');
        
        $this->validator->validate($blockingPeriod, $this->createConstraint());
    }

    public function testValidateWithNoConflicts(): void
    {
        $vehicle = $this->createMock(Vehicle::class);
        $vehicle->method('getId')->willReturn(1);
        
        $blockingPeriod = new VehicleBlockingPeriod();
        $blockingPeriod->setVehicle($vehicle);
        $blockingPeriod->setStartDate(new \DateTime('2025-12-01T10:00:00'));
        $blockingPeriod->setEndDate(new \DateTime('2025-12-10T18:00:00'));
        
        // Mock des repositories pour simuler aucune occupation conflictuelle
        $this->vehicleOccupationRepository
            ->expects($this->once())
            ->method('countOverlappingOccupations')
            ->willReturn(0);
            
        $this->vehicleBlockingPeriodRepository
            ->expects($this->once())
            ->method('countOverlappingBlockingPeriods')
            ->willReturn(0);
        
        $this->context->expects($this->never())->method('buildViolation');
        
        $this->validator->validate($blockingPeriod, $this->createConstraint());
    }

    public function testValidateWithActiveOccupationConflict(): void
    {
        $vehicle = $this->createMock(Vehicle::class);
        $vehicle->method('getId')->willReturn(1);
        
        $blockingPeriod = new VehicleBlockingPeriod();
        $blockingPeriod->setVehicle($vehicle);
        $blockingPeriod->setStartDate(new \DateTime('2025-12-01T10:00:00'));
        $blockingPeriod->setEndDate(new \DateTime('2025-12-10T18:00:00'));
        
        // Mock des repositories pour simuler une occupation conflictuelle
        $this->vehicleOccupationRepository
            ->expects($this->once())
            ->method('countOverlappingOccupations')
            ->willReturn(1);
        
        $this->context->expects($this->once())
            ->method('buildViolation')
            ->with('The vehicle is not available for the selected period. There are conflicting occupations or blocking periods.')
            ->willReturn($this->violationBuilder);
            
        $this->violationBuilder->expects($this->once())
            ->method('atPath')
            ->with('startDate')
            ->willReturnSelf();
            
        $this->violationBuilder->expects($this->once())
            ->method('addViolation');
        
        $this->validator->validate($blockingPeriod, $this->createConstraint());
    }

    public function testValidateWithExistingBlockingPeriodConflict(): void
    {
        $vehicle = $this->createMock(Vehicle::class);
        $vehicle->method('getId')->willReturn(1);
        
        $blockingPeriod = new VehicleBlockingPeriod();
        $blockingPeriod->setVehicle($vehicle);
        $blockingPeriod->setStartDate(new \DateTime('2025-12-01T10:00:00'));
        $blockingPeriod->setEndDate(new \DateTime('2025-12-10T18:00:00'));
        // Simuler une modification en utilisant la réflexion pour définir l'ID
        $reflection = new \ReflectionClass($blockingPeriod);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($blockingPeriod, 1);
        
        // Mock des repositories pour simuler aucune occupation mais un conflit de blocage
        $this->vehicleOccupationRepository
            ->expects($this->once())
            ->method('countOverlappingOccupations')
            ->willReturn(0);
            
        $this->vehicleBlockingPeriodRepository
            ->expects($this->once())
            ->method('countOverlappingBlockingPeriods')
            ->with($vehicle, $blockingPeriod->getStartDate(), $blockingPeriod->getEndDate(), 1)
            ->willReturn(1);
        
        $this->context->expects($this->once())
            ->method('buildViolation')
            ->with('The vehicle is not available for the selected period. There are conflicting occupations or blocking periods.')
            ->willReturn($this->violationBuilder);
            
        $this->violationBuilder->expects($this->once())
            ->method('atPath')
            ->with('startDate')
            ->willReturnSelf();
            
        $this->violationBuilder->expects($this->once())
            ->method('addViolation');
        
        $this->validator->validate($blockingPeriod, $this->createConstraint());
    }

    public function testValidateWithCanceledOccupation(): void
    {
        $vehicle = $this->createMock(Vehicle::class);
        $vehicle->method('getId')->willReturn(1);
        
        $blockingPeriod = new VehicleBlockingPeriod();
        $blockingPeriod->setVehicle($vehicle);
        $blockingPeriod->setStartDate(new \DateTime('2025-12-01T10:00:00'));
        $blockingPeriod->setEndDate(new \DateTime('2025-12-10T18:00:00'));
        
        // Mock des repositories pour simuler une occupation annulée (pas de conflit)
        $this->vehicleOccupationRepository
            ->expects($this->once())
            ->method('countOverlappingOccupations')
            ->willReturn(0);
            
        $this->vehicleBlockingPeriodRepository
            ->expects($this->once())
            ->method('countOverlappingBlockingPeriods')
            ->willReturn(0);
        
        $this->context->expects($this->never())->method('buildViolation');
        
        $this->validator->validate($blockingPeriod, $this->createConstraint());
    }

    private function createConstraint()
    {
        return new \App\Validator\Constraints\VehicleAvailability();
    }
}
