<?php

namespace Eduardokum\LaravelMailAutoEmbed\Tests\Embedder;

use Eduardokum\LaravelMailAutoEmbed\Embedder\Base64Embedder;
use PHPUnit\Framework\TestCase;

class Base64EmbedderTest extends TestCase
{
    public function testFailedDownloadPreservesUrl()
    {
        $url = 'http://127.0.0.1:1/test.png';
        $embedder = new Base64Embedder(['curl' => ['timeout' => 1]]);

        $this->assertSame($url, $embedder->fromRemoteUrl($url));
    }
}
