<?php

declare(strict_types=1);

use Psr\Http\Message\ResponseInterface;
use PsrComponents\Http\Message\Request;
use PsrMock\Psr18\Client;

it('matches a request whose URL the message layer percent-encoded', function (): void {
    $client = new Client();
    $response = Mockery::mock(ResponseInterface::class);
    $client->addResponse('GET', 'https://api.test/items?filter[status]=active', $response);

    expect($client->sendRequest(new Request('GET', 'https://api.test/items?filter[status]=active')))->toBe($response)
        ->and($client->getResponses())->toHaveKey('GET https://api.test/items?filter[status]=active');
});

it('matches a request whose default port the message layer dropped', function (): void {
    $client = new Client();
    $response = Mockery::mock(ResponseInterface::class);
    $client->addResponse('GET', 'http://localhost:80/x', $response, 1);

    expect($client->sendRequest(new Request('GET', 'http://localhost:80/x')))->toBe($response);

    $client->sendRequest(new Request('GET', 'http://localhost:80/x'));
})->throws(PsrMock\Psr18\Exceptions\ClientRequestLimitSurpassed::class);
