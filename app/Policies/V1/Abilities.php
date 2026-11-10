<?php

namespace App\Permissions\V1;

use App\Models\User;

/**
 * Every ability name in one place, plus the rule
 * that decides who receives which.
 *
 * Format: resource:action.
 * "own" means only for things I own.
 */
final class Abilities
{
    // Food abilities
    public const CreateFood = 'food:create';
    public const CreateOwnFood = 'food:own:create';

    public const UpdateFood = 'food:update';
    public const UpdateOwnFood = 'food:own:update';

    public const ReplaceFood = 'food:replace';

    public const DeleteFood = 'food:delete';
    public const DeleteOwnFood = 'food:own:delete';

    // User management abilities (managers only)
    public const CreateUser = 'user:create';
    public const UpdateUser = 'user:update';
    public const ReplaceUser = 'user:replace';
    public const DeleteUser = 'user:delete';

    /**
     * Returns the list of abilities a user receives.
     */
    public static function getAbilities(User $user): array
    {
        // Managers may act on anything
        if ($user->is_manager) {
            return [
                self::CreateFood,
                self::UpdateFood,
                self::ReplaceFood,
                self::DeleteFood,

                self::CreateUser,
                self::UpdateUser,
                self::ReplaceUser,
                self::DeleteUser,
            ];
        }

        // Regular users may only act on their own foods
        return [
            self::CreateOwnFood,
            self::UpdateOwnFood,
            self::DeleteOwnFood,
        ];
    }
}
