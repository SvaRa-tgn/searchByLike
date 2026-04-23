<?php

namespace App\Http\Controllers;

use App\Action\ProductGetSearchAction;
use App\Action\ProductSearchAction;
use App\Http\Requests\ProductSearchRequest;
use Symfony\Component\HttpFoundation\JsonResponse;

class ProductController extends Controller
{
    public function searchGet(ProductSearchRequest $request, ProductGetSearchAction $action): JsonResponse
    {
        return $action->execute($request->getDto());
    }

    public function searchPost(ProductSearchRequest $request, ProductSearchAction $action): JsonResponse
    {
        return $action->execute($request->getDto());
    }
}
