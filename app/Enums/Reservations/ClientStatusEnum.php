<?php

namespace App\Enums\Reservations;

/**
 * Defines the possible statuses for a client.
 *
 * This enum provides a type-safe way to represent the state of a client,
 * for example, whether their account is confirmed or pending review.
 */
enum ClientStatusEnum: string
{
    /**
     * The client's account or status has been confirmed and is active.
     */
    case CONFIRMED = 'confirmed';

    /**
     * The client's account or status is pending review or action.
     */
    case WAITING = 'waiting';

    /**
     * Gets the translated, human-readable label for the client status.
     *
     * This method uses Laravel's localization features to return a string
     * suitable for display in the user interface.
     *
     * @return string The translated status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::CONFIRMED => __('client.status.confirmed'),
            self::WAITING => __('client.status.waiting'),
        };
    }

    /**
     * Gets the corresponding CSS color classes for the client status.
     *
     * Provides Tailwind CSS classes to visually represent the status,
     * ensuring a consistent color-coding scheme across the application.
     * Includes classes for both light and dark modes.
     *
     * @return string A string of CSS classes.
     */
    public function color(): string
    {
        return match ($this) {
            self::CONFIRMED => 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300',
            self::WAITING => 'bg-yellow-200 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-300',
        };
    }

    /**
     * Gets all enum case values as an array of strings.
     *
     * This static method is useful for validation rules (e.g., `Rule::in()`)
     * or when you need a simple array of all possible status values.
     *
     * @return array<int, string> An array of all status values.
     */
    public static function casesArray(): array
    {
        return array_map(static fn($case) => $case->value, self::cases());
    }
}

