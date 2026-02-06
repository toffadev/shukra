<div class="container-fluid">
    <h2 class="text-center mb-4">Nos partenaires</h2>
    <div class="row">
        <div class="brand-slider py-4">
            @foreach ($partnerships->take(6) as $index => $partnership)
            <div class="brand-item col">
                @if($partnership->image && file_exists(public_path('storage/' .$partnership->image)))
                    <img src="{{asset('storage/'.$partnership->image)}}" alt="{{$partnership->image}}" >
                @else
                    <img src="{{asset('clients/assets/images/brands/brand-1.png')}}" alt="Image">
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
