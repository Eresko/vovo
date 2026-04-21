<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Scout\Searchable;
/**
 * Продукт
 *
 * @property int            $id                     Идентификатор
 * @property string         $name                   Название товара
 * @property float          $price                  Цена
 * @property int            $category_id            ID категории
 * @property bool           $in_stock               Наличие товара
 * @property float          $rating                 Рейтинг
 * @property \Carbon\Carbon|null $created_at        Дата создания
 * @property \Carbon\Carbon|null $updated_at        Дата обновления
 *
 * @property-read \App\Models\Category $category Связанная модель категории
 */
class Product extends Model
{
    use HasFactory,Searchable;

    protected $table = 'products';



    protected $fillable = [
        'name',
        'price',
        'in_stock',
        'category_id',
        'rating',
    ];

    /**
     * Приведение типов для Eloquent
     */
    protected $casts = [
        'price'    => 'float',
        'in_stock' => 'boolean',
        'rating'   => 'float',
        'category_id' => 'integer',
    ];


    public function toSearchableArray(): array {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'price' => (float) $this->price,
            'category_id' => (int) $this->category_id,
            'rating' => (float) $this->rating,
            'in_stock' => (bool) $this->in_stock,
        ];
    }

    /**
     * Отношение к категории
     */
    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
