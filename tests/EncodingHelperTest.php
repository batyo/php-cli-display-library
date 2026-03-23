<?php

use PHPUnit\Framework\TestCase;
use CLI\Display\EncodingHelper;

class EncodingHelperTest extends TestCase
{
    public function testNormalizeUtf8Remains()
    {
        $s = 'テスト';
        $this->assertSame($s, EncodingHelper::normalizeEncoding($s));
    }

    public function testGetDisplayWidthMatchesMbStrwidth()
    {
        $s = "abcあいう";
        $this->assertEquals(mb_strwidth($s, 'UTF-8'), EncodingHelper::getDisplayWidth($s));
    }
}
