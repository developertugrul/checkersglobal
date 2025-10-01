<?php

namespace App\Enums\Reservations;

/**
 * Defines the possible statuses for a driver regarding a reservation or task.
 *
 * This enum provides a type-safe way to represent the state of a driver's
 * involvement, from initial checks to final assignment or rejection.
 */
enum DriverStatusEnum: string
{
    /**
     * manual check required for booking dtls
     */
    case CHECK = 'check';

    /**
     * checking for available providers for route
     */
    case CHOICE = 'choice';

    /**
     * waiting on provider to accept the offer
     */
    case SELECTING = 'selecting';

    /**
     * provider assigned
     */
    case ASSIGNED = 'assigned';

    /**
     * order rejected by provider
     */
    case REJECTED = 'rejected';

    /**
     * Gets the translated, human-readable label for the driver status.
     *
     * This method uses Laravel's localization features to return a string
     * suitable for display in the user interface.
     *
     * @return string The translated status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::CHECK => __('driver.status.check'),
            self::CHOICE => __('driver.status.choice'),
            self::SELECTING => __('driver.status.selecting'),
            self::ASSIGNED => __('driver.status.assigned'),
            self::REJECTED => __('driver.status.rejected'),
        };
    }

    /**
     * Gets the corresponding CSS color classes for the driver status.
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
            self::CHECK => 'bg-blue-200 dark:bg-blue-700 text-blue-800 dark:text-blue-300',
            self::CHOICE => 'bg-yellow-200 dark:bg-yellow-700 text-yellow-800 dark:text-yellow-300',
            self::SELECTING => 'bg-orange-200 dark:bg-orange-700 text-orange-800 dark:text-orange-300',
            self::ASSIGNED => 'bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-300',
            self::REJECTED => 'bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-300',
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

