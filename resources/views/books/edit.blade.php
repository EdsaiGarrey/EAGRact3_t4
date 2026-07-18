@extends('layouts.app')

@section('title', 'Editar libro')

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
            Editar libro
        </h1>

        <p class="text-secondary mb-0">
            Modifica la información, categoría o autores.
        </p>
    </div>

    <span class="badge text-bg-warning fs-6">
        ID: {{ $book->id }}
    </span>
</div>

<div class="card shadow-sm">

    <div class="card-header bg-warning py-3">
        <h2 class="h5 mb-0">
            {{ $book->title }}
        </h2>
    </div>

    <div class="card-body p-4">

        <form
            action="{{ route('books.update', $book) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            @include('books._form')

            <div
                class="d-flex
                    flex-column
                    flex-sm-row
                    justify-content-end
                    gap-2"
            >
                <a
                    href="{{ route('books.index') }}"
                    class="btn btn-outline-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn btn-warning"
                >
                    Guardar cambios
                </button>
            </div>
        </form>

    </div>
</div>

@endsection