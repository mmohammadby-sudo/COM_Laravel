<?php

namespace App\Repositories;

use Illuminate\Http\Request;
use App\Models\Product;
use GuzzleHttp\Psr7\Response;
use   App\Repositories\Interface\IProductRepository;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\StoreProductResource;
use App\Http\Resources\UpdateProductResource;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SendWelcomeEmail;
use App\Events\ProductCreated;

class ProductRepository implements IProductRepository
{

    // public function createProduct(array $data)
    // {
    //     $product = Product::create([
    //         'name' => $data['name'],
    //         'category_id' => $data['category_id'],
    //         'price' => $data['price'],
    //     ]);

    //     return response()->json($product);
    // }


    public function createProduct(Request $request)
    {
        $product = Product::Create([
            'name' => $request->input('name'),
            'category_id' => $request->input('category_id'),
            'price' => $request->input('price'),
        ]);

        ProductCreated::dispatch($product);

        return response()->json($product);
    }


    public function GetAllProduct()
    {
        return Product::get();
    }



    public function store(StoreProductRequest $request)
    {
        $data = $request->only(['name', 'price', 'category_id']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            // Resize using Intervention Image
            $resizedImage = Image::make($image->getRealPath())
                ->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->encode();

            Storage::put('public/products/' . $imageName, $resizedImage);

            $data['image'] = 'products/' . $imageName;
        }

        // Create product
        $product = Product::create($data);


        /** @var \App\Models\User $user */
        $user = Auth::user();

        ProductCreated::dispatch($product);

        SendWelcomeEmail::dispatch($user, $product->name);


        return new StoreProductResource($product);
    }



    public function update(UpdateProductRequest $request, string $id)
    {

        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'this product not found']);
        } else {
            $product->update([
                'name' => $request->input('name'),
                'price' => $request->input('price'),
            ]);
            return new UpdateProductResource($product);
        }
    }



    public function destroy(string $id)
    {
        //delete
        $product = Product::find($id);
        $product->delete();
        return response()->json(['message' => 'deleted successfly']);
    }



    public function getProductById($id)
    {

        $product = Product::find($id);
        return response()->json($product);
    }
}
