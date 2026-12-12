<?php

declare(strict_types=1);

namespace PsrMock\Psr18;

use Override;
use Psr\Http\Message\{RequestInterface, ResponseInterface, UriInterface};
use PsrMock\Psr18\Contracts\ClientContract;
use PsrMock\Psr18\Exceptions\{ClientQueueEmpty, ClientRequestLimitSurpassed, ClientRequestMissed, ClientTotalRequestLimitSurpassed};

use function is_int;

final class Client implements ClientContract
{
    /**
     * @var array<string,int>
     */
    private array $counter = [];

    /**
     * @var array<int,array{request:RequestInterface,response:ResponseInterface,count:int,when:int}>
     */
    private array $history = [];

    /**
     * @var array<string,int>
     */
    private array $limits = [];

    private int $requestCount = 0;

    /**
     * @param array<string,ResponseInterface> $responses
     * @param array<int,ResponseInterface>    $wildcardResponses
     */
    public function __construct(
        private array $responses = [],
        private array $wildcardResponses = [],
        private ?ResponseInterface $fallbackResponse = null,
        private ?int $requestLimit = null,
    ) {
    }

    #[Override]
    public function addResponse(string $method, UriInterface | string $url, ResponseInterface $response, ?int $limit = null): void
    {
        if ($url instanceof UriInterface) {
            $url = (string) $url;
        }

        $key = strtoupper($method) . ' ' . $url;

        $this->responses[$key] = $response;

        if (null !== $limit) {
            $this->limits[$key] = $limit;
        }
    }

    #[Override]
    public function addResponseByRequest(RequestInterface $request, ResponseInterface $response, ?int $limit = null): void
    {
        $key = "{$request->getMethod()} {$request->getUri()}";

        $this->responses[$key] = $response;

        if (null !== $limit) {
            $this->limits[$key] = $limit;
        }
    }

    #[Override]
    public function addResponseWildcard(ResponseInterface $response): void
    {
        $this->wildcardResponses[] = $response;
    }

    #[Override]
    public function getResponses(): array
    {
        return $this->responses;
    }

    #[Override]
    public function getTimeline(): array
    {
        return $this->history;
    }

    #[Override]
    public function getWildcardResponses(): array
    {
        return $this->wildcardResponses;
    }

    #[Override]
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $key = "{$request->getMethod()} {$request->getUri()}";

        if (null !== $this->requestLimit && $this->requestCount >= $this->requestLimit) {
            throw new ClientTotalRequestLimitSurpassed($this->requestLimit);
        }

        ++$this->requestCount;

        if (isset($this->wildcardResponses[$this->requestCount - 1])) {
            $response = $this->wildcardResponses[$this->requestCount - 1];

            if ($response instanceof ResponseInterface) {
                $this->counter[$key] ??= 0;
                $this->counter[$key] = (int) $this->counter[$key] + 1;
                $this->history[] = ['request' => $request, 'response' => $response, 'count' => $this->counter[$key], 'when' => time()];

                return $response;
            }
        }

        if (isset($this->responses[$key])) {
            $response = $this->responses[$key];

            if ($response instanceof ResponseInterface) {
                $this->counter[$key] ??= 0;

                $limit = $this->limits[$key] ?? null;

                if (is_int($limit) && $this->counter[$key] >= $limit) {
                    throw new ClientRequestLimitSurpassed($key, $limit);
                }

                $this->counter[$key] = (int) $this->counter[$key] + 1;
                $this->history[] = ['request' => $request, 'response' => $response, 'count' => $this->counter[$key], 'when' => time()];

                return $response;
            }
        }

        if ($this->fallbackResponse instanceof ResponseInterface) {
            return $this->fallbackResponse;
        }

        if ([] === $this->wildcardResponses && [] === $this->responses) {
            throw new ClientQueueEmpty($key);
        }

        throw new ClientRequestMissed($key);
    }

    #[Override]
    public function sendRequests(array $requests): array
    {
        return array_values(array_map($this->sendRequest(...), $requests));
    }

    #[Override]
    public function setFallbackResponse(ResponseInterface $response): void
    {
        $this->fallbackResponse = $response;
    }

    #[Override]
    public function setRequestLimit(?int $limit = null): void
    {
        $this->requestLimit = $limit;
    }
}
