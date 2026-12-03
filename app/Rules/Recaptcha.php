<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class Recaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('services.recaptcha.secret');

        if (! is_string($secret) || $secret === '') {
            $fail('Konfigurasi captcha belum lengkap. Hubungi administrator.');

            return;
        }

        try {
            $response = Http::asForm()
                ->connectTimeout(3)
                ->timeout(8)
                ->post(
                    'https://www.google.com/recaptcha/api/siteverify',
                    [
                        'secret' => $secret,
                        'response' => $value,
                    ]
                );
        } catch (ConnectionException) {
            $fail('Verifikasi tidak dapat diproses. Coba lagi nanti.');

            return;
        }

        if (! $response->successful() || $response->json('success') !== true) {
            $fail('Verifikasi "Saya bukan robot" gagal. Silakan coba lagi.');
        }
    }
}
