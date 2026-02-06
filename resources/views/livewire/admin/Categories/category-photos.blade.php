<div class="container mt-5">
    <div class="flex items-center justify-between gap10 flex-wrap">
        <div class="wg-filter flex-grow">
            Gérer les Photos pour <h6 class="mb-4"> {{ $category->name }}</h6>
        </div>
        <a class="tf-button style-1 w108" href="{{route('category')}}" wire:navigate>Liste des kits</a>

    </div>


    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Affichage des photos existantes -->
    <div class="row g-4">
        @foreach ($existingPhotos as $photo)
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <img src="{{ asset('storage/' . $photo->photo) }}" alt="Photo" class="card-img-top" style="object-fit: cover; height: 200px;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $photo->name }}</h5>
                        <button wire:click="deletePhoto({{ $photo->id }})" class="btn btn-danger">Supprimer</button>
                    </div>
                </div>
            </div>
        @endforeach
        {{--Pour afficher uniquement la dernière photo de la collection, utilisez la méthode last() sur la collection :
            @if($existingPhotos->isNotEmpty())
                @php
                    $lastPhoto = $existingPhotos->last();
                @endphp
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <img src="{{ asset('storage/' . $lastPhoto->photo) }}" alt="Photo" class="card-img-top" style="object-fit: cover; height: 200px;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $lastPhoto->name }}</h5>
                            <button wire:click="deletePhoto({{ $lastPhoto->id }})" class="btn btn-danger">Supprimer</button>
                        </div>
                    </div>
                </div>
            @endif
            2. Afficher la 2ème photo de la liste :
            Pour afficher la 2ème photo, utilisez l'indice de la collection :
            @if($existingPhotos->count() > 1)
                @php
                    $secondPhoto = $existingPhotos[1];
                @endphp
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <img src="{{ asset('storage/' . $secondPhoto->photo) }}" alt="Photo" class="card-img-top" style="object-fit: cover; height: 200px;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $secondPhoto->name }}</h5>
                            <button wire:click="deletePhoto({{ $secondPhoto->id }})" class="btn btn-danger">Supprimer</button>
                        </div>
                    </div>
                </div>
            @endif
            3. Afficher une photo spécifique parmi les 3 premières :
            Pour afficher une photo parmi les 3 premières, utilisez la méthode take() et accédez à l'indice désiré :
            @php
                $photosSubset = $existingPhotos->take(3);
            @endphp

            @if($photosSubset->isNotEmpty())
                @php
                    $photoToShow = $photosSubset[0]; // Remplacez 0 par l'indice souhaité (0 pour la première, 1 pour la deuxième, etc.)
                @endphp
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <img src="{{ asset('storage/' . $photoToShow->photo) }}" alt="Photo" class="card-img-top" style="object-fit: cover; height: 200px;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $photoToShow->name }}</h5>
                            <button wire:click="deletePhoto({{ $photoToShow->id }})" class="btn btn-danger">Supprimer</button>
                        </div>
                    </div>
                </div>
                @php
                    $randomPhoto = $existingPhotos->random();
                    // Assurez-vous que la collection n'est pas vide avant de tenter de récupérer une photo aléatoire
                    $randomPhoto = $existingPhotos->isNotEmpty() ? $existingPhotos->random() : null;
                @endphp

                @if($randomPhoto)
                    <div class="col-md-3">
                        <div class="card shadow-sm">
                            <img src="{{ asset('storage/' . $randomPhoto->photo) }}" alt="Photo" class="card-img-top" style="object-fit: cover; height: 200px;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $randomPhoto->name }}</h5>
                                <button wire:click="deletePhoto({{ $randomPhoto->id }})" class="btn btn-danger">Supprimer</button>
                            </div>
                        </div>
                    </div>
                @endif

            @endif--}}
    </div>

    <!-- Formulaire d'ajout de photos -->
    <div class="mt-4">
        <form wire:submit.prevent="addPhotos">
            <div class="mb-3">
                <label for="photos" class="form-label">Ajouter des photos</label>
                <input type="file" id="photos" multiple wire:model="photos" class="form-control">
                @error('photos.*')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>
</div>
