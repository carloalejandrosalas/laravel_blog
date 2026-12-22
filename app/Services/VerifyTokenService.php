<?php

namespace App\Services;

use App\Models\VerifyEmailToken;
use Illuminate\Support\Facades\DB;

class VerifyTokenService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    /**
     * Generate a new verification token.
     * No storage is performed for the generated token.
     */
    public static function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Verifies if the token is valid for the given email and has not expired.
     */
    public static function verifyToken(string $token, string $email): bool
    {
        $tokenRecord = VerifyEmailToken::where('token', $token)
            ->where('email', $email)
            ->first();

        if (! $tokenRecord) {
            return false;
        }

        if ($tokenRecord->expires_at < now()) {
            return false;
        }

        return true;
    }

    /**
     * Enroll a new verification token for the given email.
     * Any existing tokens for the email will be deleted.
     * The new token will expire in 24 hours.
     */
    public static function enrollNewToken(string $email, string $token): bool
    {
        DB::transaction(function () use ($email, $token) {
            // Check first if the email already has a token and delete it
            VerifyEmailToken::where('email', $email)->delete();

            // Once deleted previous tokens, create a new one.
            VerifyEmailToken::create([
                'email' => $email,
                'token' => $token,
                'expires_at' => now()->addHours(24),
            ]);
        });

        return true;
    }
}
