<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_contacts(): void
    {
        // Arrange
        $this->seed();

        // Act
        $response = $this->getJson('/api/v1/contacts');

        // Assert
        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'category',
                    'first_name',
                    'last_name',
                    'gender',
                    'email',
                    'tel',
                    'address',
                    'building',
                    'detail',
                    'tags',
                    'created_at',
                    'updated_at',
                ],
            ],
            'links',
            'meta',
        ]);
    }

    public function test_can_show_contact(): void
    {
        // Arrange
        $this->seed();

        // Act
        $response = $this->getJson('/api/v1/contacts/1');

        // Assert
        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data' => [
                'id',
                'category',
                'first_name',
                'last_name',
                'gender',
                'email',
                'tel',
                'address',
                'building',
                'detail',
                'tags',
                'created_at',
                'updated_at',
            ],
        ]);
    }

    public function test_returns_404_when_contact_not_found(): void
    {
        $this->seed();

        $response = $this->getJson(
            '/api/v1/contacts/999999'
        );

        $response->assertStatus(404);
    }

    public function test_can_store_contact(): void
    {
        // Arrange
        $this->seed();

        $data = [
            'first_name' => '山田',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'building' => 'テストビル',
            'category_id' => 1,
            'detail' => 'テスト問い合わせ',
            'tag_ids' => [1, 2],
        ];

        // Act
        $response = $this->postJson(
            '/api/v1/contacts',
            $data
        );

        // Assert
        $response->assertStatus(201);
    }

    public function test_store_contact_returns_422_for_invalid_data(): void
    {
        $this->seed();

        $response = $this->postJson(
            '/api/v1/contacts',
            []
        );

        $response->assertStatus(422);
    }

    public function test_can_update_contact(): void
    {
        $this->seed();

        $data = [
            'first_name' => '更新太郎',
            'last_name' => '更新山田',
            'gender' => 1,
            'email' => 'update@example.com',
            'tel' => '09012345678',
            'address' => '東京都',
            'building' => '更新ビル',
            'category_id' => 1,
            'detail' => '更新テスト',
            'tag_ids' => [1, 2],
        ];

        $response = $this->putJson(
            '/api/v1/contacts/1',
            $data
        );

        $response->assertStatus(200);
    }

    public function test_update_returns_404_when_contact_not_found(): void
    {
        $this->seed();

        $response = $this->putJson(
            '/api/v1/contacts/999999',
            []
        );

        $response->assertStatus(404);
    }

    public function test_update_returns_422_for_invalid_data(): void
    {
        $this->seed();

        $response = $this->putJson(
            '/api/v1/contacts/1',
            []
        );

        $response->assertStatus(422);
    }

    public function test_can_delete_contact(): void
    {
        $this->seed();

        $response = $this->deleteJson(
            '/api/v1/contacts/1'
        );

        $response->assertStatus(204);
    }

    public function test_delete_returns_404_when_contact_not_found(): void
    {
        $this->seed();

        $response = $this->deleteJson(
            '/api/v1/contacts/999999'
        );

        $response->assertStatus(404);
    }
}
