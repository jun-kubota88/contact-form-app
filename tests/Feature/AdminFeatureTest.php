<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_can_be_deleted(): void
    {
        // Arrange
        $this->seed();

        $user = User::first();
        $contact = Contact::first();

        // Act
        $response = $this->actingAs($user)
            ->delete("/admin/contacts/{$contact->id}");

        // Assert
        $response->assertRedirect('/admin');

        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
    }

    public function test_csv_export_can_download(): void
    {
        $this->seed();

        $user = User::first();

        $response = $this->actingAs($user)
            ->get('/contacts/export');

        $response->assertOk();
    }

    public function test_csv_export_validation_fails_when_gender_is_invalid(): void
    {
        // Arrange
        $this->seed();

        $user = User::first();

        // Act
        $response = $this->actingAs($user)
            ->get('/contacts/export?gender=999');

        // Assert
        $response->assertStatus(302);
    }

    public function test_csv_export_with_search_conditions(): void
    {
        $this->seed();

        $user = User::first();

        $response = $this->actingAs($user)
            ->get('/contacts/export?keyword=test&gender=1&category_id=1&date=2026-01-01');

        $response->assertOk();
    }

    public function test_csv_export_with_date_filter(): void
    {
        $this->seed();

        $user = User::first();

        $response = $this->actingAs($user)
            ->get('/contacts/export?date=2026-01-01');

        $response->assertOk();

        $content = $response->streamedContent();

        $this->assertStringContainsString('ID', $content);
    }

    public function test_admin_index_can_be_displayed(): void
    {
        $this->seed();

        $user = User::first();

        $response = $this->actingAs($user)
            ->get('/admin');

        $response->assertOk();
    }

    public function test_contact_detail_can_be_displayed(): void
    {
        $this->seed();

        $user = User::first();
        $contact = Contact::first();

        $response = $this->actingAs($user)
            ->get("/admin/contacts/{$contact->id}");

        $response->assertOk();
    }
}
