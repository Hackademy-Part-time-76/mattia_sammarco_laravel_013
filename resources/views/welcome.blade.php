<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card border-0 shadow-lg overflow-hidden">

                    <div class="position-relative">
                        <img src="https://picsum.photos/200/300" class="card-img-top"
                            style="height: 350px; object-fit: cover;" alt="descrizione">
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-dark bg-opacity-50 text-white">
                            <h2 class="h4 mb-0">Esplora il Catalogo</h2>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="h5 fw-bold mb-0 text-secondary text-uppercase tracking-wider">Categorie</h3>
                            <a href="/api/prodotti" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                Tutti i prodotti
                            </a>
                        </div>

                        <!-- Lista Categorie -->
                        <div class="list-group list-group-flush border-top">
                            @foreach ($genres['data'] as $genre)
                                <a href="{{ route('category', ['id' => $genre['mal_id']]) }}"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 border-bottom">
                                    <span class="fw-medium text-dark">{{ $genre['name'] }}</span>
                                    <i class="bi bi-chevron-right text-muted small">→</i>
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-layout>
