<?php

namespace App\Services;

use App\Models\CompanySetting;
use App\Models\Installment;
use App\Models\Reminder;

class ReminderService
{
    public function queueDueReminders(Installment $installment): void
    {
        $installment->loadMissing('sale.customer');
        $company = CompanySetting::first();

        foreach (['whatsapp', 'sms', 'email'] as $channel) {
            Reminder::create([
                'sale_id' => $installment->sale_id,
                'installment_id' => $installment->id,
                'channel' => $channel,
                'type' => $installment->due_date->isPast() ? 'overdue' : 'due',
                'message' => $this->message($installment, $company?->company_name ?? config('app.name')),
                'scheduled_at' => now(),
            ]);
        }
    }

    public function message(Installment $installment, string $companyName): string
    {
        $customer = $installment->sale->customer;

        return "Dear {$customer->name}, your installment of Rs {$installment->amount} is due on {$installment->due_date->format('d M Y')}. Company: {$companyName}";
    }
}
