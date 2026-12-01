<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category');

        $books = Book::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', '%' . $search . '%')
                        ->orWhere('author', 'like', '%' . $search . '%')
                        ->orWhere('publisher', 'like', '%' . $search . '%');
                });
            })
            ->when($categoryId !== null && $categoryId !== '', function ($query) use ($categoryId) {
                $query->where('category_id', (int) $categoryId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBook($request);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book = Book::create($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku "' . $book->title . '" berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validateBook($request);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku "' . $book->title . '" berhasil diperbarui.');
    }

    
    public function destroy(Book $book): RedirectResponse
    {
        if ($book->orderItems()->exists()) {
            return redirect()
                ->route('admin.books.index')
                ->with('error', 'Buku "' . $book->title . '" tidak dapat dihapus karena sudah tercatat dalam transaksi.');
        }

        $title = $book->title;

        // Hapus item keranjang yang masih menggunakan buku ini.
        $book->cartItems()->delete();

        // Hapus file cover dari penyimpanan.
        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku "' . $title . '" berhasil dihapus.');
    }

    /**
     * Shared validation rules for creating and updating books.
     *
     * @return array<string, mixed>
     */
    private function validateBook(Request $request): array
    {
        $maxYear = (int) date('Y') + 1;

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'publication_year' => ['required', 'integer', 'min:1500', 'max:' . $maxYear],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'title.required' => 'Judul buku wajib diisi.',
            'author.required' => 'Penulis wajib diisi.',
            'publisher.required' => 'Penerbit wajib diisi.',
            'price.required' => 'Harga buku wajib diisi.',
            'price.min' => 'Harga tidak boleh bernilai negatif.',
            'stock.required' => 'Stok buku wajib diisi.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',
            'publication_year.required' => 'Tahun terbit wajib diisi.',
            'cover_image.image' => 'File sampul harus berupa gambar.',
            'cover_image.mimes' => 'Format sampul harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran gambar sampul maksimal 2 MB.',
        ]);
    }
}
