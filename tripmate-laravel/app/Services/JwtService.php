<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;
use RuntimeException;

class JwtService
{
    /**
     * Membuat JWT dengan algoritma HS256.
     */
    public function createToken(User $user): string
    {
        $now = time();
        $payload = [
            'iss' => config('app.url'),
            'sub' => (string) $user->getKey(),
            'iat' => $now,
            'exp' => $now + (int) config('jwt.ttl', 3600),
            'jti' => (string) Str::uuid(),
        ];

        $header = ['typ' => 'JWT', 'alg' => 'HS256'];
        $unsignedToken = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR))
            .'.'.$this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));

        $signature = hash_hmac('sha256', $unsignedToken, $this->secret(), true);

        return $unsignedToken.'.'.$this->base64UrlEncode($signature);
    }

    /**
     * Memverifikasi signature dan masa berlaku token, lalu mengembalikan user.
     */
    public function userFromToken(string $token): User
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            throw new RuntimeException('Format token tidak valid.');
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        $header = json_decode($this->base64UrlDecode($encodedHeader), true);
        $payload = json_decode($this->base64UrlDecode($encodedPayload), true);

        if (! is_array($header) || ($header['alg'] ?? null) !== 'HS256'
            || ! is_array($payload)) {
            throw new RuntimeException('Header atau payload token tidak valid.');
        }

        $unsignedToken = $encodedHeader.'.'.$encodedPayload;
        $expectedSignature = hash_hmac('sha256', $unsignedToken, $this->secret(), true);
        $providedSignature = $this->base64UrlDecode($encodedSignature);

        if (! hash_equals($expectedSignature, $providedSignature)) {
            throw new RuntimeException('Signature token tidak valid.');
        }

        if (! isset($payload['sub'], $payload['exp']) || (int) $payload['exp'] <= time()) {
            throw new RuntimeException('Token telah kedaluwarsa atau payload tidak lengkap.');
        }

        $user = User::find($payload['sub']);

        if (! $user) {
            throw new RuntimeException('Pengguna pada token tidak ditemukan.');
        }

        return $user;
    }

    private function secret(): string
    {
        $secret = (string) config('jwt.secret');

        if (strlen($secret) < 32) {
            throw new RuntimeException('JWT secret belum dikonfigurasi dengan benar.');
        }

        return $secret;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        if ($decoded === false) {
            throw new RuntimeException('Encoding token tidak valid.');
        }

        return $decoded;
    }
}
