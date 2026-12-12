<?php

declare(strict_types=1);

use Psr\Http\Client\ClientExceptionInterface;
use PsrMock\Psr18\Exceptions\ClientTotalRequestLimitSurpassed;

it('is a PSR-18 client exception', function (): void {
    expect(new ClientTotalRequestLimitSurpassed())
        ->toBeInstanceOf(ClientExceptionInterface::class);
});

it('names the limit that was surpassed', function (): void {
    expect((new ClientTotalRequestLimitSurpassed(3))->getMessage())
        ->toBe(\sprintf(ClientTotalRequestLimitSurpassed::STRING_REACHED_WITH_LIMIT, 3));
});

it('has a general message without a limit', function (): void {
    expect((new ClientTotalRequestLimitSurpassed())->getMessage())
        ->toBe(ClientTotalRequestLimitSurpassed::STRING_REACHED);
});
