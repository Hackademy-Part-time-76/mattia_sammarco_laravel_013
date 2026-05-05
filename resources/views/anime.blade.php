<x-layout>
    <div class="container mt-5">
        <h3>Dettaglio Anime</h3>
        <ul class="list-group list-group-flush">
            @if (isset($anime['data']) && is_array($anime['data']))
                    <li class="list-group-item">
                        <a href="#">
                            {{ $element['title'] ?? 'Titolo non disponibile' }}
                        </a>
                    </li>
            @else
                <li class="list-group-item">Nessun anime trovato.</li>
            @endif
        </ul>

    </div>
</x-layout>
