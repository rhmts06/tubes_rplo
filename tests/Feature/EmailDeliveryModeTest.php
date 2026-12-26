<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmailDeliveryModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_verification_link_is_only_shown_when_mailer_logs_messages(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);

        app()->detectEnvironment(fn () => 'local');
        config(['mail.default' => 'smtp']);

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertViewHas('localLink', null)
            ->assertDontSee('Mode lokal: email ditulis ke');

        config(['mail.default' => 'log']);

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertViewHas('localLink', fn (?string $link): bool => $link !== null)
            ->assertSee('Mode lokal: email ditulis ke');
    }

    public function test_password_reset_mailer_mode_controls_local_reset_link(): void
    {
        Notification::fake();
        app()->detectEnvironment(fn () => 'local');
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);
        config(['mail.default' => 'smtp']);

        $this->withoutMiddleware();
        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('success')
            ->assertSessionMissing('local_link');

        Notification::assertSentTo($user, ResetPassword::class);
    }
}
