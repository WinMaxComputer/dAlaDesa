<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_example()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('sidebar-collapse login-route', false);
    }

    public function test_dashboard_does_not_use_login_layout()
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee('sidebar-collapse login-route', false);
    }
}
