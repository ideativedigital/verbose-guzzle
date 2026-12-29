<?php

declare(strict_types=1);

namespace Ideative\VerboseGuzzle\Tests\Functional;

use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use PHPUnit\Framework\Attributes\Test;

final class DefaultMessageLengthTest extends AbstractHttpErrorTestCase
{
    #[Test]
    public function messageIsTruncatedAfter1000Characters(): void
    {
        $message = $this->errorMessage(500, str_repeat('a', 1000) . 'b');

        self::assertMatchesRegularExpression('/(?<!a)a{1000} \(truncated\.\.\.\)/', $message);
    }

    #[Test]
    public function shorterMessageIsComplete(): void
    {
        // Longer than the 120 characters of Guzzle
        $body = str_repeat('a', 300) . ' end of message';

        $message = $this->errorMessage(404, $body);

        self::assertStringContainsString($body, $message);
        self::assertStringNotContainsString('truncated', $message);
    }

    #[Test]
    public function exceptionClassAndResponseAreKept(): void
    {
        try {
            $this->request(404, 'Not here');
            self::fail('No exception thrown');
        } catch (ClientException $exception) {
            self::assertSame(404, $exception->getResponse()->getStatusCode());
            self::assertSame('Not here', (string)$exception->getResponse()->getBody());
        }

        $this->expectException(ServerException::class);
        $this->request(503, 'Down');
    }

    #[Test]
    public function successfulResponseIsReturned(): void
    {
        self::assertSame('Fine', (string)$this->request(200, 'Fine')->getBody());
    }

    #[Test]
    public function noExceptionWhenHttpErrorsAreDisabled(): void
    {
        self::assertSame(500, $this->request(500, 'Broken', ['http_errors' => false])->getStatusCode());
    }
}
