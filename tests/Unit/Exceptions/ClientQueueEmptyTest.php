<?php

declare(strict_types=1);

use Psr\Http\Client\ClientExceptionInterface;
use PsrMock\Psr18\Exceptions\ClientQueueEmpty;

it('is a PSR-18 client exception', function (): void {
    expect(new ClientQueueEmpty())
        ->toBeInstanceOf(ClientExceptionInterface::class);
});

it('names the request it could not resolve', function (): void {
    expect((new ClientQueueEmpty(' GET https://example '))->getMessage())
        ->toBe(\sprintf(ClientQueueEmpty::STRING_QUEUE_EMPTY_FOR_URI, 'GET https://example'));
});

it('has a general message without a request', function (?string $request): void {
    expect((new ClientQueueEmpty($request))->getMessage())
        ->toBe(ClientQueueEmpty::STRING_QUEUE_EMPTY);
})->with([
    'no request' => [null],
    'an empty request' => [''],
    'a blank request' => ['   '],
]);
