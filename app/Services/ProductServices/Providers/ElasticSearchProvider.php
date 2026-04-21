<?php

namespace App\Services\ProductServices\Providers;

use App\Contracts\ProductSearchProvider;
use App\Dto\Product\ProductIndexDto;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
class ElasticSearchProvider implements ProductSearchProvider
{
    /**
     * @param ProductIndexDto $dto
     * @return LengthAwarePaginator
     */
    public function search(ProductIndexDto $dto): LengthAwarePaginator
    {
        /**
         * Испрользуем элкстик
         */
        return Product::search($dto->getQ() ?? '')

            ->query(fn (Builder $query) => $query->with('category'))

            ->when($dto->getPriceFrom(), fn($query, $v) => $query->where('price', '>=', $v))

            ->when($dto->getPriceTo(), fn($query, $v) => $query->where('price', '<=', $v))

            ->when($dto->getCategoryId(), fn($query, $v) => $query->where('category_id', $v))

            ->when(!is_null($dto->getInStock()), fn($query, $v) => $query->where('in_stock', $dto->getInStock()))

            ->when($dto->getRatingFrom(), fn($query, $v) => $query->where('rating', '>=', $v))

            ->orderBy($this->getSortColumn($dto->getSort()), $this->getSortDirection($dto->getSort()))
            ->paginate($dto->getPerPage());
    }

    private function getSortColumn(?string $sort): string
    {
        return match ($sort) {
            'price_asc', 'price_desc' => 'price',
            'rating_desc' => 'rating',
            default => 'id',
        };
    }

    private function getSortDirection(?string $sort): string
    {
        return str_ends_with($sort ?? '', 'desc') ? 'desc' : 'asc';
    }
}