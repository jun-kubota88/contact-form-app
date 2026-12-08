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
}
