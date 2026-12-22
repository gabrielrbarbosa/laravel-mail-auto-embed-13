<?php

namespace Eduardokum\LaravelMailAutoEmbed\Tests\Embedder;

use Eduardokum\LaravelMailAutoEmbed\Embedder\AttachmentEmbedder;
use Eduardokum\LaravelMailAutoEmbed\Tests\TestCase;
use Eduardokum\LaravelMailAutoEmbed\Tests\Traits\InteractsWithMessage;

class AttachmentEmbedderTest extends TestCase
{
    use InteractsWithMessage;

    public function testLocalImageIsAttachedOnce()
    {
        $message = $this->createMessage('<img src="test.png">');
        $embedder = new AttachmentEmbedder();
        $usesSymfony = $this->isLaravel9();
        if ($usesSymfony) {
            $embedder->setSymfonyMessage($message);
        } else {
            $embedder->setSwiftMessage($message);
        }

        $this->assertStringStartsWith('cid:', $embedder->fromPath(public_path('test.png')));
        $this->assertCount(1, $usesSymfony ? $message->getAttachments() : $message->getChildren());
    }
}
