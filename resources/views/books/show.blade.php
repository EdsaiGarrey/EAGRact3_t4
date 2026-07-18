@extends('layouts.app')

@section('title', $book->title)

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
            Detalles del libro
        </h1>

        <p class="text-secondary mb-0">
            Información completa y relaciones Eloquent.
        </p>
    </div>

    <a
        href="{{ route('books.index') }}"
        class="btn btn-outline-secondary"
    >
        Regresar al listado
    </a>
</div>

<div class="card shadow-sm">

    <div
        class="card-header
            bg-dark
            text-white
            d-flex
            justify-content-between
            align-items-center
            py-3"
    >
        <h2 class="h4 mb-0">
            {{ $book->title }}
        </h2>

        <span class="badge text-bg-light">
            ID {{ $book->id }}
        </span>
    </div>

    <div class="card-body p-4">

        <div class="row g-4">

            <div class="col-md-6">

                <div class="border rounded p-3 h-100">
                    <h3 class="h5 text-primary mb-3">
                        Información editorial
                    </h3>

                    <p>
                        <strong>ISBN:</strong><br>
                        {{ $book->isbn }}
                    </p>

                    <p>
                        <strong>Año de publicación:</strong><br>
                        {{ $book->publication_year }}
                    </p>

                    <p>
                        <strong>Categoría:</strong><br>

                        <span class="badge text-bg-info">
                            {{
                                $book->category?->name
                                ?? 'Sin categoría'
                            }}
                        </span>
                    </p>

                    <p class="mb-0">
                        <strong>Descripción de la categoría:</strong><br>

                        <span class="text-secondary">
                            {{
                                $book->category?->description
                                ?? 'Sin descripción.'
                            }}
                        </span>
                    </p>
                </div>

            </div>

            <div class="col-md-6">

                <div class="border rounded p-3 h-100">
                    <h3 class="h5 text-primary mb-3">
                        Existencias y precio
                    </h3>

                    <p>
                        <strong>Stock disponible:</strong><br>

                        <span
                            class="badge {{
                                $book->stock > 0
                                    ? 'text-bg-success'
                                    : 'text-bg-danger'
                            }}"
                        >
                            {{ $book->stock }} unidades
                        </span>
                    </p>

                    <p>
                        <strong>Precio:</strong><br>

                        <span class="fs-4 fw-semibold">
                            ${{
                                number_format(
                                    (float) $book->price,
                                    2
                                )
                            }}
                        </span>
                    </p>

                    <p class="mb-0">
                        <strong>Registrado:</strong><br>
                        {{ $book->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

            </div>

        </div>

        <div class="border rounded p-3 mt-4">
            <h3 class="h5 text-primary mb-3">
                Autores relacionados
            </h3>

            <div class="row g-3">

                @forelse ($book->authors as $author)
                    <div class="col-md-6 col-lg-4">

                        <div class="bg-light border rounded p-3">
                            <strong>
                                {{ $author->name }}
                            </strong>

                            <br>

                            <small class="text-secondary">
                                {{
                                    $author->nationality
                                    ?? 'Nacionalidad no registrada'
                                }}
                            </small>
                        </div>

                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-secondary mb-0">
                            Este libro no tiene autores relacionados.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>

        <div class="border rounded p-3 mt-4">
            <h3 class="h5 text-primary">
                Descripción del libro
            </h3>

            <p class="text-secondary mb-0">
                {{
                    $book->description
                    ?: 'Este libro no tiene descripción.'
                }}
            </p>
        </div>

        <div
            class="d-flex
                flex-column
                flex-sm-row
                justify-content-end
                gap-2
                mt-4"
        >
            <a
                href="{{ route('books.index') }}"
                class="btn btn-outline-secondary"
            >
                Regresar
            </a>

            <a
                href="{{ route('books.edit', $book) }}"
                class="btn btn-warning"
            >
                Editar libro
            </a>
        </div>

    </div>
</div>

@endsection