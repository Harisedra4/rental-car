<?php

namespace App\Constant;

class WhatsappNotificationTemplate
{
    const WELCOME_NOTIFICATION = 'welcome_notification';
    const RETURN_REMINDER_NOTIFICATION = 'return_reminder_notification';
    const PAYMENT_LINK_NOTIFICATION = 'payment_link_notification';
    const JOB_ASSIGNMENT_NOTIFICATION = 'job_assignment_notification';
    const BOOKING_REJECTED_NOTIFICATION = 'booking_rejected_notification';
    const PICKUP_REMINDER_NOTIFICATION = 'pickup_reminder_notification';
    const RETURN_REMINDER_AUTOMATED_NOTIFICATION = 'return_reminder_automated_notification';
    const PICKUP_DATE_CHANGE_NOTIFICATION = 'pickup_date_change_notification';
    const RETURN_DATE_CHANGE_NOTIFICATION = 'return_date_change_notification';

    const ALL = [
        self::WELCOME_NOTIFICATION,
        self::RETURN_REMINDER_NOTIFICATION,
        self::PAYMENT_LINK_NOTIFICATION,
        self::JOB_ASSIGNMENT_NOTIFICATION,
        self::BOOKING_REJECTED_NOTIFICATION,
        self::PICKUP_REMINDER_NOTIFICATION,
        self::RETURN_REMINDER_AUTOMATED_NOTIFICATION,
        self::PICKUP_DATE_CHANGE_NOTIFICATION,
        self::RETURN_DATE_CHANGE_NOTIFICATION
    ];
}