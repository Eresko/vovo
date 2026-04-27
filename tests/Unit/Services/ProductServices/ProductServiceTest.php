<?php

namespace Tests\Unit\Services\ProductServices;

use App\Contracts\ProductSearchProvider;
use App\Dto\Product\ProductIndexDto;
use App\Services\ProductServices\ProductService;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\ProductServices\Decorators\CachedProductSearchProvider;
use Mockery;
use Tests\TestCase;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

class ProductServiceTest extends TestCase
{
    public function testSearch(): void
    {
        
        $searchProviderMock = Mockery::mock(ProductSearchProvider::class);

        $dto = new ProductIndexDto(
            q: 'test',
            perPage: 15,
            priceTo:10,
            categoryId: 1,
            inStock: true,
            ratingFrom:3,
            page:1,
            priceFrom:15,
            sort:'DESC'
        );

        $expectedPaginator = Mockery::mock(LengthAwarePaginator::class);

        $searchProviderMock->shouldReceive('search')
            ->once()
            ->with($dto)
            ->andReturn($expectedPaginator);

        $service = new ProductService($searchProviderMock);

        $result = $service->getByFilter($dto);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertSame($expectedPaginator, $result);
    }

    public function testCachesResults(): void
    {
       
        $dto = new ProductIndexDto(
            q: 'test',
            perPage: 15,
            priceTo:10,
            categoryId: 1,
            inStock: true,
            ratingFrom:3,
            priceFrom:15,
            sort:'DESC',
            page:1
        );
        $innerProvider = Mockery::mock(ProductSearchProvider::class);


        $fakePaginator = Mockery::mock(LengthAwarePaginator::class);

        $innerProvider->shouldReceive('search')
            ->once()
            ->with($dto)
            ->andReturn($fakePaginator);


        $cacheSpy = Mockery::mock(CacheRepository::class);

        $cacheSpy->shouldReceive('tags')
            ->with(['products_search'])
            ->andReturn($cacheSpy);
        $cacheSpy->shouldReceive('tags')
            ->with(['products_search'])
            ->andReturn($cacheSpy);


        $cacheSpy->shouldReceive('remember')
            ->once()
            ->with(
                Mockery::pattern('/^products_search_/'),
                Mockery::any(),
                Mockery::type('Closure')                 
            )
            ->andReturnUsing(function ($key, $ttl, $callback) {
                return $callback();
            });


        $decorator = new CachedProductSearchProvider($innerProvider, $cacheSpy);
        $result = $decorator->search($dto);


        $this->assertSame($fakePaginator, $result);
    }

}
