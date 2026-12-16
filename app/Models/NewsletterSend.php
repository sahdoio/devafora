<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Last time a post (one language version) was sent to the newsletter.
 *
 * @property string $post_slug
 * @property string $locale
 * @property Carbon $sent_at
 */
class NewsletterSend extends Model
{
    protected $fillable = [
        'post_slug',
        'locale',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];
}
