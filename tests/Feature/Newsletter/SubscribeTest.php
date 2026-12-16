<?php

declare(strict_types=1);

use App\Actions\Newsletter\SubscribeToNewsletterAction;
use App\Mail\NewsletterWelcomeMail;
use App\Models\NewsletterSubscription;
use Illuminate\Mail\Transport\ResendTransport;
use Illuminate\Support\Facades\Mail;

test('the resend mailer is available', function (): void {
    config(['services.resend.key' => 're_test']);

    expect(Mail::mailer('resend')->getSymfonyTransport())->toBeInstanceOf(ResendTransport::class);
});

test('a new subscriber gets the welcome email once', function (): void {
    Mail::fake();
    $action = app(SubscribeToNewsletterAction::class);

    $action->execute('reader@example.com', 'Reader');
    $action->execute('reader@example.com', 'Reader');

    Mail::assertSent(NewsletterWelcomeMail::class, 1);
});

test('the subscription is kept when the welcome email fails', function (): void {
    Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('quota exceeded'));

    $subscription = app(SubscribeToNewsletterAction::class)->execute('reader@example.com');

    expect($subscription->isSubscribed())->toBeTrue()
        ->and(NewsletterSubscription::where('email', 'reader@example.com')->exists())->toBeTrue();
});
