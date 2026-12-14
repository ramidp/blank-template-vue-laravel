<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * Menu badge for lead sections: how many leads arrived since the logged-in
 * panel user last opened that section. Opening the list resets it to zero.
 */
class LeadBadge
{
    /**
     * Number of new leads for the badge, or null to hide it.
     *
     * @param  class-string<Model>  $model
     * @param  string  $column  users column with the last visit (messages_seen_at, subscribers_seen_at)
     */
    public static function count(string $model, string $column): ?string
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        $count = $model::query()
            ->when($user->{$column}, fn ($query, $seenAt) => $query->where('created_at', '>', $seenAt))
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    /**
     * Save "now" as the logged-in user's last visit to the section.
     */
    public static function markSeen(string $column): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        // Saved without touching updated_at
        $user->forceFill([$column => now()])->saveQuietly();
    }
}
