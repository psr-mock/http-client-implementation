<?php

declare(strict_types=1);

use Psr\Http\Client\ClientExceptionInterface;
use PsrMock\Psr18\Exceptions\ClientRequestMissed;

it('is a PSR-18 client exception', function (): void {
    expect(new ClientRequestMissed())
        ->toBeInstanceOf(ClientExceptionInterface::class);
});

it('names the request that had no match', function (): void {
    expect((new ClientRequestMissed(' GET https://example '))->getMessage())
        ->toBe(\sprintf(ClientRequestMissed::STRING_QUEUE_MISSED_EMPTY_FOR_URI, 'GET https://example'));
});

it('has a general message without a request', function (?string $request): void {
    expect((new ClientRequestMissed($request))->getMessage())
        ->toBe(ClientRequestMissed::STRING_QUEUE_MISSED);
})->with([
    'no request' => [null],
    'an empty request' => [''],
    'a blank request' => ['   '],
]);
