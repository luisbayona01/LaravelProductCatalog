<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Tymon\JWTAuth\Facades\JWTAuth;

class ProductService extends BaseService
{
    public function __construct(ProductRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param array $data
     * @return Model
     */
    public function createProduct(array $data): Model
    {
        $data['created_by'] = JWTAuth::user()->id;
        $product = $this->repository->create($data);

        if (isset($data['images'])) {
            $this->handleImages($product, $data['images']);
        }

        return $product->load(['category', 'user', 'productImages']);
    }

    /**
     * @param int $id
     * @param array $data
     * @return Model|null
     */
    public function updateProduct(int $id, array $data): ?Model
    {
        $product = $this->repository->find($id);
        if (!$product) {
            return null;
        }

        $product->update($data);

        if (isset($data['images'])) {
            $this->handleImages($product, $data['images']);
        }

        return $product->load(['category', 'user', 'productImages']);
    }

    /**
     * @param Model $product
     * @param array $images
     * @return void
     */
    private function handleImages(Model $product, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('products', 'public');
            $product->productImages()->create([
                'image_path' => Storage::url($path)
            ]);
        }
    }
}
