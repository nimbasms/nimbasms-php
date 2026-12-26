<?php

namespace NimbaSMS;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;

class Account
{
    private ClientInterface $http;

    public function __construct(ClientInterface $http)
    {
        $this->http = $http;
    }

    public function get(): array
    {
        $response = $this->http->request('GET', 'accounts');
        return json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }
}

class Client
{
    private const BASE_URI = 'https://api.nimbasms.com/v1/';
    private const TIMEOUT = 30;

    private ClientInterface $http;
    private ?Account $accounts = null;

    public function __construct(string $sid, string $secretKey, ?ClientInterface $http = null)
    {
        $this->http = $http ?? new GuzzleClient([
            'base_uri' => self::BASE_URI,
            'auth' => [$sid, $secretKey],
            'timeout' => self::TIMEOUT,
        ]);
    }

    public function accounts(): Account
    {
        return $this->accounts ??= new Account($this->http);
    }
}
