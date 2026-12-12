<?php

declare(strict_types=1);

use Psr\Http\Client\ClientExceptionInterface;
use PsrMock\Psr18\Exceptions\ClientRequestLimitSurpassed;

it('is a PSR-18 client exception', function (): void {
    expect(new ClientRequestLimitSurpassed())
        ->toBeInstanceOf(ClientExceptionInterface::class);
});

it('names the request and the limit', function (): void {
    expect((new ClientRequestLimitSurpassed(' GET https://example ', 2))->getMessage())
        ->toBe(\sprintf(ClientRequestLimitSurpassed::STRING_REQUEST_URI_WITH_LIMIT, 2, 'GET https://example'));
});

it('names the request without a limit', function (): void {
    expect((new ClientRequestLimitSurpassed('GET https://example'))->getMessage())
        ->toBe(\sprintf(ClientRequestLimitSurpassed::STRING_REQUEST_LIMIT, 'GET https://example'));
});

it('names the limit without a request', function (?string $request): void {
    expect((new ClientRequestLimitSurpassed($request, 2))->getMessage())
        ->toBe(\sprintf(ClientRequestLimitSurpassed::STRING_REQUEST_LIMIT_WITHOUT_URI, 2));
})->with([
    'no request' => [null],
    'an empty request' => [''],
    'a blank request' => ['   '],
]);

it('has a general message without a request or a limit', function (): void {
    expect((new ClientRequestLimitSurpassed())->getMessage())
        ->toBe(ClientRequestLimitSurpassed::STRING_REQUEST_LIMIT_WITHOUT_URI_AND_LIMIT);
});
