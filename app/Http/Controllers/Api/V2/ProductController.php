<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\UpdateProductResource;
use App\Services\ProductService;
use OpenApi\Attributes as OA;
class ProductController extends Controller
{
  private $productService;

   public function __construct(ProductService $productService) {
    $this->productService = $productService;

}


#[OA\Get(
    path:'/api/v2/getAllProduct',
    tags:['Products'],
    security: [["bearerAuth" => []]],
    responses:[
        new  OA\Response(
            response:200,
            description:'Get All Products',

        )
        ]
        )]
    public function getAllProduct()
    {

        $product=  $this->productService->getAllProduct();
       return $product->map(function($product){
            return [
                'id' => $product->id,
                'name' => strtoupper($product->name),
                'price' => $product->price,
                'price_with_fees' => $product->price +($product->price * 2),
            ];

        
    });
    }
}
