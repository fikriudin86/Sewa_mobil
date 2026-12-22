<?php

namespace Tests\Feature;

use Tests\DatabaseTestCase;

class ExampleTest extends DatabaseTestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertOk();
    }
}
