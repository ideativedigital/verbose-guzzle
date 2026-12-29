<?php

declare(strict_types=1);

namespace Ideative\VerboseGuzzle\Tests\Functional;

use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Sends requests with the HTTP client of TYPO3, as configured by the extension. Only the network is replaced.
 */
abstract class AbstractHttpErrorTestCase extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['ideative/verbose-guzzle'];

    protected function request(int $status, string $body, array $options = []): ResponseInterface
    {
        // Added last, hence called instead of the network
        $GLOBALS['TYPO3_CONF_VARS']['HTTP']['handler']['fake_server'] = static fn(callable $handler): callable =>
            static fn(): PromiseInterface => Create::promiseFor(new Response($status, [], $body));

        return $this->get(RequestFactory::class)->request('https://api.example.org/', 'GET', $options);
    }

    protected function errorMessage(int $status, string $body): string
    {
        try {
            $this->request($status, $body);
        } catch (RequestException $exception) {
            return $exception->getMessage();
        }
        self::fail('No exception thrown');
    }
}
