<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_tag_can_be_created(): void
    {
        $this->seed();

        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/admin/tags', [
                'name' => 'テストタグ',
            ]);

        $response->assertRedirect('/admin');

        $this->assertDatabaseHas('tags', [
            'name' => 'テストタグ',
        ]);
    }

    public function test_tag_can_be_updated(): void
    {
        $this->seed();

        $user = User::factory()->create();

        $tag = Tag::first();

        $response = $this->actingAs($user)
            ->put("/admin/tags/{$tag->id}", [
                'name' => '更新タグ',
            ]);

        $response->assertRedirect('/admin');

        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => '更新タグ',
        ]);
    }

    public function test_tag_can_be_deleted(): void
    {
        $this->seed();

        $user = User::factory()->create();

        $tag = Tag::first();

        $response = $this->actingAs($user)
            ->delete("/admin/tags/{$tag->id}");

        $response->assertRedirect('/admin');

        $this->assertDatabaseMissing('tags', [
            'id' => $tag->id,
        ]);
    }
}
