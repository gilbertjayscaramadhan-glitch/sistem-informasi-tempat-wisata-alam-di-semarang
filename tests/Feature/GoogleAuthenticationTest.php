<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Laravel\Socialite\Two\InvalidStateException;
use Tests\TestCase;

class GoogleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_google_user_can_create_a_visitor_account_and_sign_in(): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-visitor-123',
            'name' => 'Pengunjung Google',
            'email' => 'pengunjung@example.com',
            'email_verified' => true,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'visitor']))
            ->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'google_id' => 'google-visitor-123',
            'email' => 'pengunjung@example.com',
            'role' => 'visitor',
        ]);
    }

    public function test_google_admin_can_sign_in_only_to_the_admin_callback(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-admin-123',
            'email' => $admin->email,
            'email_verified' => true,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'admin']))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'google_id' => 'google-admin-123',
        ]);
    }

    public function test_google_admin_callback_does_not_create_an_unregistered_admin(): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-new-admin-123',
            'email' => 'new-admin@example.com',
            'email_verified' => true,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'admin']))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'new-admin@example.com']);
    }

    public function test_unverified_google_email_is_rejected_without_creating_an_account(): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-unverified-123',
            'email' => 'unverified@example.com',
            'email_verified' => false,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'visitor']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'unverified@example.com']);
    }

    public function test_visitor_callback_cannot_authenticate_an_admin_account(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-admin-123',
            'email' => $admin->email,
            'email_verified' => true,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'visitor']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'id' => $admin->id,
            'google_id' => 'google-admin-123',
        ]);
    }

    public function test_google_account_cannot_be_linked_to_an_email_already_linked_elsewhere(): void
    {
        $visitor = User::factory()->create([
            'email' => 'pengunjung@example.com',
            'google_id' => 'google-original-123',
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-other-123',
            'email' => $visitor->email,
            'email_verified' => true,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'visitor']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'id' => $visitor->id,
            'google_id' => 'google-original-123',
        ]);
    }

    public function test_verified_google_user_can_link_an_existing_visitor_account(): void
    {
        $visitor = User::factory()->unverified()->create([
            'email' => 'Pengunjung.Semarang@Gmail.com',
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-existing-visitor-123',
            'email' => 'pengunjung.semarang@gmail.com',
            'email_verified' => true,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'visitor']))
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($visitor);
        $this->assertDatabaseHas('users', [
            'id' => $visitor->id,
            'google_id' => 'google-existing-visitor-123',
        ]);
        $this->assertNotNull($visitor->fresh()->email_verified_at);
    }

    public function test_google_identity_linked_to_a_visitor_cannot_use_admin_callback(): void
    {
        $visitor = User::factory()->create([
            'email' => 'pengunjung@example.com',
            'google_id' => 'google-visitor-123',
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-visitor-123',
            'email' => $visitor->email,
            'email_verified' => true,
        ]));

        $this->get(route('auth.google.callback', ['mode' => 'admin']))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'id' => $visitor->id,
            'google_id' => 'google-visitor-123',
            'role' => 'visitor',
        ]);
    }

    public function test_google_login_buttons_are_available_for_visitors_and_admins(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('auth.google.redirect', ['mode' => 'visitor']));

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('auth.google.redirect', ['mode' => 'visitor']));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Panel Pengelola')
            ->assertDontSee('Jelajahi')
            ->assertSee(route('auth.google.redirect', ['mode' => 'admin']));
    }

    public function test_admin_registration_page_explains_access_is_provisioned_by_an_existing_administrator(): void
    {
        $this->get(route('admin.register'))
            ->assertOk()
            ->assertSee('Akun admin tidak dapat didaftarkan secara mandiri')
            ->assertSee('administrator utama')
            ->assertSee(route('admin.login'))
            ->assertDontSee('<form', false);
    }

    public function test_visitor_can_be_redirected_to_google_for_authentication(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
        ]);
        Socialite::fake('google');

        $this->get(route('auth.google.redirect', ['mode' => 'visitor']))
            ->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_google_login_redirect_reports_missing_provider_configuration(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get(route('auth.google.redirect', ['mode' => 'visitor']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');
    }

    public function test_expired_google_state_returns_to_login_instead_of_an_error_page(): void
    {
        Socialite::fake('google', fn () => throw new InvalidStateException);

        $this->get(route('auth.google.callback', ['mode' => 'visitor']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
    }
}
