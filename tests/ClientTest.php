<?php

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use NimbaSMS\Client;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function testAccountIsDecoded(): void
    {
        $history = [];
        $stack = HandlerStack::create(new MockHandler([new Response(200, [], '{"balance": 12}')]));
        $stack->push(Middleware::history($history));
        $http = new GuzzleClient(['handler' => $stack, 'base_uri' => 'https://api.nimbasms.com/v1/']);

        $client = new Client('sid', 'token', $http);

        $this->assertSame(['balance' => 12], $client->accounts()->get());
        $this->assertSame($client->accounts(), $client->accounts());
        $this->assertSame('https://api.nimbasms.com/v1/accounts', (string) $history[0]['request']->getUri());
    }

    public function testDefaultClientIsBuilt(): void
    {
        $this->assertInstanceOf(NimbaSMS\Account::class, (new Client('sid', 'token'))->accounts());
    }
}
