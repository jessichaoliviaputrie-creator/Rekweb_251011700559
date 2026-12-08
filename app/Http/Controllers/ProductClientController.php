<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductClientController extends Controller
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) env('API_BASE_URL', 'http://127.0.0.1:8000/api'), '/');
    }

    // READ: Ambil daftar produk dari API (GET /api/products?search=...)
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get("{$this->baseUrl}/products", $search !== '' ? ['search' => $search] : []);

            if ($response->successful()) {
                $products = $response->json()['data'] ?? [];

                if ($search !== '' && is_array($products)) {
                    $keyword = mb_strtolower($search);
                    $products = array_values(array_filter($products, function ($item) use ($keyword) {
                        $title = mb_strtolower((string) ($item['title'] ?? ''));
                        $desc  = mb_strtolower((string) ($item['description'] ?? ''));
                        return str_contains($title, $keyword) || str_contains($desc, $keyword);
                    }));
                }

                return view('products_client.index', compact('products', 'search'));
            }

            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Gagal memuat API: ' . $response->status());
        } catch (\Exception $e) {
            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // Tampilkan form tambah produk
    public function create()
    {
        return view('products_client.create');
    }

    // CREATE: Kirim data produk baru ke API (POST /api/products)
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|integer',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->post("{$this->baseUrl}/products", [
                    'category_id' => $request->category_id,
                    'title'       => $request->title,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                ]);

            if ($response->successful()) {
                $message = $response->json()['message'] ?? 'Produk berhasil ditambahkan.';
                return redirect()->route('client.products.index')
                    ->with('success', $message);
            }

            if ($response->status() === 422) {
                $apiErrors = $response->json()['errors'] ?? [];
                $messages = collect($apiErrors)->flatten()->all();
                return back()
                    ->withInput()
                    ->with('api_errors', $messages ?: [$response->json()['message'] ?? 'Validasi API gagal.']);
            }

            $detail = $response->json()['message'] ?? $response->body();
            return back()->withInput()
                ->with('error', "Gagal simpan ke API (Status {$response->status()}): {$detail}");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // Ambil detail 1 produk untuk form edit (GET /api/products/{id})
    public function edit(string $id)
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                $product = $response->json()['data'] ?? null;
                if (!$product) {
                    return redirect()->route('client.products.index')
                        ->with('error', 'Data produk tidak ditemukan.');
                }
                return view('products_client.edit', compact('product'));
            }

            return redirect()->route('client.products.index')
                ->with('error', 'Produk tidak ditemukan di API.');
        } catch (\Exception $e) {
            return redirect()->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // UPDATE: Kirim perubahan data produk ke API (PUT /api/products/{id})
    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_id' => 'required|integer',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->put("{$this->baseUrl}/products/{$id}", [
                    'category_id' => $request->category_id,
                    'title'       => $request->title,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                ]);

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil diupdate!');
            }

            if ($response->status() === 422) {
                $apiErrors = $response->json()['errors'] ?? [];
                $messages = collect($apiErrors)->flatten()->all();
                return back()
                    ->withInput()
                    ->with('api_errors', $messages ?: [$response->json()['message'] ?? 'Validasi API gagal.']);
            }

            $detail = $response->json()['message'] ?? $response->body();
            return back()->withInput()
                ->with('error', "Gagal mengupdate produk di API (Status {$response->status()}): {$detail}");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // DELETE: Hapus data produk lewat API (DELETE /api/products/{id})
    public function destroy(string $id)
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->delete("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil dihapus dari API.');
            }

            $detail = $response->json()['message'] ?? $response->body();
            return back()->with('error', "Gagal menghapus data di API (Status {$response->status()}): {$detail}");
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }
}