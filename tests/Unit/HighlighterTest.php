<?php

namespace Tests\Unit;

use App\Support\Highlighter;
use PHPUnit\Framework\TestCase;

class HighlighterTest extends TestCase
{
    public function test_lua_is_highlighted(): void
    {
        $html = Highlighter::highlight("-- hi\nlocal x = player:send(\"a\")", 'lua');

        $this->assertStringContainsString('<span class="tok-comment">-- hi</span>', $html);
        $this->assertStringContainsString('<span class="tok-keyword">local</span>', $html);
        $this->assertStringContainsString('<span class="tok-function">send</span>', $html);
        $this->assertStringContainsString('<span class="tok-string">&quot;a&quot;</span>', $html);
    }
}
