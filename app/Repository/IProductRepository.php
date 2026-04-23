<?php

namespace App\Repository;

use App\DTO\ProductSearchDTO;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface IProductRepository
{
    public function listByGetSearch(ProductSearchDTO $dto): LengthAwarePaginator;
    public function listByPostSearch(ProductSearchDTO $dto): Collection;
}
