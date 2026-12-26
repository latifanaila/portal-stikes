<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        config([
            'seeding.admin_password' => 'rahasia-admin-test',
            'seeding.editor_password' => 'rahasia-editor-test',
        ]);

        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
