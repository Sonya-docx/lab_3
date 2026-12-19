
@extends('layouts.app')

@section('title', 'Каталог — Книжковий простір')

@section('content')
    <section class="service-hero">
        <div>
            <p class="eyebrow">
                {{ $items->total() }} оголошень у каталозі
            </p>
            <h1 class="service-hero__title">
                Знайдіть книжку<br><em>для себе.</em>
            </h1>
        </div>

        <div class="service-hero__summary">
            <p>
                Обирайте книжки для обміну або оренди.
                У кожному оголошенні є опис, ціна та умови.
            </p>
            <strong>Обмін / оренда</strong>
        </div>
    </section>

    <div class="service-layout">
        <aside class="service-sidebar">
            <p class="service-sidebar__title">Розділи</p>

            <nav class="category-nav" aria-label="Категорії каталогу">
                <a
                    class="category-nav__item {{ $filters->category === null ? 'category-nav__item--active' : '' }}"
                    href="{{ route('catalog.index', array_filter([
                        'q' => $filters->q,
                        'operation' => $filters->operation,
                        'sort' => $filters->sort,
                        'per_page' => $filters->perPage,
                    ])) }}"                >
                    Усі книжки
                    <span>{{ $items->total() }}</span>
                </a>

                @foreach ($categories as $category)
                    <a
                        class="category-nav__item {{ $filters->category === $category->name ? 'category-nav__item--active' : '' }}"
                        href="{{ route('catalog.index', array_filter([
                            'q' => $filters->q,
                            'category' => $category->name,
                            'operation' => $filters->operation,
                            'sort' => $filters->sort,
                            'per_page' => $filters->perPage,
                        ])) }}"   >
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>

            <div class="service-sidebar__help">
                <strong>Маєте книжку, якою готові поділитися?</strong>
                <p>
                    Знайдіть нового читача, запропонувавши книжку
                    для обміну або оренди.
                </p>
                <a href="{{ route('catalog.index') }}">
                    Переглянути каталог →
                </a>
            </div>
        </aside>

        <section class="service-results" aria-label="Оголошення каталогу">

            <form class="catalog-filters" method="GET" action="{{ route('catalog.index') }}">
                <div class="book-search__row">
                    <label for="q">Пошук книжок</label>
                    <input
                        class="field__control"
                        type="text"
                        id="q"
                        name="q"
                        value="{{ $filters->q }}"
                        placeholder="Введіть назву або опис"
                    >
                </div>

                <div>
                    <label class="field" for="category">Категорія</label>
                    <select class="field__control" id="category" name="category">
                        <option value="">Усі категорії</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->name }}"
                                @selected($filters->category === $category->name)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field" for="operation">Операція</label>
                    <select class="field__control" id="operation" name="operation">
                        <option value="">Усі операції</option>
                        <option
                            value="Обмін або оренда"
                            @selected($filters->operation === 'Обмін або оренда')
                        >
                            Обмін або оренда
                        </option>
                    </select>
                </div>

                <div>
                    <label class="field" for="sort">Сортування</label>
                    <select class="field__control" id="sort" name="sort">
                        <option value="newest" @selected($filters->sort === 'newest')>
                            Спочатку новіші
                        </option>
                        <option value="price_asc" @selected($filters->sort === 'price_asc')>
                            Від дешевших
                        </option>
                        <option value="price_desc" @selected($filters->sort === 'price_desc')>
                            Від дорожчих
                        </option>
                    </select>
                </div>

                <div>
                    <label class="field" for="per_page">
                        Кількість книжок на сторінці
                    </label>

                    <select class="field__control" id="per_page" name="per_page">
                        <option value="9" @selected($filters->perPage === 9)>
                            9
                        </option>

                        <option value="12" @selected($filters->perPage === 12)>
                            12
                        </option>

                        <option value="24" @selected($filters->perPage === 24)>
                            24
                        </option>
                    </select>
                </div>

                <button class="button button--mustard" type="submit">Застосувати фільтри</button>

                <a href="{{ route('catalog.index') }}">
                    Скинути фільтри
                </a>
            </form>

            <div class="service-toolbar">
                <p>
                    Показано {{ $items->count() }} з {{ $items->total() }}
                </p>

                <div class="service-chips">
                    <span class="service-chip service-chip--active">
                        Усі оголошення
                    </span>
                </div>
            </div>

            <div class="service-catalog">
                @forelse ($items as $item)
                    <x-catalogcard :item="$item" />
                @empty
                    <p>За заданими параметрами оголошень не знайдено.</p>
                @endforelse
            </div>

            <div class="catalog-pagination">
                {{ $items->links('vendor.pagination.catalog') }}
            </div>

        </section>
    </div>
@endsection
