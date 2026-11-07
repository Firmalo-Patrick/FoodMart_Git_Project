<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\APIResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Base class for the version 1 API controllers.
 * Shared helpers live here.
 */
class APIController extends Controller
{
    // Gives every controller that extends this class
    // the ok(), success() and error() helpers.
    use APIResponses, AuthorizesRequests;

    /**
     * Returns true when the client asked for a relationship
     * with ?include=...
     *
     * Example: /foods?include=author
     * -> include('author') is true.
     */
    public function include(string $relationship): bool
    {
        // Read the "include" query parameter.
        $param = request()->get('include');

        if (!isset($param)) {
            return false;
        }

        // ?include=author,foods
        // -> ['author', 'foods']
        $includeValues = explode(',', strtolower($param));

        return in_array(strtolower($relationship), $includeValues);
    }

    /**
     * Asks the policy whether the logged-in user may
     * do $ability on $target.
     *
     * Returns true or false instead of throwing an exception.
     *
     * Example: isAble('update', $food)
     * calls FoodPolicy::update()
     */
    public function isAble(string $ability, $target): bool
    {
        try {
            // authorize() throws AuthorizationException
            // when the policy denies the action.
            $this->authorize($ability, $target);

            return true;
        } catch (AuthorizationException $e) {
            return false;
        }
    }
}
