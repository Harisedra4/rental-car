<?php

namespace App\Service\Booking\Resolver;

use App\Model\Booking\BookingInfo;
use App\Service\Booking\Processor\BookingPickupProcessorInterface;

/**
 * Resolves the appropriate pickup processor based on booking type
 *
 * Uses the tagged service pattern to automatically inject all processors
 * tagged with 'app.booking_pickup_processor'
 */
class PickupProcessorResolver
{
    /**
     * @var BookingPickupProcessorInterface[]
     */
    private $processors;

    /**
     * @param iterable|BookingPickupProcessorInterface[] $processors
     */
    public function __construct(iterable $processors)
    {
        $this->processors = $processors;
    }

    /**
     * Resolve and return the appropriate processor for the given booking
     *
     * @param BookingInfo $booking
     * @return BookingPickupProcessorInterface
     * @throws \RuntimeException if no processor supports the booking type
     */
    public function resolve(BookingInfo $booking): BookingPickupProcessorInterface
    {
        foreach ($this->processors as $processor) {
            if ($processor->supports($booking)) {
                return $processor;
            }
        }

        $bookingType = is_object($booking) ? get_class($booking) : gettype($booking);
        throw new \RuntimeException(sprintf(
            'No pickup processor found for booking type: %s',
            $bookingType
        ));
    }

    public function process(BookingInfo $booking, array $data): void
    {
        $processor = $this->resolve($booking);
        $processor->process($booking, $data);
    }
}