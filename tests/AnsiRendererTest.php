<?php

use PHPUnit\Framework\TestCase;
use CLI\Display\AnsiRenderer;

class AnsiRendererTest extends TestCase
{
    public function testStrWidthMultibyte()
    {
        $r = new AnsiRenderer();
        $s = 'こんにちは';
        $this->assertEquals(mb_strwidth($s, 'UTF-8'), $r->strWidth($s));
    }

    public function testWrapProducesNewlines()
    {
        $r = new AnsiRenderer();
        $out = $r->wrap('あいうえおかきく', 3);
        $this->assertStringContainsString("\n", $out);
    }
}
