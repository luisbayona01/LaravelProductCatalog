<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class ExternalShowController extends Controller
{
    protected CategoryRepository $categoryRepository;
    protected ProductRepository $productRepository;

    public function __construct(
        CategoryRepository $categoryRepository,
        ProductRepository $productRepository
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Endpoint 1: GET /api/external/shows
     * Fetches shows from TVMaze and returns paginated results.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Consumir API externa
            $response = Http::get('https://api.tvmaze.com/shows');

            if ($response->failed()) {
                return response()->json(['error' => 'No se pudo conectar con la API externa'], 500);
            }

            $shows = collect($response->json());

            // Mapear campos requeridos
            $formattedShows = $shows->map(function ($show) {
                return [
                    'id' => $show['id'] ?? null,
                    'name' => $show['name'] ?? 'Sin nombre',
                    'summary' => $show['summary'] ?? 'Sin descripción',
                    'genres' => $show['genres'] ?? [],
                    'status' => $show['status'] ?? 'Unknown',
                    'premiered' => $show['premiered'] ?? null,
                    'image' => $show['image']['medium'] ?? null,
                ];
            });

            // Paginación
            $perPage = $request->input('per_page', 20);
            $page = $request->input('page', 1);
            $offset = ($page - 1) * $perPage;

            $items = $formattedShows->slice($offset, $perPage)->values();
            $paginated = new LengthAwarePaginator(
                $items,
                $formattedShows->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return response()->json($paginated);

        } catch (\Exception $e) {
            Log::error('Error en ExternalShowController@index: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno al procesar la solicitud'], 500);
        }
    }

    /**
     * Endpoint 2: POST /api/external/shows/save
     * Saves the first 10 shows as products in the local database.
     */
    public function save(): JsonResponse
    {
        try {
            // Consumir API externa
            $response = Http::get('https://api.tvmaze.com/shows');

            if ($response->failed()) {
                return response()->json(['error' => 'No se pudo conectar con la API externa'], 500);
            }

            $shows = collect($response->json())->take(10);

            DB::beginTransaction();

            // 1. Validar o crear categoría "Series"
            // Nota: Usamos query builder o eloquent directamente para el check inicial 
            // pero el repositorio para la creación si es necesario.
            $category = Category::where('name', 'Series')->first();

            if (!$category) {
                $category = $this->categoryRepository->create([
                    'name' => 'Series',
                    'description' => 'Contenido importado de TVMaze',
                    'status' => 1
                ]);
            }

            $savedProducts = [];

            foreach ($shows as $show) {
                // Preparar data adaptada al modelo Product
                $productData = [
                    'category_id' => $category->id,
                    'created_by' => 1,
                    'updated_by' => 1,
                    'name' => $show['name'] ?? 'Serie sin nombre',
                    'description' => strip_tags($show['summary'] ?? 'Sin descripción'),
                    'price' => rand(50000, 150000),
                    'stock' => rand(5, 20), // Fallback random as requested
                    'status' => 1,
                ];

                // 2. Crear el producto usando el repositorio existente
                $product = $this->productRepository->create($productData);

                // 3. Guardar imagen mediun en product_images
                if (isset($show['image']['medium'])) {
                    $product->productImages()->create([
                        'image_path' => $show['image']['medium']
                    ]);
                }

                $savedProducts[] = $product->load('productImages');
            }

            DB::commit();

            return response()->json([
                'message' => 'Series guardadas correctamente',
                'category' => $category,
                'total' => count($savedProducts),
                'products' => $savedProducts
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en ExternalShowController@save: ' . $e->getMessage());
            return response()->json(['error' => 'Error al guardar las series: ' . $e->getMessage()], 500);
        }
    }
}
