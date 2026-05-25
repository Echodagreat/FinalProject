<?php

namespace Tests\Feature;

// use refresh db if tests need it
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * simple test
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
