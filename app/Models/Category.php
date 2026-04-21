<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
/**
 * Клиент
 *
 * @property int         $id        Идентификатор
 * @property string      $name      Имя категории
 * @property \Carbon\Carbon|null  $created_at  Дата создания
 * @property \Carbon\Carbon|null  $updated_at  Дата обновления
 */

class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';

    protected $fillable = [
        'name',

    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

}