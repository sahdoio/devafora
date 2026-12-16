<?php

declare(strict_types=1);

namespace App\Actions\Newsletter;

use App\Models\NewsletterSubscription;
use Illuminate\Support\Facades\DB;

class SubscribeToNewsletterAction
{
    public function __construct(
        private readonly SendWelcomeEmailAction $sendWelcomeEmailAction
    ) {}

    public function execute(string $email, ?string $name = null): NewsletterSubscription
    {
        $isNewSubscription = false;

        $subscription = DB::transaction(function () use ($email, $name, &$isNewSubscription): NewsletterSubscription {
            $subscription = NewsletterSubscription::firstOrNew(['email' => $email]);

            if ($subscription->exists && $subscription->isSubscribed()) {
                return $subscription;
            }

            $isNewSubscription = ! $subscription->exists;

            $subscription->name = $name ?? $subscription->name;
            $subscription->subscribe();

            return $subscription;
        });

        // Sent after the commit: a mail failure (quota, provider down) is
        // reported but must not undo the subscription.
        if ($isNewSubscription) {
            rescue(fn () => $this->sendWelcomeEmailAction->execute($subscription));
        }

        return $subscription;
    }
}
