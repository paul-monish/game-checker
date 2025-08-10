<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Stripe;

class UpdateSubscriptionStatus extends Command
{
    protected $signature = 'subscriptions:update-status';
    protected $description = 'Update the stripe_status of subscriptions that have not been paid.';

    public function handle()
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        // Get all users with active subscriptions
        $users = User::has('userActiveSubscription')->get();

        foreach ($users as $user) {
            //            foreach ($user->userActiveSubscription as $subscription) {
            if ($user->userActiveSubscription->exists()) {
                $subscription = $user->userActiveSubscription;
                // Fetch the subscription details from Stripe
                $stripeSubscription = Stripe\Subscription::retrieve($subscription->subscription_id);
                Log::info($user->username);
                if ($stripeSubscription) {

                    // Check if the subscription is active, payment is due, and the latest invoice is paid
                    if ($stripeSubscription->status === 'active' && $this->isPaymentDue($stripeSubscription) && $this->isInvoicePaid($stripeSubscription->latest_invoice)) {
                        // Update the stripe_status to active
                        $user->membership_status = 1;
                        $user->save();
                    } elseif ($stripeSubscription->status === 'canceled' || !$this->isPaymentDue($stripeSubscription)) {

                        // Update the stripe_status to canceled
                        $user->membership_status = 0;
                        $user->save();
                    } else {
                        // Handle other subscription statuses
                        // Update the stripe_status accordingly
                        // You can add custom logic here based on your requirements
                        $user->membership_status = 0;
                        $user->save();
                    }
                    // Update the subscription status in the database
                    $subscription->update(['status' => $stripeSubscription->status]);
                    // log::info($stripeSubscription->status);
                } else {
                    $subscription->update(['status' => 'Alert subscription not found.']);
                }
            }
        }

        $this->info('Subscription statuses updated successfully.');
    }

    private function isPaymentDue($subscription)
    {
        $currentDate = now();
        $currentPeriodStartDate = \Carbon\Carbon::createFromTimestamp($subscription->current_period_start);
        $currentPeriodEndDate = \Carbon\Carbon::createFromTimestamp($subscription->current_period_end);

        // Check if the current date is within the current billing period
        return $currentDate->between($currentPeriodStartDate, $currentPeriodEndDate);
    }

    private function isInvoicePaid($invoiceId)
    {
        $invoice = Stripe\Invoice::retrieve($invoiceId);
        return $invoice->paid;
    }
}
