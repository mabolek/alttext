<?php

declare(strict_types=1);

namespace Mabolek\AltText\Tests\Functional;

use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;

/**
 * Answers instead of AltText.ai.
 */
final class Service
{
    public static ?RequestInterface $request = null;

    public static Response $response;

    /**
     * Guzzle middleware, see HTTP/handler in the configuration of the test instance
     */
    public static function middleware(): \Closure
    {
        return static function (RequestInterface $request): PromiseInterface {
            self::$request = $request;

            return Create::promiseFor(self::$response);
        };
    }
}
