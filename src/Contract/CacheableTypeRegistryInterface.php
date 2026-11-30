<?php

namespace Engine\Cache\Contract;

interface CacheableTypeRegistryInterface
{
    public function getByName(string $name): ?CacheableTypeInterface;
}
