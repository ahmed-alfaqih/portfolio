<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_can_switch_language_to_arabic(): void
    {
        $response = $this->get('/lang/ar');
        $response->assertRedirect();
        $this->assertEquals('ar', session('locale'));
    }

    public function test_can_switch_language_to_english(): void
    {
        $response = $this->get('/lang/en');
        $response->assertRedirect();
        $this->assertEquals('en', session('locale'));
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }
}
