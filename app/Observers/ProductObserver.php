<?php
namespace App\Observers;

use App\Models\Product;
use Illuminate\Contracts\Cache\Repository;

class ProductObserver
{
    public function __construct(
        private readonly Repository $cache
    ) {}

    /**
     * Срабатывает после создания, обновления или удаления
     */
    public function saved(Product $product): void
    {
        $this->clearSearchCache();
    }

    public function deleted(Product $product): void
    {
        $this->clearSearchCache();
    }

    private function clearSearchCache(): void
    {
        if ($this->cache->supportsTags()) {
            $this->cache->tags(['products_search'])->flush();
        } else {
            $this->cache->forget('products_index_all');
        }
    }
}
