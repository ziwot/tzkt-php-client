<?php

declare(strict_types=1);

namespace Tzkt\Test;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Query;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Tzkt\Api\AccountsApi;
use Tzkt\Configuration;
use Tzkt\Model\AccountsGetIdParameter;
use Tzkt\Model\AccountsGetSelectParameter;
use Tzkt\Model\AccountsGetSortParameter;
use Tzkt\Model\BoolParameter;
use Tzkt\Model\Int32Parameter;
use Tzkt\Model\SelectParameter;
use Tzkt\QueryNormalizer;
use function Tzkt\get_client;

class QueryNormalizerTest extends TestCase
{
    public function testPreservesScalarParameters(): void
    {
        $this->assertSame('limit=100&offset=5', QueryNormalizer::normalize('limit=100&offset=5'));
        $this->assertSame('search=hello&count=123&flag=true', QueryNormalizer::normalize('search=hello&count=123&flag=true'));
        $this->assertSame('active', QueryNormalizer::normalize('active'));
    }

    public function testRewritesJsonFilterObjectToDottedSyntax(): void
    {
        $query = 'id=' . rawurlencode((string) new Int32Parameter(['gt' => 5]));
        $parsed = Query::parse(QueryNormalizer::normalize($query));

        $this->assertSame(['id.gt' => '5'], $parsed);
    }

    public function testSerializesJsonListAsCommaSeparatedValue(): void
    {
        $query = 'id=' . rawurlencode((string) new Int32Parameter(['in' => [12, 14, 52]]));
        $parsed = Query::parse(QueryNormalizer::normalize($query));

        $this->assertSame(['id.in' => '12,14,52'], $parsed);
    }

    public function testSerializesSelectFieldsAsCommaSeparatedValue(): void
    {
        $query = 'select=' . rawurlencode((string) new SelectParameter(['fields' => ['id', 'balance']]));
        $parsed = Query::parse(QueryNormalizer::normalize($query));

        $this->assertSame(['select.fields' => 'id,balance'], $parsed);
    }

    public function testSerializesSortAndBooleanModes(): void
    {
        $query = 'sort=' . rawurlencode((string) new AccountsGetSortParameter(['desc' => 'balance']))
            . '&staked=' . rawurlencode((string) new BoolParameter(['null' => false]));
        $parsed = Query::parse(QueryNormalizer::normalize($query));

        $this->assertSame('balance', $parsed['sort.desc']);
        $this->assertSame('false', $parsed['staked.null']);
    }

    public function testPreservesRepeatedScalarParametersWithoutCrashing(): void
    {
        $normalized = QueryNormalizer::normalize('a=1&a=2&b=3');

        $this->assertSame('a=1&a=2&b=3', $normalized);
        $this->assertSame(['1', '2'], Query::parse($normalized)['a']);
        $this->assertSame('3', Query::parse($normalized)['b']);
    }

    public function testPreservesExistingDottedParameters(): void
    {
        $this->assertSame('id.in=12%2C14', QueryNormalizer::normalize('id.in=12%2C14'));
        $this->assertSame('id.gt=5', QueryNormalizer::normalize('id.gt=5'));
    }

    public function testOmitsEmptyModelObject(): void
    {
        $this->assertSame('', QueryNormalizer::normalize('id=%7B%7D'));
    }

    public function testSkipsNullModelProperties(): void
    {
        $model = new Int32Parameter(['eq' => null, 'gt' => 5]);
        $query = 'id=' . rawurlencode((string) $model);
        $parsed = Query::parse(QueryNormalizer::normalize($query));

        $this->assertSame(['id.gt' => '5'], $parsed);
    }

    public function testGetClientNormalizesRequestsEndToEnd(): void
    {
        $captured = null;
        $mock = new MockHandler([new Response(200, ['Content-Type' => 'application/json'], '[]')]);
        $handler = function (RequestInterface $request, array $options) use ($mock, &$captured) {
            $captured = $request;

            return $mock($request, $options);
        };

        $client = get_client(['handler' => HandlerStack::create($handler)]);
        $api = new AccountsApi($client, (new Configuration())->setHost('https://api.tzkt.io'));

        $api->accountsGet(
            id: new AccountsGetIdParameter(['in' => [12, 14, 52]]),
            select: new AccountsGetSelectParameter(['fields' => ['id', 'balance']]),
        );

        $this->assertInstanceOf(RequestInterface::class, $captured);
        $query = Query::parse($captured->getUri()->getQuery());

        $this->assertSame('12,14,52', $query['id.in']);
        $this->assertSame('id,balance', $query['select.fields']);
    }
}
