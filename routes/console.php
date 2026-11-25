<?php

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\OrangeMoney\OrangeMoneyPayments;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('payments:check-pending', function (OrangeMoneyPayments $payments) {
    // Payments whose outcome Orange hasn't confirmed yet (timeout, unknown status…).
    $pending = Payment::where('status', PaymentStatus::PENDING)
        ->where('created_at', '<=', now()->subMinute())
        ->where('created_at', '>=', now()->subDay())
        ->get();

    foreach ($pending as $payment) {
        $payment = $payments->refresh($payment);
        $this->line("{$payment->transaction_id}: {$payment->status->value}");
    }

    $this->info($pending->count() . ' paiement(s) vérifié(s).');
})->purpose('Check pending Orange Money payments with the enquiry endpoint');

Schedule::command('payments:check-pending')->everyFiveMinutes()->withoutOverlapping();
