<?php

namespace App\Tests\Service\Notification;

use App\Service\Notification\BookingReminderCalendarWindow;
use PHPUnit\Framework\TestCase;

class BookingReminderCalendarWindowTest extends TestCase
{
    public function testEventDayWindowForBatchRunMapsRunDatePlusThreeCalendarDays(): void
    {
        $window = new BookingReminderCalendarWindow('Indian/Mauritius', 8, 3);
        $runAt = new \DateTimeImmutable('2025-01-01 08:00:00', new \DateTimeZone('Indian/Mauritius'));
        $bounds = $window->getEventDayWindowForBatchRun($runAt);

        $this->assertSame('2025-01-04', $bounds['start']->setTimezone(new \DateTimeZone('Indian/Mauritius'))->format('Y-m-d'));
        $this->assertSame('2025-01-04', $bounds['end']->setTimezone(new \DateTimeZone('Indian/Mauritius'))->format('Y-m-d'));
        $this->assertSame('00:00:00', $bounds['start']->setTimezone(new \DateTimeZone('Indian/Mauritius'))->format('H:i:s'));
        $this->assertSame('23:59:59', $bounds['end']->setTimezone(new \DateTimeZone('Indian/Mauritius'))->format('H:i:s'));
    }

    public function testScheduledBatchRunForEventDayIsThreeDaysBeforeAtBatchHour(): void
    {
        $window = new BookingReminderCalendarWindow('Indian/Mauritius', 8, 3);
        $event = new \DateTimeImmutable('2025-01-04 15:30:00', new \DateTimeZone('Indian/Mauritius'));
        $batchRun = $window->getScheduledBatchRunForEventDay($event);

        $this->assertSame('2025-01-01', $batchRun->setTimezone(new \DateTimeZone('Indian/Mauritius'))->format('Y-m-d'));
        $this->assertSame('08:00:00', $batchRun->setTimezone(new \DateTimeZone('Indian/Mauritius'))->format('H:i:s'));
    }
}
