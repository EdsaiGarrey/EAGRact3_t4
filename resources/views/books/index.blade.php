@extends('layouts.app')

@section('title', 'Libros registrados')

@section('content')

<div
    class="d-flex
        flex-column
        flex-md-row
        justify-content-between
        align-items-md-center
        gap-3
        mb-4"
>
    <div>
        <h1 class="h3 mb-1">
            Libros registrados
        </h1>

        <p class="text-secondary mb-0">
            CRUD con paginación y relaciones Eloquent
        </p>
    </div>

    <a
        href="{{ route('books.create') }}"
        class="btn btn-primary"
    >
        Registrar libro
    </a>
</div>

<div class="card shadow-sm">

    <div
        class="card-header
            bg-white
            d-flex
            justify-content-between
            align-items-center
            py-3"
    >
        <h2 class="h5 mb-0">
            Catálogo de libros
        </h2>

        <span class="badge text-bg-primary">
            Total: {{ $books->total() }}
        </span>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table
                class="table
                    table-striped
                    table-hover
                    mb-0"
            >
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título e ISBN</th>
                        <th>Categoría</th>
                        <th>Autores</th>
                        <th>Año</th>
                        <th>Stock</th>
                        <th>Precio</th>
                        <th class="text-center">
                            Acciones
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($books as $book)
                        <tr>
                            <td>
                                {{ $book->id }}
                            </td>

                            <td>
                                <strong>
                                    {{ $book->title }}
                                </strong>

                                <br>

                                <small class="text-secondary">
                                    ISBN: {{ $book->isbn }}
                                </small>
                            </td>

                            <td>
                                <span class="badge text-bg-info">
                                    {{
                                        $book->category?->name
                                        ?? 'Sin categoría'
                                    }}
                                </span>
                            </td>

                            <td>
                                @forelse (
                                    $book->authors as $author
                                )
                                    <span
                                        class="badge
                                            text-bg-secondary
                                            badge-autor"
                                    >
                                        {{ $author->name }}
                                    </span>
                                @empty
                                    <span class="text-secondary">
                                        Sin autores
                                    </span>
                                @endforelse
                            </td>

                            <td>
                                {{ $book->publication_year }}
                            </td>

                            <td>
                                {{ $book->stock }}
                            </td>

                            <td>
                                ${{
                                    number_format(
                                        (float) $book->price,
                                        2
                                    )
                                }}
                            </td>

                            <td class="text-center text-nowrap">

                                <a
                                    href="{{ route(
                                        'books.show',
                                        $book
                                    ) }}"
                                    class="btn btn-info btn-sm"
                                >
                                    Ver
                                </a>

                                <a
                                    href="{{ route(
                                        'books.edit',
                                        $book
                                    ) }}"
                                    class="btn btn-warning btn-sm"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route(
                                        'books.destroy',
                                        $book
                                    ) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="
                                        return confirm(
                                            '¿Seguro que deseas eliminar este libro?'
                                        );
                                    "
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                    >
                                        Eliminar
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="8"
                                class="text-center py-5"
                            >
                                No existen libros registrados.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

    </div>
</div>

<div
    class="d-flex
        flex-column
        flex-md-row
        justify-content-between
        align-items-center
        gap-3
        mt-4"
>
    <p class="text-secondary mb-0">
        Mostrando
        {{ $books->firstItem() ?? 0 }}
        al
        {{ $books->lastItem() ?? 0 }}
        de
        {{ $books->total() }}
        libros
    </p>

    {{ $books->links() }}
</div>

@endsection