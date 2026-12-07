<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_starts_a_database_session_and_logout_ends_it(): void
    {
        $this->withoutVite();
        config(['session.driver' => 'database']);

        $this->get(route('dashboard'))->assertRedirectToRoute('login');
        $this->get(route('register'))->assertOk()->assertSee('Создать аккаунт');

        $registration = $this->post(route('register.store'), [
            'name' => 'Link Owner',
            'email' => 'owner@example.test',
            'password' => 'example-password',
            'password_confirmation' => 'example-password',
        ])->assertRedirectToRoute('dashboard');

        $user = User::query()->where('email', 'owner@example.test')->firstOrFail();
        $cookie = $registration->getCookie(config('session.cookie'));
        $this->assertAuthenticatedAs($user, 'web');
        $this->assertTrue(Hash::check('example-password', $user->password));
        $this->assertDatabaseHas('sessions', ['id' => $cookie->getValue(), 'user_id' => $user->id]);

        $this->app['auth']->forgetGuards();
        $this->withCookie($cookie->getName(), $cookie->getValue())
            ->get(route('dashboard'))->assertOk()->assertSee('Мои ссылки');
        $this->post(route('logout'))->assertRedirectToRoute('login');

        $this->assertGuest('web');
        $this->assertDatabaseMissing('sessions', ['id' => $cookie->getValue()]);
    }

    public function test_login_validates_credentials_and_returns_to_the_cabinet(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();

        $this->get(route('login'))->assertOk()->assertSee('Электронная почта');
        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'incorrect',
        ])->assertRedirectToRoute('login')->assertSessionHasErrors('email');

        $this->assertGuest('web');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirectToRoute('dashboard');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_cabinet_manages_own_links_and_hides_other_users_links(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)->post(route('web.links.store'), [
            'origin' => 'https://example.test/other',
        ])->assertRedirectToRoute('dashboard');

        $this->actingAs($owner)->post(route('web.links.store'), [
            'origin' => 'https://example.test/mine',
        ])->assertRedirectToRoute('dashboard');

        $ownLink = Link::query()->whereBelongsTo($owner)->sole();
        $otherLink = Link::query()->whereBelongsTo($otherUser)->sole();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('/'.$ownLink->short)
            ->assertDontSee('id="short-code"', false)
            ->assertDontSee('https://example.test/other');

        $this->get(route('web.links.edit', $otherLink))->assertForbidden();
        $this->get(route('web.links.edit', $ownLink))
            ->assertOk()
            ->assertSee('value="'.$ownLink->short.'" readonly', false);
        $this->put(route('web.links.update', $ownLink), [
            'origin' => 'https://example.test/updated',
            'short' => 'new-code',
        ])->assertRedirectToRoute('dashboard');

        $this->assertDatabaseHas('links', [
            'id' => $ownLink->id,
            'origin' => 'https://example.test/updated',
            'short' => $ownLink->short,
        ]);
        $this->delete(route('web.links.destroy', $ownLink))->assertRedirectToRoute('dashboard');
        $this->assertSoftDeleted($ownLink);
    }
}
