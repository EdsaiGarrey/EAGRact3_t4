<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Muestra los libros con paginación.
     */
    public function index(): View
    {
        $books = Book::query()
            ->with([
                'category:id,name',
                'authors:id,name',
            ])
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
        ]);
    }

    /**
     * Muestra el formulario para registrar un libro.
     */
    public function create(): View
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        $authors = Author::query()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'nationality',
            ]);

        return view('books.create', [
            'categories' => $categories,
            'authors' => $authors,
        ]);
    }

    /**
     * Registra un nuevo libro.
     */
    public function store(
        StoreBookRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        $authorIds = $validated['authors'];

        unset($validated['authors']);

        DB::transaction(function () use (
            $validated,
            $authorIds
        ): void {
            $book = Book::create($validated);

            $book->authors()->sync($authorIds);
        });

        return redirect()
            ->route('books.index')
            ->with(
                'success',
                'El libro fue registrado correctamente.'
            );
    }

    /**
     * Muestra la información completa de un libro.
     */
    public function show(Book $book): View
    {
        $book->load([
            'category:id,name,description',
            'authors:id,name,nationality',
        ]);

        return view('books.show', [
            'book' => $book,
        ]);
    }

    /**
     * Muestra el formulario para modificar un libro.
     */
    public function edit(Book $book): View
    {
        $book->load('authors:id');

        $categories = Category::query()
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        $authors = Author::query()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'nationality',
            ]);

        return view('books.edit', [
            'book' => $book,
            'categories' => $categories,
            'authors' => $authors,
        ]);
    }

    /**
     * Actualiza un libro existente.
     */
    public function update(
        UpdateBookRequest $request,
        Book $book
    ): RedirectResponse {
        $validated = $request->validated();

        $authorIds = $validated['authors'];

        unset($validated['authors']);

        DB::transaction(function () use (
            $book,
            $validated,
            $authorIds
        ): void {
            $book->update($validated);

            $book->authors()->sync($authorIds);
        });

        return redirect()
            ->route('books.index')
            ->with(
                'success',
                'El libro fue actualizado correctamente.'
            );
    }

    /**
     * Elimina un libro.
     */
    public function destroy(
        Book $book
    ): RedirectResponse {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with(
                'success',
                'El libro fue eliminado correctamente.'
            );
    }
}