<?php

namespace App\Action;

use App\DTO\ProductSearchDTO;
use App\Enum\JsonResponseType;
use App\Http\Resources\ProductResource;
use App\Repository\IProductRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;


class ProductGetSearchAction
{
    public function __construct(
        private readonly IProductRepository $productRepository,
    ){}

    /**
     * @param ProductSearchDTO $dto
     * @return JsonResponse
     */
    public function execute(ProductSearchDTO $dto): JsonResponse
    {
        $products = $this->productRepository->listByGetSearch($dto);

        return new JsonResponse(
            data: [
                'data'    => ProductResource::collection($products),
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'from' => $products->firstItem(),
                    'to' => $products->lastItem(),
                ],
                'links' => [
                    'first' => $products->url(1),
                    'last' => $products->url($products->lastPage()),
                    'prev' => $products->previousPageUrl(),
                    'next' => $products->nextPageUrl(),
                ],
                'message' => JsonResponseType::SEARCH_COMPLETED->caption(),
            ],
            status: Response::HTTP_OK,
        );
    }
}
