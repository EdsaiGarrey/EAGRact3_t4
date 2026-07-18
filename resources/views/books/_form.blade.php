@php
    $autoresSeleccionados = collect(
        old(
            'authors',
            isset($book)
                ? $book->authors->pluck('id')->all()
                : []
        )
    )->map(fn ($id) => (int) $id)->all();
@endphp

<div class="row">
    <div class="col-md-8 mb-3">
        <label for="title" class="form-label fw-semibold">
            Título
        </label>

        <input
            type="text"
            id="title"
            name="title"
            class="form-control"
            maxlength="180"
            value="{{ old('title', $book->title ?? '') }}"
            required
        >
    </div>

    <div class="col-md-4 mb-3">
        <label for="category_id" class="form-label fw-semibold">
            Categoría
        </label>

        <select
            id="category_id"
            name="category_id"
            class="form-select"
            required
        >
            <option value="">Selecciona una categoría</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(
                        old(
                            'category_id',
                            $book->category_id ?? ''
                        ) == $category->id
                    )
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="isbn" class="form-label fw-semibold">
            ISBN
        </label>

        <input
            type="text"
            id="isbn"
            name="isbn"
            class="form-control"
            minlength="10"
            maxlength="20"
            value="{{ old('isbn', $book->isbn ?? '') }}"
            required
        >
    </div>

    <div class="col-md-3 mb-3">
        <label for="publication_year" class="form-label fw-semibold">
            Año de publicación
        </label>

        <input
            type="number"
            id="publication_year"
            name="publication_year"
            class="form-control"
            min="1000"
            max="{{ date('Y') }}"
            value="{{ old(
                'publication_year',
                $book->publication_year ?? ''
            ) }}"
            required
        >
    </div>

    <div class="col-md-2 mb-3">
        <label for="stock" class="form-label fw-semibold">
            Stock
        </label>

        <input
            type="number"
            id="stock"
            name="stock"
            class="form-control"
            min="0"
            value="{{ old('stock', $book->stock ?? 0) }}"
            required
        >
    </div>

    <div class="col-md-3 mb-3">
        <label for="price" class="form-label fw-semibold">
            Precio
        </label>

        <input
            type="number"
            id="price"
            name="price"
            class="form-control"
            min="0"
            step="0.01"
            value="{{ old('price', $book->price ?? '') }}"
            required
        >
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">
        Descripción
    </label>

    <textarea
        id="description"
        name="description"
        class="form-control"
        rows="4"
        maxlength="2000"
    >{{ old('description', $book->description ?? '') }}</textarea>
</div>

<div class="mb-4">
    <label class="form-label fw-semibold">
        Autores
    </label>

    <p class="text-secondary small">
        Selecciona uno o varios autores.
    </p>

    <div class="row">
        @foreach ($authors as $author)
            <div class="col-md-6 col-lg-4 mb-2">
                <div class="form-check border rounded p-3">
                    <input
                        type="checkbox"
                        id="author_{{ $author->id }}"
                        name="authors[]"
                        value="{{ $author->id }}"
                        class="form-check-input"
                        @checked(
                            in_array(
                                $author->id,
                                $autoresSeleccionados,
                                true
                            )
                        )
                    >

                    <label
                        for="author_{{ $author->id }}"
                        class="form-check-label"
                    >
                        <strong>{{ $author->name }}</strong>

                        <br>

                        <small class="text-secondary">
                            {{ $author->nationality ?? 'Sin nacionalidad' }}
                        </small>
                    </label>
                </div>
            </div>
        @endforeach
    </div>
</div>