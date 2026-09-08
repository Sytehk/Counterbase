<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

/**
 * The one password policy.
 *
 * The policy is at least 10 characters with letters, numbers and symbols.
 * The places a password can be set (the password-reset form, the admin user-create/edit form, and the self-service profile change)
 * once settled for 8 characters with no character-mix requirement, which left
 * the reset flow an attacker would target weaker than the rest.
 *
 * Defined here so the call sites cannot drift apart again.
 */
class PasswordRules
{
    /** Minimum length, per the auth-users spec. */
    public const MIN_LENGTH = 10;

    /**
     * The rule for anywhere a password is chosen or changed.
     *
     * Deliberately does NOT enable `uncompromised()` (the Have-I-Been-Pwned
     * lookup): this product is self-hosted and must work on installs with no
     * outbound internet, and the project keeps outbound calls to a few
     * deliberate ones. A blocked lookup would either fail the request or
     * silently pass, and neither is a good default here.
     */
    public static function strong(): Password
    {
        return Password::min(self::MIN_LENGTH)
            ->letters()
            ->numbers()
            ->symbols();
    }
}
