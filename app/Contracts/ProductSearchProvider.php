<?php

namespace App\Contracts;

use App\Dto\Product\ProductIndexDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductSearchProvider
{
    /**
     * Поиск по DTO
     */
    public function search(ProductIndexDto $dto): LengthAwarePaginator;
}