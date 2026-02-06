{{--<div>
    @if(count($cards) > 0)
    <div class="row row-cols-1 row-cols-md-4 g-4">
        @foreach($cards as $card)
            <div class="col">
                <div class="card h-100">
                    <img src="{{ $card['image'] }}" class="card-img-top" alt="{{ $card['alt'] }}" />
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $card['title'] }}</h5>
                        <div class="d-flex {{ $card['route_list'] && !$card['route_add'] ? 'justify-content-center' : 'justify-content-between' }}">
                            @if($card['route_list'])
                                <a href="{{ route($card['route_list']) }}" wire:navigate class="btn btn-primary {{ !$card['route_add'] ? 'btn-lg' : '' }}">Liste</a>
                            @endif
                            @if($card['route_add'])
                                <a href="{{ route($card['route_add']) }}" wire:navigate class="btn btn-secondary {{ !$card['route_list'] ? 'btn-lg' : '' }}">Ajouter</a>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer">
                        <small class="text-muted">Dernière mise à jour il y a 3 minutes</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @else
        <div class="alert alert-warning">
            Aucun service trouvé pour "{{ $search }}".
        </div>
    @endif
</div>--}}

<div>
    <style>
        .card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease-in-out;
        }
        .card-footer {
            font-size: 0.875rem;
            font-weight: bold;
        }

    </style>
    {{--@if(count($cards) > 0)
        <div class="row row-cols-1 row-cols-md-4 g-4">
            @foreach($cards as $card)
                <div class="col">
                    <a href="{{ route($card['route_list']) }}" wire:navigate class="text-decoration-none">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $card['title'] }}</h5>
                                <p class="card-text">{{ $card['count'] }} enregistrements</p>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">Cliquez pour voir les détails</small>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            Aucun service trouvé pour "{{ $search }}".
        </div>
    @endif--}}
    {{--@if(count($cards) > 0)
        <div class="row row-cols-1 row-cols-md-4 g-4">
            @foreach($cards as $card)
                <div class="col">
                    <a href="{{ route($card['route_list']) }}" wire:navigate class="text-decoration-none">
                        <div class="card h-100 shadow-lg border-0 rounded-3">
                            <div class="card-body text-center py-4">
                                <!-- Icône dynamique selon le type de carte -->
                                <div class="mb-3">
                                    @if($card['title'] == 'Produit')
                                        <i class="bi bi-box-seam fs-1 text-primary"></i> <!-- Icône pour Produit -->
                                    @elseif($card['title'] == 'Kit')
                                        <i class="bi bi-tools fs-1 text-success"></i> <!-- Icône pour Kit -->
                                    @elseif($card['title'] == 'Commande')
                                        <i class="bi bi-clipboard-check fs-1 text-danger"></i> <!-- Icône pour Commande -->
                                    @else
                                        <i class="bi bi-folder fs-1 text-warning"></i> <!-- Icône par défaut -->
                                    @endif
                                </div>
                                <h5 class="card-title fw-bold text-dark">{{ $card['title'] }}</h5>
                                <p class="card-text fs-6">{{ $card['count'] }} enregistrements</p>
                            </div>
                            <div class="card-footer bg-light text-center">
                                <span class="badge bg-primary">Voir les détails</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            Aucun service trouvé pour "{{ $search }}".
        </div>
    @endif--}}

    @if(count($cards) > 0)
        <div class="row row-cols-1 row-cols-md-4 g-4">
            @foreach($cards as $card)
                <div class="col">
                    <a href="{{ route($card['route_list']) }}" wire:navigate class="text-decoration-none">
                        <div class="card h-100 shadow-lg border-0 rounded-3">
                            <div class="card-body text-center py-4">
                                <!-- Icône dynamique selon le type de carte -->
                                <div class="mb-3">
                                    <i class="bi {{ $card['icon'] }} fs-1 text-primary"></i> <!-- Affichage de l'icône -->
                                </div>
                                <h5 class="card-title fw-bold text-dark">{{ $card['title'] }}</h5>
                                <p class="card-text fs-6">{{ $card['count'] }} enregistrements</p>
                            </div>
                            <div class="card-footer bg-light text-center">
                                <span class="badge bg-primary">Voir les détails</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            Aucun service trouvé pour "{{ $search }}".
        </div>
    @endif



</div>

