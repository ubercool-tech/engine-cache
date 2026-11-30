<?php

namespace Engine\Cache\Contract;

use Engine\Database\Exception\CoreDatabaseException;

interface CacheRepositoryInterface
{
    /**
     * @throws CoreDatabaseException
     */
    public function getByKey(string $cacheKey): ?CacheableInterface;

    /**
     * @throws CoreDatabaseException
     */
    public function set(
        string $cacheKey,
        CacheableInterface $cacheValue,
        int $ttl = 3600,
    ): void;

    /**
     * @throws CoreDatabaseException
     */
    public function delete(string $cacheKey): void;

    /**
     * @throws CoreDatabaseException
     */
    public function clear(): void;

    /**
     * @throws CoreDatabaseException
     */
    public function clearExpired(): int;
}
