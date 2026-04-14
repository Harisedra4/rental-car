<?php

namespace App\Form\Vehicle;

use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleOccupation;
use App\Repository\Booking\BookingStatusRepository;
use App\Repository\Vehicle\VehicleRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VehicleOccupationFormType extends AbstractType
{
    private $bookingStatusRepository;

    public function __construct(BookingStatusRepository $bookingStatusRepository)
    {
        $this->bookingStatusRepository = $bookingStatusRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('vehicle', EntityType::class, [
                'required' => true,
                'class' => Vehicle::class,
                'placeholder' => 'SELECT VEHICLE',
                'empty_data' => null,
                'query_builder' => function (VehicleRepository $repository) use ($options) {
                    $currentVehicle = null;
                    if ($options['data']->getId() && $options['data']->getVehicle()) {
                        $currentVehicle = $options['data']->getVehicle();
                    }
                    return $repository->getFreeVehiclesQueryBuilder($options['data']->getStartDate(), $options['data']->getEndDate(), $currentVehicle);
                },
                'choice_label' => function (Vehicle $vehicle) use ($options) {
                    if ($options['data']->getId() && $options['data']->getVehicle() && $options['data']->getVehicle()->getId() === $vehicle->getId()) {
                        return sprintf('%s (Current choice)', $vehicle);
                    }

                    $startDate = $options['data']->getStartDate();

                    $closestFutureOccupation = null;
                    $closestPastOccupation = null;

                    // Trouver la plus proche occupation future, la plus proche occupation passée et la dernière occupation
                    foreach ($vehicle->getVehicleOccupations() as $occupation) {
                        // Vérifier si la réservation est annulée ou rejetée
                        $bookingStatus = $this->bookingStatusRepository->findOneBy(['bookingReference' => $occupation->getBookingReference()]);
                        if ($bookingStatus && in_array($bookingStatus->getStatus(), ['canceled', 'declined'])) {
                            continue; // Ignorer les occupations avec réservations annulées/rejetées
                        }

                        // Si l'occupation commence après le début de la réservation
                        if ($occupation->getStartDate() > $startDate) {
                            if ($closestFutureOccupation === null || $occupation->getStartDate() < $closestFutureOccupation->getStartDate()) {
                                $closestFutureOccupation = $occupation;
                            }
                        }

                        // Si l'occupation se termine avant le début de la réservation
                        if ($occupation->getEndDate() < $startDate) {
                            if ($closestPastOccupation === null || $occupation->getEndDate() > $closestPastOccupation->getEndDate()) {
                                $closestPastOccupation = $occupation;
                            }
                        }
                    }

                    // Déterminer la date de début de disponibilité
                    $freeFromDate = $closestPastOccupation
                        ? $closestPastOccupation->getEndDate()->format('d/m/Y H:i')
                        : ($vehicle->getCreatedAt() ? $vehicle->getCreatedAt()->format('d/m/Y H:i') : 'N/A');

                    $status = 'Free from ' . $freeFromDate;

                    if ($closestFutureOccupation) {
                        $status = 'Partially free from ' . $freeFromDate .
                            ' to ' .
                            $closestFutureOccupation->getStartDate()->format('d/m/Y H:i');
                    }

                    return sprintf('%s (%s)', $vehicle, $status);
                },
                'label_attr' => [
                    'class' => 'col-sm-3 control-label'
                ],
                'attr' => [
                    'placeholder' => 'Vehicle',
                    'class' => 'form-control select2'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => VehicleOccupation::class,
            'csrf_protection' => false,
        ]);
    }
}
