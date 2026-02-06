<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $galleryId ? 'Modifier' : 'Ajouter' }} une image</h3>
            @if (session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('galleries')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajout image</div>
                </li>
            </ul>
        </div>
        {{--<form class="tf-section-2 form-add-product" wire:submit.prevent="save">
            <div class="wg-box">
                <fieldset class="name">
                    <div class="body-title mb-10">Nom de l'image  <span class="tf-color-1">*</span></div>
                    <input wire:model="name" class="mb-10" type="text" placeholder="Entrer le nom de votre image" tabindex="0" aria-required="true" required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
                <fieldset class="category">
                    <div class="body-title mb-10">Type <span class="tf-color-1">*</span></div>
                    <div class="select">
                        <select id="type" wire:model.live="type" required>
                            <option value="">Sélectionner un type</option>
                            <option value="image">Image</option>
                            <option value="video">Vidéo</option>
                            <option value="youtube">Lien youtube</option>
                        </select>
                    </div>
                </fieldset>
            </div>
            <div class="wg-box">
                <fieldset>
                    <div class="body-title mb-10">Upload Image</div>
                    <div class="upload-image mb-16">
                        <div class="item up-load">
                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview" style="max-width: 50%; height: auto;">
                            @elseif($existingImage)
                                <img src="{{ asset('storage/' . $existingImage) }}" alt="Existing Image" style="max-width: 50%; height: auto;">
                            @endif
                            @if ($type === 'image' && $image)
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview" style="max-width: 50%; height: auto;">
                            @elseif ($type === 'image' && $existingImage)
                                <img src="{{ asset('storage/' . $existingImage) }}" alt="Existing Image" style="max-width: 50%; height: auto;">
                            @elseif ($type === 'video' && $image)
                                <video controls style="max-width: 50%; height: auto;">
                                    <source src="{{ $image->temporaryUrl() }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @elseif ($type === 'video' && $existingImage)
                                <video controls style="max-width: 50%; height: auto;">
                                    <source src="{{ asset('storage/' . $existingImage) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @elseif ($type === 'youtube' && $image)
                                <iframe width="50%" height="auto" src="{{ $image }}" frameborder="0" allowfullscreen></iframe>
                            @endif

                                @if($type === 'image' || $type === 'video')
                                    <label class="uploadfile" for="image">
                                        <span class="icon">
                                            <i class="icon-upload-cloud"></i>
                                        </span>
                                        <span class="body-text">Déposez votre image ici ou sélectionnez <span class="tf-color">cliquez pour explorer</span></span>
                                        <input type="file" id="image" wire:model="image">
                                    </label>
                                    @error('image') <span class="error">{{ $message }}</span> @enderror
                                @elseif($type === 'youtube')
                                    <input type="url" id="image" wire:model="image" placeholder="Lien YouTube">
                                @endif
                        </div>
                    </div>
                </fieldset>
            </div>
            <div class="cols gap10">
                @if($galleryId)
                    <button class="tf-button" type="submit">Mettre à jour l'image</button>
                    <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
                @else
                    <button class="tf-button" type="submit">Ajouter l'image</button>
                @endif
            </div>
        </form>--}}
        <form class="tf-section-2 form-add-product" wire:submit="save">
            <div class="wg-box">
                <fieldset class="name">
                    <div class="body-title mb-10">Nom de l'image  <span class="tf-color-1">*</span></div>
                    <input wire:model="name" class="mb-10" type="text" placeholder="Entrer le nom de votre image" tabindex="0" aria-required="true" required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
                <fieldset class="category">
                    <div class="body-title mb-10">Type <span class="tf-color-1">*</span></div>
                    <div class="select">
                        <select id="type" wire:model.live="type" required>
                            <option value="">Sélectionner un type</option>
                            <option value="image">Image</option>
                            <option value="video">Vidéo</option>
                            <option value="youtube">Lien YouTube</option>
                        </select>
                    </div>
                    @error('type') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
            </div>
            <div class="wg-box" wire:key="upload-{{ $type }}">
                <fieldset >
                    @if($type === 'image' || $type === 'video')
                        <div class="body-title mb-10">Upload </div>
                        <div class="upload-image mb-16">
                            <div class="item up-load">

                                @if ($type === 'image' && $image)
                                    <img src="{{ $image->temporaryUrl() }}" alt="Preview" style="max-width: 50%; height: auto;">
                                @elseif ($type === 'image' && $existingImage)
                                    <img src="{{ asset('storage/' . $existingImage) }}" alt="Existing Image" style="max-width: 50%; height: auto;">
                                @elseif ($type === 'video' && $image)
                                    <video controls style="max-width: 50%; height: auto;">
                                        <source src="{{ $image->temporaryUrl() }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @elseif ($type === 'video' && $existingImage)
                                    <video controls style="max-width: 50%; height: auto;">
                                        <source src="{{ asset('storage/' . $existingImage) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>

                                @endif

                                <label class="uploadfile" for="image">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="body-text">Déposez votre {{ $type }} ici ou <span class="tf-color">cliquez pour explorer</span></span>
                                    <input type="file" id="image" wire:model="image" accept="{{ $type === 'image' ? 'image/*' : 'video/*' }}">
                                </label>


                            </div>
                        </div>
                    @elseif($type === 'youtube')
                        <div class="body-title mb-10">Upload {{ $type === 'youtube' ? 'Lien YouTube' : ucfirst($type) }}</div>
                        <input type="url" id="image" wire:model="image" placeholder="Entrez le lien YouTube" tabindex="0" aria-required="true" required>
                    @endif

                        @error('image') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
            </div>
            <div class="cols gap10">
                @if($galleryId)
                    <button class="tf-button" type="submit">Mettre à jour la gallerie</button>
                    <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
                @else
                    <button class="tf-button" type="submit">Ajouter la gallerie</button>
                @endif
            </div>
        </form>

    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('type-changed', (newType) => {
                console.log('Type changed to:', newType);
            });
        });
    </script>
</div>

