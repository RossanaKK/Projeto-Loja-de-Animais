<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Cloudinary\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image_file' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'image' => 'nullable|string|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'O nome do produto é obrigatório.',
            'name.min' => 'O nome do produto deve ter pelo menos 3 caracteres.',
            'name.max' => 'O nome do produto não pode exceder 255 caracteres.',
            'description.max' => 'A descrição não pode exceder 2000 caracteres.',
            'price.required' => 'O preço é obrigatório.',
            'price.numeric' => 'O preço tem de ser um valor numérico.',
            'price.min' => 'O preço não pode ser negativo.',
            'category_id.required' => 'Seleciona uma categoria válida.',
            'category_id.exists' => 'A categoria escolhida não existe.',
            'image_file.image' => 'O ficheiro carregado tem de ser uma imagem.',
            'image_file.mimes' => 'A imagem deve ser do tipo JPEG, JPG, PNG ou WEBP.',
            'image_file.max' => 'A imagem não pode ultrapassar 2 MB.',
            'image.max' => 'O URL da imagem é demasiado longo.',
        ];
    }

    private function uploadImageToCloudinary(Request $request): string {
        $cloudName = $_ENV['CLOUDINARY_CLOUD_NAME']
            ?? $_SERVER['CLOUDINARY_CLOUD_NAME']
            ?? getenv('CLOUDINARY_CLOUD_NAME')
            ?: 'sq7wwhbx';

        $url = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => [
                'file' => new \CURLFile($request->file('image_file')->getRealPath()),
                'upload_preset' => 'lojaanimais_preset',
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false || $httpCode >= 400) {
            throw new \RuntimeException("Falha no upload para o Cloudinary (HTTP {$httpCode}): {$curlError} {$response}");
        }

        $data = json_decode($response, true);

        if (empty($data['secure_url'])) {
            throw new \RuntimeException('O Cloudinary não devolveu o URL seguro da imagem.');
        }

        return $data['secure_url'];
    }

    public function index(Request $request)
    {
        return $this->indexByCategory(0, $request);
    }

    public function indexByCategory($id, Request $request = null)
    {
        $request = $request ?? request();
        $categorias = Category::all();
        $ordem = $request->query('ordem');
        $pesquisa = $request->query('pesquisa');
        $categoriaId = $request->query('category', $id);

        $query = Product::with('category');

        if ($categoriaId != 0) {
            $query->where('category_id', $categoriaId);
        }

        if (!empty($pesquisa)) {
            $query->where(function ($q) use ($pesquisa) {
                $q->where('name', 'like', '%' . $pesquisa . '%')
                  ->orWhere('description', 'like', '%' . $pesquisa . '%');
            });
        }

        if ($ordem === 'asc') {
            $query->orderBy('price', 'asc');
        } elseif ($ordem === 'desc') {
            $query->orderBy('price', 'desc');
        }

        $produtos = $query->get();
        $destaque = Product::with('category')->inRandomOrder()->first();

        return view('products.index', [
            'products' => $produtos,
            'categorias' => $categorias,
            'idCategoriaAtiva' => $categoriaId,
            'ordem' => $ordem,
            'pesquisa' => $pesquisa,
            'destaque' => $destaque,
        ]);
    }

    public function show($id)
    {
        $produto = Product::findOrFail($id);
        $categoria = Category::find($produto->category_id);
        $destaque = Product::with('category')->inRandomOrder()->first();

        return view('products.show', [
            'produto' => $produto,
            'categoria' => $categoria,
            'destaque' => $destaque,
        ]);
    }

    public function create()
    {
        if (!Auth::user()?->is_admin) {
            return redirect()->route('products.index')->with('error', 'Acesso reservado a administradores.');
        }

        $categorias = Category::all();
        return view('products.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()?->is_admin) {
            return redirect()->route('products.index')->with('error', 'Acesso reservado a administradores.');
        }

        $request->validate($this->rules(), $this->messages());

        $imageUrl = $request->image;

        if ($request->hasFile('image_file')) {
            $imageUrl = $this->uploadImageToCloudinary($request);
        }

        $produto = new Product();
        $produto->name = $request->name;
        $produto->description = $request->description;
        $produto->price = $request->price;
        $produto->category_id = $request->category_id;
        $produto->image = $imageUrl;
        $produto->owner_id = Auth::id();
        $produto->save();

        return redirect()->route('products.index')->with('success', 'Produto criado com sucesso!');
    }

    public function edit($id)
    {
        if (!Auth::user()?->is_admin) {
            return redirect()->route('products.index')->with('error', 'Acesso reservado a administradores.');
        }

        $produto = Product::findOrFail($id);
        $categorias = Category::all();

        return view('products.edit', [
            'produto' => $produto,
            'categorias' => $categorias,
        ]);
    }

    public function update(Request $request, $id)
    {
        if (!Auth::user()?->is_admin) {
            return redirect()->route('products.index')->with('error', 'Acesso reservado a administradores.');
        }

        $request->validate($this->rules(), $this->messages());

        $produto = Product::findOrFail($id);
        $produto->name = $request->name;
        $produto->description = $request->description;
        $produto->price = $request->price;
        $produto->category_id = $request->category_id;

        if ($request->hasFile('image_file')) {
            $produto->image = $this->uploadImageToCloudinary($request);
        } elseif ($request->filled('image')) {
            $produto->image = $request->image;
        }

        $produto->save();

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy($id)
    {
        if (!Auth::user()?->is_admin) {
            return redirect()->route('products.index')->with('error', 'Acesso reservado a administradores.');
        }

        $produto = Product::findOrFail($id);
        $produto->delete();

        return redirect()->route('products.index')->with('success', 'Produto eliminado com sucesso!');
    }
}
