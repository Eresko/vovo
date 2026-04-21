<?php
declare(strict_types=1);

namespace App\Services\ProductServices;

use App\Contracts\ProductSearchProvider;
use App\Dto\Product\ProductIndexDto;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(
        private ProductSearchProvider $searchProvider
    ) {}

    public function getByFilter(ProductIndexDto $dto): LengthAwarePaginator
    {
        
        return $this->searchProvider->search($dto);
    }
}