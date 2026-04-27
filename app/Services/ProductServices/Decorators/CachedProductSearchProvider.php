<?php

namespace App\Services\ProductServices\Decorators;

use App\Contracts\ProductSearchProvider;
use App\Dto\Product\ProductIndexDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
class CachedProductSearchProvider implements ProductSearchProvider
{
    public function __construct(
        private readonly ProductSearchProvider $inner,
        private readonly CacheRepository $cache
    ) {}

    public function search(ProductIndexDto $dto): LengthAwarePaginator
    {

        $cacheKey = 'products_search_' . md5(serialize($dto));

        return $this->cache->tags(['products_search'])->remember($cacheKey, 600, function() use ($dto) {
            return $this->inner->search($dto);
        });
    }
}

