<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiValidationTest extends TestCase
{
    // use RefreshDatabase;

    public function test_gender_must_be_1_2_or_3(): void
    {
        $response = $this->getJson(
            '/api/v1/contacts?gender=999'
        );

        $response->assertStatus(422);
    }

    public function test_per_page_must_not_exceed_100(): void
    {
        $response = $this->getJson(
            '/api/v1/contacts?per_page=101'
        );

        $response->assertStatus(422);
    }

    public function test_per_page_must_be_greater_than_zero(): void
    {
        $response = $this->getJson(
            '/api/v1/contacts?per_page=0'
        );

        $response->assertStatus(422);
    }

    public function test_date_must_be_valid_date(): void
    {
        $response = $this->getJson(
            '/api/v1/contacts?date=abc'
        );

        $response->assertStatus(422);
    }
    /*
    public function test_accepts_valid_filters(): void
    {
        $response = $this->getJson(
            '/api/v1/contacts?gender=1&per_page=20'
        );

        $response->assertStatus(200);
    }
        */
}
