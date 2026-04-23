<?php

namespace App\Action;

use App\DTO\ProductSearchDTO;
use App\Enum\JsonResponseType;
use App\Http\Resources\ProductResource;
use App\Repository\IProductRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;


class ProductSearchAction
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
        return new JsonResponse(
            data: [
                'data'    => ProductResource::collection($this->productRepository->listByPostSearch($dto)),
                'message' => JsonResponseType::SEARCH_COMPLETED->caption(),
            ],
            status: Response::HTTP_OK,
        );
    }
}
