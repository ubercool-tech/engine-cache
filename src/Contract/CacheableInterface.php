<?php

namespace Engine\Cache\Contract;

interface CacheableInterface
{
    public function getCachedItemType(): CacheableTypeInterface;

    public static function fromArray(array $array): static;

    public function toArray(): array;
}
