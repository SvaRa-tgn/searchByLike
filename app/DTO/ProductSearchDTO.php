<?php

namespace App\DTO;

readonly class ProductSearchDTO
{
    public function __construct(
        public ?string $name = null,
        public ?float $priceFrom = null,
        public ?float $priceTo = null,
        public ?int $categoryId = null,
        public ?bool $inStock = null,
        public ?float $rating = null,
        public ?int $page = null,
        public ?int $perPage = null,
        public ?string $sortOrder = null,
    ){}
}
