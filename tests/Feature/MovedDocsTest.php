<?php

namespace Tests\Feature;

use Tests\TestCase;

class MovedDocsTest extends TestCase
{
    public function test_an_old_documentation_slug_redirects_to_its_new_one(): void
    {
        $this->get('/docs/server/wasm-events')->assertRedirect('/docs/server/plugin-events')->assertStatus(301);
    }
}
