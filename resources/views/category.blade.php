<x-layout>
    <div class="container mt-5">
        <h3 class="mb-4 text-center">Esplora la Categoria</h3>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @if (isset($genres['data']))
                @foreach ($genres['data'] as $element)
                    <div class="col">
                        <div class="card h-100 shadow-sm hover-zoom">
                            <!-- Immagine dell'Anime -->
                            <img src="{{ $element['images']['jpg']['image_url'] }}" class="card-img-top"
                                alt="{{ $element['title'] }}" style="height: 350px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-truncate"
                                    title="{{ $element['title_english'] ?? $element['title'] }}">
                                    {{ $element['title_english'] ?? $element['title'] }}
                                </h5>
                                <div class="mt-auto">
                                    <a href="{{ route('anime', ['id' => $element['mal_id']]) }}"
                                        class="btn btn-primary w-100">
                                        Vedi Dettagli
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center">
                    <p class="alert alert-warning">Nessun anime trovato in questa categoria.</p>
                </div>
            @endif
        </div>
    </div>
</x-layout>
