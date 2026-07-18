@extends('layouts.app')

@section('title', 'Registrar libro')

@section('content')

<div class="mb-4">
    <h1 class="h3 mb-1">
        Registrar libro
    </h1>

    <p class="text-secondary mb-0">
        Agrega un libro, su categoría y sus autores.
    </p>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white py-3">
        <h2 class="h5 mb-0">
            Información del libro
        </h2>
    </div>

    <div class="card-body p-4">
        <form
            action="{{ route('books.store') }}"
            method="POST"
        >
            @csrf

            @include('books._form')

            <div class="d-flex justify-content-end gap-2">
                <a
                    href="{{ route('books.index') }}"
                    class="btn btn-outline-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Guardar libro
                </button>
            </div>
        </form>
    </div>
</div>

@endsection