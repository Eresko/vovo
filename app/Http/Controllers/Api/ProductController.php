<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Requests\ProductIndexRequest;
use App\Services\ProductServices\ProductService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use OpenApi\Attributes as OA;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService)
    {
    }

    #[OA\Get(
        path: "/products",
        tags: ["Товары"],
        summary: "Получение списка товаров с фильтрацией и пагинацией",
        operationId: "getProducts",
        parameters: [
            new OA\Parameter(
                name: "q",
                in: "query",
                required: false,
                description: "Фильтр по подстроке в name",
                schema: new OA\Schema(type: "string", example: "electronics")
            ),
            new OA\Parameter(
                name: "price_from",
                in: "query",
                required: false,
                description: "Цена от",
                schema: new OA\Schema(type: "float", example: 10.00)
            ),
            new OA\Parameter(
                name: "price_to",
                in: "query",
                required: false,
                description: "Цена до",
                schema: new OA\Schema(type: "float", example: 20.00)
            ),
            new OA\Parameter(
                name: "category_id",
                in: "query",
                required: false,
                description: "id категории",
                schema: new OA\Schema(type: "integer", minimum: 1, example: 1)
            ),
            new OA\Parameter(
                name: "in_stock",
                in: "query",
                required: false,
                description: "Номер страницы",
                schema: new OA\Schema(type: "boolean",  example: true)
            ),
            new OA\Parameter(
                name: "rating_from",
                in: "query",
                required: false,
                description: "Минимальный порог оченки",
                schema: new OA\Schema(type: "float",  example: 3.5)
            ),
            new OA\Parameter(
                name: "page",
                in: "query",
                required: false,
                description: "Страница",
                schema: new OA\Schema(type: "integer",  example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Список товаров с пагинацией",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "data",
                            type: "array",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "id", type: "integer", example: 1),
                                    new OA\Property(property: "name", type: "string", example: "iPhone 13"),
                                    new OA\Property(property: "price", type: "number", format: "float", example: 999.99),
                                    new OA\Property(property: "in_stock", type: "boolean", example: false),
                                    new OA\Property(property: "rating", type: "number", example: 4.5),
                                    new OA\Property(
                                        property: "category",
                                        type: "object",
                                        properties: [
                                            new OA\Property(property: "id", type: "integer", example: 1),
                                            new OA\Property(property: "name", type: "string", example: "Electronics"),
                                        ]
                                    ),
                                    new OA\Property(property: "created_at", type: "string", example: "2025-09-25 00:24:43"),
                                    new OA\Property(property: "updated_at", type: "string", example: "2025-09-25 00:24:43"),
                                ]
                            )
                        ),
                        new OA\Property(
                            property: "pagination",
                            type: "object",
                            properties: [
                                new OA\Property(property: "total", type: "integer", example: 100),
                                new OA\Property(property: "per_page", type: "integer", example: 10),
                                new OA\Property(property: "current_page", type: "integer", example: 1),
                                new OA\Property(property: "last_page", type: "integer", example: 10),
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Ошибка валидации параметров"
            )
        ]
    )]
    public function index(ProductIndexRequest $request): JsonResponse
    {
        $dto = $request->toDto();
        $productsPage = $this->productService->getByFilter($dto);

        return response()->json([
            'data' => ProductResource::collection($productsPage->items()),
            'pagination' => [
                'total' => $productsPage->total(),
                'per_page' => $productsPage->perPage(),
                'current_page' => $productsPage->currentPage(),
                'last_page' => $productsPage->lastPage(),
            ],
        ]);
    }
}