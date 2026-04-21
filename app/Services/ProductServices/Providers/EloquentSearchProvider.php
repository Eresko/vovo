<?php

namespace App\Services\ProductServices\Providers;

use App\Contracts\ProductSearchProvider;
use App\Dto\Product\ProductIndexDto;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentSearchProvider implements ProductSearchProvider
{
    public function search(ProductIndexDto $dto): LengthAwarePaginator
    {
        return Product::query()
            
            ->with('category')

            ->when($dto->getQ(), fn(Builder $q, $v) => $q->whereFullText('name', $v))

            ->when($dto->getPriceFrom(), fn(Builder $q, $v) => $q->where('price', '>=', $v))

            ->when($dto->getPriceTo(), fn(Builder $q, $v) => $q->where('price', '<=', $v))

            ->when($dto->getCategoryId(), fn(Builder $q, $v) => $q->where('category_id', $v))

            ->when(!is_null($dto->getInStock()), fn(Builder $q) => $q->where('in_stock', $dto->getInStock()))

            ->when($dto->getRatingFrom(), fn(Builder $q, $v) => $q->where('rating', '>=', $v))

            ->tap(fn(Builder $q) => $this->applySort($q, $dto->getSort()))

            ->paginate($dto->getPerPage(), page: $dto->getPage());
    }

    private function applySort(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'price_asc'   => $query->orderBy('price', 'asc'),
            'price_desc'  => $query->orderBy('price', 'desc'),
            'rating_desc' => $query->orderBy('rating', 'desc'),
            'newest'      => $query->orderBy('created_at', 'desc'),
            default       => $query->orderBy('id', 'desc'),
        };
    }
}