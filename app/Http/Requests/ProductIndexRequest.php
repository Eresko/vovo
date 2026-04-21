<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Dto\Product\ProductIndexDto;

class ProductIndexRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'q'           => 'nullable|string|max:255',
            'price_from'  => 'nullable|numeric|min:0',
            'price_to'    => 'nullable|numeric|min:0',
            'category_id' => 'nullable|integer|exists:categories,id',
            'in_stock'    => 'nullable|string',
            'rating_from' => 'nullable|numeric|min:0|max:5',
            'sort'        => 'nullable|string|in:price_asc,price_desc,rating_desc,newest',
            'page'        => 'nullable|numeric|min:1',
        ];
    }

    /**
     * Преобразуем входные данные в DTO
     */
    public function toDto(): ProductIndexDto
    {
        return new ProductIndexDto(
            q: $this->input('q'),
            priceFrom: $this->float('price_from'),
            priceTo: $this->float('price_to'),
            categoryId: (int)$this->integer('category_id') ?: null,
            inStock: $this->has('in_stock') ? $this->boolean('in_stock') : null, // Корректный boolean
            ratingFrom: $this->float('rating_from'),
            sort: $this->input('sort'),
        );
    }
}