<?php

declare(strict_types=1);

namespace Ideative\VerboseGuzzle\Tests\Functional;

use PHPUnit\Framework\Attributes\Test;

final class ConfiguredMessageLengthTest extends AbstractHttpErrorTestCase
{
    // Stored as a string, like the extension settings saved from the backend
    protected array $configurationToUseInTestInstance = [
        'EXTENSIONS' => ['verbose_guzzle' => ['messageLength' => '200']],
    ];

    #[Test]
    public function messageIsTruncatedAtTheConfiguredLength(): void
    {
        $message = $this->errorMessage(500, str_repeat('a', 200) . 'b');

        self::assertMatchesRegularExpression('/(?<!a)a{200} \(truncated\.\.\.\)/', $message);
    }
}
