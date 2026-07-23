<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_requires_valid_data(): void
    {
        $response = $this->postJson('/api/contact', []);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_contact_form_submits_successfully(): void
    {
        $payload = [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'subject' => 'Project Inquiry',
            'message' => 'Hello Ahmed, we would like to discuss a custom backend development project.',
        ];

        $response = $this->postJson('/api/contact', $payload);
        $response->assertStatus(201)
                 ->assertJson(['success' => true]);

        $this->assertDatabaseHas('contacts', [
            'email' => 'jane@example.com',
            'subject' => 'Project Inquiry',
        ]);
    }
}
