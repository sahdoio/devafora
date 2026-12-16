<?php

declare(strict_types=1);

use App\Mail\PostNewsletterMail;
use App\Models\NewsletterSend;
use App\Models\NewsletterSubscription;
use App\Models\User;
use App\Support\Posts\PostRepository;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

beforeEach(function (): void {
    $this->posts = app(PostRepository::class);
    $this->post = $this->posts->published('pt')->firstOrFail();
    NewsletterSubscription::create(['email' => 'reader@example.com', 'is_active' => true, 'subscribed_at' => now()]);
    $this->actingAs(User::factory()->create());
    $this->url = route('admin.posts.send-newsletter', ['slug' => $this->post->slug, 'lang' => 'pt']);
});

test('sending records the date without writing to the content folder', function (): void {
    Mail::fake();
    File::partialMock()->shouldNotReceive('put');

    $this->post($this->url)->assertSessionHas('success');

    Mail::assertSent(PostNewsletterMail::class, 1);
    expect($this->posts->newsletterSentAt($this->post))->not->toBeNull();

    $this->get(route('admin.posts.index'))->assertInertia(fn ($page) => $page->where(
        'posts',
        fn ($posts): bool => collect($posts)->firstWhere('slug', $this->post->slug)['translations'][0]['newsletter_sent_at'] !== null,
    ));
});

test('sending again keeps a single record', function (): void {
    Mail::fake();

    $this->post($this->url)->assertSessionHas('success');
    $this->post($this->url)->assertSessionHas('success');

    expect(NewsletterSend::count())->toBe(1);
});

test('the post is not marked as sent when every email fails', function (): void {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('quota exceeded'));

    $this->post($this->url)->assertSessionHas('error');

    expect($this->posts->newsletterSentAt($this->post))->toBeNull();
});
