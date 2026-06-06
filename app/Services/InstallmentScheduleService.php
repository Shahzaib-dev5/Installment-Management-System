<?php

namespace App\Services;

use App\Models\InstallmentPlan;
use App\Models\Sale;
use Carbon\Carbon;

class InstallmentScheduleService
{
    public function createForSale(Sale $sale): InstallmentPlan
    {
        $plan = InstallmentPlan::create([
            'sale_id' => $sale->id,
            'type' => $sale->installment_type,
            'total_amount' => $sale->product_price,
            'down_payment' => $sale->down_payment,
            'financed_amount' => $sale->remaining_balance,
            'installment_amount' => $sale->installment_amount,
            'number_of_installments' => $sale->number_of_installments,
            'start_date' => $sale->first_due_date,
            'end_date' => $this->nextDueDate($sale->first_due_date, $sale->installment_type, $sale->number_of_installments - 1),
            'fine_settings' => [
                'enabled' => $sale->fine_enabled,
                'type' => $sale->fine_type,
                'value' => $sale->fine_value,
                'grace_period_days' => $sale->grace_period_days,
            ],
        ]);

        for ($i = 1; $i <= $sale->number_of_installments; $i++) {
            $amount = $i === $sale->number_of_installments
                ? max(0, $sale->remaining_balance - ($sale->installment_amount * ($sale->number_of_installments - 1)))
                : $sale->installment_amount;

            $plan->installments()->create([
                'sale_id' => $sale->id,
                'sequence_number' => $i,
                'due_date' => $this->nextDueDate($sale->first_due_date, $sale->installment_type, $i - 1),
                'amount' => $amount,
                'fine' => 0,
                'status' => 'unpaid',
            ]);
        }

        return $plan;
    }

    private function nextDueDate(string|\DateTimeInterface $firstDueDate, string $type, int $offset): Carbon
    {
        $date = Carbon::parse($firstDueDate);

        return match ($type) {
            'daily' => $date->addDays($offset),
            'weekly' => $date->addWeeks($offset),
            default => $date->addMonthsNoOverflow($offset),
        };
    }
}
