
@extends('layouts.app')

@section('title', 'Article')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/article.css') }}">
@endpush

@section('content')

<div class="article-page">
    <div class="article-container">

        <header class="article-header">
            <div>
                <span class="article-label">CAT KNOWLEDGE</span>
                <h1>Cat Encyclopedia</h1>
                <p>
                    Explore different cat breeds and discover
                    their unique characteristics.
                </p>
            </div>

            <div class="article-total">
                <span>Total Breeds</span>
                <strong>{{ count($breeds) }}</strong>
            </div>
        </header>

        <section class="article-search">
            <div class="search-wrapper">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="11" cy="11" r="7"
                        stroke="currentColor" stroke-width="2"/>
                    <path d="m16 16 4 4"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round"/>
                </svg>

                <input
                    type="text"
                    id="breedSearch"
                    placeholder="Search cat breeds..."
                    autocomplete="off"
                >
            </div>

            <span id="searchCount">
                Showing {{ count($breeds) }} breeds
            </span>
        </section>

        <section class="breed-section">
            <div class="breed-grid" id="breedGrid">

                @forelse ($breeds as $breed)

                    <article
                        class="breed-card"
                        data-search="{{ strtolower(($breed['name'] ?? '') . ' ' . ($breed['origin'] ?? '') . ' ' . ($breed['temperament'] ?? '')) }}"
                    >

                        <div class="breed-image">

                            @if (!empty($breed['image']['url']))
                                <img
                                    src="{{ $breed['image']['url'] }}"
                                    alt="{{ $breed['name'] }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="image-placeholder">
                                    <span>No Image Available</span>
                                </div>
                            @endif

                            @if (!empty($breed['origin']))
                                <span class="breed-origin">
                                    {{ $breed['origin'] }}
                                </span>
                            @endif

                        </div>

                        <div class="breed-content">

                            <h2>{{ $breed['name'] }}</h2>

                            <p class="breed-description">
                                {{ \Illuminate\Support\Str::limit($breed['description'] ?? 'No description available.', 130) }}
                            </p>

                            <div class="breed-meta">

                                <div>
                                    <span>Lifespan</span>
                                    <strong>
                                        {{ $breed['life_span'] ?? 'Unknown' }}
                                        years
                                    </strong>
                                </div>

                                <div>
                                    <span>Weight</span>
                                    <strong>
                                        {{ $breed['weight']['metric'] ?? 'Unknown' }}
                                        kg
                                    </strong>
                                </div>

                            </div>

                            @if (!empty($breed['temperament']))
                                <div class="breed-temperament">
                                    <span>Temperament</span>
                                    <p>{{ $breed['temperament'] }}</p>
                                </div>
                            @endif

                            @if (auth()->user()->hasAnyRole(['admin', 'pengguna']))
                                <a
                                    href="{{ route('pengguna.cat-api.breed', $breed['id']) }}"
                                    class="breed-link"
                                >
                                    Explore Breed
                                    <span>&rarr;</span>
                                </a>
                            @endif

                        </div>

                    </article>

                @empty

                    <div class="article-empty">
                        <h2>No breeds available</h2>
                        <p>Unable to load cat breed information.</p>
                    </div>

                @endforelse

            </div>

            <div class="search-empty" id="searchEmpty" hidden>
                <h2>No breeds found</h2>
                <p>Try searching with another breed name.</p>
            </div>

        </section>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('breedSearch');
    const breedCards = document.querySelectorAll('.breed-card');
    const searchCount = document.getElementById('searchCount');
    const searchEmpty = document.getElementById('searchEmpty');

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        breedCards.forEach(function (card) {

            const breedName = card.dataset.search;

            const matched = breedName.includes(keyword);

            card.hidden = !matched;

            if (matched) {
                visibleCount++;
            }

        });

        searchCount.textContent =
            `Showing ${visibleCount} of ${breedCards.length} breeds`;

        searchEmpty.hidden = visibleCount !== 0;

    });

});
</script>

@endsection
