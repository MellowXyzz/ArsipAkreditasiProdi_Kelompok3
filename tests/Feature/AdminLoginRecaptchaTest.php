<?php

namespace Tests\Feature;

use App\Rules\Recaptcha;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminLoginRecaptchaTest extends TestCase
{
    public function test_admin_login_renders_the_recaptcha_widget(): void
    {
        config(['services.recaptcha.site_key' => 'test-site-key']);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('data-sitekey="test-site-key"', false)
            ->assertSee('https://www.google.com/recaptcha/api.js', false);
    }

    public function test_admin_login_rejects_a_missing_recaptcha_response(): void
    {
        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'password',
        ])
            ->assertSessionHasErrors([
                'g-recaptcha-response' => 'Centang "Saya bukan robot" terlebih dahulu.',
            ]);
    }

    public function test_admin_login_rejects_a_recaptcha_response_google_declines(): void
    {
        config(['services.recaptcha.secret' => 'test-secret']);
        Http::preventStrayRequests();
        Http::fake([
            'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false]),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'password',
            'g-recaptcha-response' => 'invalid-token',
        ])
            ->assertSessionHasErrors('g-recaptcha-response');

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://www.google.com/recaptcha/api/siteverify'
            && $request['secret'] === 'test-secret'
            && $request['response'] === 'invalid-token'
        );
    }

    public function test_recaptcha_accepts_a_token_google_verifies(): void
    {
        config(['services.recaptcha.secret' => 'test-secret']);
        Http::preventStrayRequests();
        Http::fake([
            'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        $errors = [];

        (new Recaptcha)->validate('g-recaptcha-response', 'valid-token', function (string $message) use (&$errors): void {
            $errors[] = $message;
        });

        $this->assertSame([], $errors);
    }

    public function test_recaptcha_rejects_a_token_when_secret_is_not_configured(): void
    {
        config(['services.recaptcha.secret' => null]);
        Http::preventStrayRequests();
        $errors = [];

        (new Recaptcha)->validate('g-recaptcha-response', 'valid-token', function (string $message) use (&$errors): void {
            $errors[] = $message;
        });

        $this->assertSame(['Konfigurasi captcha belum lengkap. Hubungi administrator.'], $errors);
    }
}
