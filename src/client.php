<?php

declare(strict_types=1);

namespace Tzkt;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\CurlHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;

function get_client(array $options = []): Client
{
    $handler = $options['handler'] ?? new CurlHandler();
    unset($options['handler']);

    $stack = $handler instanceof HandlerStack ? $handler : HandlerStack::create($handler);

    $stack->push(
        Middleware::mapRequest(function (RequestInterface $request): RequestInterface {
            $uri = $request->getUri()->withQuery(
                QueryNormalizer::normalize($request->getUri()->getQuery())
            );

            return $request->withUri($uri);
        })
    );

    return new Client(array_merge(['handler' => $stack], $options));
}
