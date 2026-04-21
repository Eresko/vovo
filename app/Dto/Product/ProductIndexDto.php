<?php

namespace App\Dto\Product;

/**
 *  Для запроса продуктов c фильтрами
 *
 * @property string                 $q                          Фильтр по названию
 * @property float                  $priceFrom                  Цена от
 * @property float                  $priceTo                    Цена до
 * @property int                    $categoryId                 Id категории
 * @property bool                   $inStock                    Наличие
 * @property float                  $ratingFrom                 Рейтинг
 * @property string                 $sort                       Сортировка
 * @property int                    $page                       Текущая страница
 * @property int                    $perPage                    Элементов на странице
 *
 */
class ProductIndexDto {

    public function __construct(
        private ?string $q,
        private ?float $priceFrom,
        private ?float $priceTo,
        private ?int $categoryId,
        private ?bool $inStock,
        private ?float $ratingFrom,
        private ?string $sort,
        private int $page = 1,
        private int $perPage = 10,
    )
    {
    }

    /**
     * @return string|null
     */
    public function getQ(): ?string {
        return $this->q;
    }

    /**
     * @return float|null
     */
    public function getPriceFrom(): ?float {
        return $this->priceFrom;
    }

    /**
     * @return float|null
     */
    public function getPriceTo(): ?float {
        return $this->priceTo;
    }

    /**
     * @return int|null
     */
    public function getCategoryId(): ?int {
        return $this->categoryId;
    }

    /**
     * @return bool|null
     */
    public function getInStock(): ?bool {
        return $this->inStock;
    }

    /**
     * @return float|null
     */
    public function getRatingFrom(): ?float {
        return $this->ratingFrom;
    }

    /**
     * @return string|null
     */
    public function getSort(): ?string {
        return $this->sort;
    }

    /**
     * @return int|null
     */
    public function getPage(): ?int {
        return $this->page;
    }

    /**
     * @return int|null
     */
    public function getPerPage(): ?int {
        return $this->perPage;
    }


}