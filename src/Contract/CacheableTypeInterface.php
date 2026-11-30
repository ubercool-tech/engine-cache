<?php

namespace Engine\Cache\Contract;

interface CacheableTypeInterface
{
    public function getName(): string;

    public function getBlueprintClass(): string;
}
