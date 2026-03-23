<?php

use PHPUnit\Framework\TestCase;
use CLI\Display\Display;
use CLI\Display\AnsiRenderer;

class DisplayTest extends TestCase
{
    public function testTextOutputs()
    {
        $d = new Display(new AnsiRenderer());
        ob_start();
        $d->text("hello世界");
        $out = ob_get_clean();
        $this->assertStringContainsString('hello世界', $out);
    }
}
