<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthRoutesTest extends TestCase
{
    public function test_register_page_is_accessible_via_get_route(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_registration_form_page_is_accessible_via_auth_inscription_route(): void
    {
        $response = $this->get('/auth/inscription');

        $response->assertStatus(200);
    }
}
