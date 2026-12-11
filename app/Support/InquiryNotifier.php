<?php

namespace App\Support;

use App\Mail\NewInquiryNotification;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Logs a new website enquiry and emails the notification address.
 */
class InquiryNotifier
{
    public static function received(Enquiry $enquiry): void
    {
        Activity::log('inquiry.received', "New {$enquiry->typeLabel()} from {$enquiry->name} ({$enquiry->club})", $enquiry);

        $to = config('wellsports.notifications.notify_email');
        if (config('wellsports.notifications.notify_on_inquiry') && filled($to)) {
            try {
                Mail::to($to)->send(new NewInquiryNotification($enquiry));
            } catch (Throwable $e) {
                Log::warning('Inquiry notification email failed: '.$e->getMessage());
            }
        }
    }
}
