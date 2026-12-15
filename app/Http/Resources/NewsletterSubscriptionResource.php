<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin NewsletterSubscription
 */
class NewsletterSubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'is_active' => $this->is_active,
            'subscribed_at' => $this->subscribed_at->toISOString(),
            'unsubscribed_at' => $this->unsubscribed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
