<?php

use PHPUnit\Framework\TestCase;
use CLI\Display\Display;
use CLI\Display\AnsiRenderer;
use CLI\Display\Style;

class DisplayBoxHeaderTableTest extends TestCase
{
    public function testBoxOutputsBoxCharacters()
    {
        $d = new Display(new AnsiRenderer());
        ob_start();
        $d->box("日本語のテスト", 20, new Style('green'));
        $out = ob_get_clean();
        $this->assertStringContainsString('┌', $out);
        $this->assertStringContainsString('┘', $out);
        $this->assertStringContainsString('日本語のテスト', $out);
    }

    public function testHeaderFallbackProducesPipes()
    {
        $d = new Display(new AnsiRenderer());
        ob_start();
        $d->header('ヘッダー', 'nonexistent', new Style('cyan'));
        $out = ob_get_clean();
        $this->assertStringContainsString('| ヘッダー |', $out);
    }

    public function testTableOutputsRowsAndSeparator()
    {
        $d = new Display(new AnsiRenderer());
        $rows = [
            ['ヘッダー1','ヘッダー2'],
            ['値1','値2']
        ];
        ob_start();
        $d->table($rows, new Style('white'), true);
        $out = ob_get_clean();
        $this->assertStringContainsString('ヘッダー1', $out);
        $this->assertStringContainsString('-', $out);
    }
}
