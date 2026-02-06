<div class="container mt-5">
    <h6 class="mb-4">Gérer les Photos pour {{ $blog->name }}</h6>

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
