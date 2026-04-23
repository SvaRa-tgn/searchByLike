<?php

namespace App\Repository;

use App\DTO\ProductSearchDTO;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductRepository implements IProductRepository
{

    /**
     * Возвращает список товаров по поиску через GET запрос c пагинацией
     *
     * @param ProductSearchDTO $dto
     * @return LengthAwarePaginator
     */
    public function listByGetSearch(ProductSearchDTO $dto): LengthAwarePaginator
    {
        $query = Product::query()
            ->when($dto->name, fn($q) => $q->where('name', 'like', '%' . $dto->name . '%'))
            ->when($dto->priceFrom, fn($q) => $q->where('price', '>=', $dto->priceFrom))
            ->when($dto->priceTo, fn($q) => $q->where('price', '<=', $dto->priceTo))
            ->when($dto->categoryId, fn($q) => $q->where('category_id', $dto->categoryId))
            ->when($dto->inStock !== null, fn($q) => $q->where('in_stock', $dto->inStock))
            ->when($dto->rating, fn($q) => $q->where('rating', '>=', $dto->rating))
            ->orderBy('id', $dto->sortOrder);

        return $query->paginate($dto->perPage, ['*'], 'page', $dto->page);
    }

    /**
     * Возвращает список товаров по поиску через POST запрос
     *
     * @param ProductSearchDTO $dto
     * @return Collection
     */
    public function listByPostSearch(ProductSearchDTO $dto): Collection
    {
        return Product::query()
            ->when($dto->name, fn($query, $name) => $query->where('name', 'like', '%' . $name . '%'))
            ->when($dto->priceFrom, fn($query, $priceFrom) => $query->where('price', '>=', $priceFrom))
            ->when($dto->priceTo, fn($query, $priceTo) => $query->where('price', '<=', $priceTo))
            ->when($dto->categoryId, fn($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($dto->inStock !== null, fn($query) => $query->where('in_stock', $dto->inStock))
            ->when($dto->rating, fn($query, $rating) => $query->where('rating', '>=', $rating))->get();
    }
}
