<?php

use PHPUnit\Framework\TestCase;
use CLI\Display\Display;
use CLI\Display\AnsiRenderer;

class ProgressBarTest extends TestCase
{
    public function testProgressBarCompleteShows100Percent()
    {
        $d = new Display(new AnsiRenderer());
        ob_start();
        $d->progressBar(5, 5, 'P', 10);
        $out = ob_get_clean();
        $this->assertStringContainsString('100%', $out);
    }
}
