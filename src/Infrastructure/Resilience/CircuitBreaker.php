<?php

namespace Infrastructure\Resilience;

use Illuminate\Support\Facades\Cache;

class CircuitBreaker
{
    private const STATE_CLOSED = 'closed';
    private const STATE_OPEN = 'open';
    private const STATE_HALF_OPEN = 'half_open';

    public function __construct(
        private string $serviceName,
        private int $threshold = 5,
        private int $timeout = 60
    ) {}

    /**
     * Execute a callback with circuit breaker protection.
     */
    public function execute(callable $callback): mixed
    {
        if ($this->isOpen()) {
            throw new \RuntimeException("Circuit breaker for [{$this->serviceName}] is open.");
        }

        try {
            $result = $callback();
            $this->reportSuccess();
            return $result;
        } catch (\Exception $e) {
            $this->reportFailure();
            throw $e;
        }
    }

    private function isOpen(): bool
    {
        $state = Cache::get($this->getStateKey(), self::STATE_CLOSED);
        
        if ($state === self::STATE_OPEN) {
            $lastFailureTime = Cache::get($this->getLastFailureKey(), 0);
            if (time() - $lastFailureTime > $this->timeout) {
                $this->setState(self::STATE_HALF_OPEN);
                return false;
            }
            return true;
        }

        return false;
    }

    private function reportSuccess(): void
    {
        Cache::forget($this->getFailureCountKey());
        $this->setState(self::STATE_CLOSED);
    }

    private function reportFailure(): void
    {
        $count = Cache::increment($this->getFailureCountKey());
        Cache::put($this->getLastFailureKey(), time());

        if ($count >= $this->threshold) {
            $this->setState(self::STATE_OPEN);
        }
    }

    private function setState(string $state): void
    {
        Cache::put($this->getStateKey(), $state);
    }

    private function getStateKey(): string { return "cb:state:{$this->serviceName}"; }
    private function getFailureCountKey(): string { return "cb:fail_count:{$this->serviceName}"; }
    private function getLastFailureKey(): string { return "cb:last_fail:{$this->serviceName}"; }
}
