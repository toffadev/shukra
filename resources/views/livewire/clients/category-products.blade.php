<div>
    @if(count($products) > 0)
        <ul class="list-group">
            @foreach($products as $product)
                <li class="list-group-item d-flex align-items-center">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="me-3" width="50" height="50">
                    <span>{{ $product->name }}</span>
                </li>
            @endforeach
        </ul>
    @else
        <p>Aucun produit disponible pour cette catégorie.</p>
    @endif
</div>

