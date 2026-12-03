<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Recaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $response = Http::asForm()->timeout(10)->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret'   => config('services.recaptcha.secret'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]
            );

            if (! $response->json('success')) {
                $fail('Verifikasi "Saya bukan robot" gagal. Silakan coba lagi.');
            }
        } catch (\Throwable $e) {
            $fail('Verifikasi tidak dapat diproses. Coba lagi nanti.');
        }
    }
}