<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LinkCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_read_update_and_soft_delete_a_link(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $otherLink = $this->withToken($otherUser->createToken('test')->plainTextToken)
            ->postJson('/api/links', [
                'origin' => 'https://example.com/other',
                'short' => 'other',
            ])
            ->assertCreated()
            ->json('data.id');

        $this->app['auth']->forgetGuards();
        $this->withToken($owner->createToken('test')->plainTextToken);

        $created = $this->postJson('/api/links', [
            'origin' => 'https://example.com/start',
            'short' => 'start',
            'user_id' => $otherUser->id,
            'clicks_count' => 999,
        ])->assertCreated()
            ->assertJsonPath('data.clicks_count', 0);

        $link = $created->json('data.id');
        $short = $created->json('data.short');
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{8}$/', $short);

        $this->assertDatabaseHas('links', ['id' => $link, 'user_id' => $owner->id]);
        $this->getJson('/api/links')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $link);

        $this->getJson("/api/links/{$link}")->assertOk()->assertJsonPath('data.short', $short);
        $this->getJson("/api/links/{$otherLink}")->assertForbidden();
        $this->patchJson("/api/links/{$otherLink}", ['short' => 'taken'])->assertForbidden();
        $this->deleteJson("/api/links/{$otherLink}")->assertForbidden();

        $this->patchJson("/api/links/{$link}", [
            'origin' => 'https://example.com/updated',
            'short' => 'start',
        ])->assertOk()
            ->assertJsonPath('data.origin', 'https://example.com/updated')
            ->assertJsonPath('data.short', $short);

        $this->deleteJson("/api/links/{$link}")->assertNoContent();
        $this->assertSoftDeleted('links', ['id' => $link]);
        $this->getJson("/api/links/{$link}")->assertNotFound();
    }

    public function test_guest_cannot_manage_links(): void
    {
        $this->getJson('/api/links')->assertUnauthorized();
    }

    public function test_invalid_url_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->withToken($user->createToken('test')->plainTextToken);

        $this->postJson('/api/links', [
            'origin' => 'ftp://example.com/file',
        ])->assertUnprocessable()->assertJsonValidationErrors('origin');
    }

    public function test_short_code_generation_retries_collisions_with_soft_deleted_links(): void
    {
        $user = User::factory()->create();
        Str::createRandomStringsUsingSequence(['Taken123', 'Taken123', 'Next4567']);

        try {
            $link = Link::createFor($user, 'https://example.com/first');
            $this->assertSame('Taken123', $link->short);
            $link->delete();

            $replacement = Link::createFor($user, 'https://example.com/second');
            $this->assertSame('Next4567', $replacement->short);
        } finally {
            Str::createRandomStringsNormally();
        }
    }
}
