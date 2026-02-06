<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $productId ? 'Modifier' : 'Ajouter' }} un Produit</h3>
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
                    <a href="{{route('products')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajouter produit</div>
                </li>
            </ul>
        </div>
    <form class="tf-section-2 form-add-product" wire:submit.prevent="save">
        <div class="wg-box">
            <fieldset class="name">
                <div class="body-title mb-10">Nom du produit <span class="tf-color-1">*</span></div>
                <input wire:model="name" class="mb-10" type="text" placeholder="Entrer le nom de votre produit" tabindex="0" aria-required="true" required>
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </fieldset>
            <fieldset class="numero">
                <div class="body-title mb-10">Numero</div>
                <input wire:model="numero" class="mb-10" type="number" placeholder="Entrer le numéro">
                @error('numero') <span class="error">{{ $message }}</span> @enderror
            </fieldset>

            <fieldset class="description">
                <div class="body-title mb-10">Description <span class="tf-color-1">*</span></div>
                <textarea id="default" wire:model.lazy="description" class="mb-10" placeholder="Description" tabindex="0" aria-required="true" required></textarea>
                @error('description') <span class="error">{{ $message }}</span> @enderror
            </fieldset>
        </div>
        <div class="wg-box">
            <fieldset class="category">
                <div class="body-title mb-10">Categorie <span class="tf-color-1">*</span></div>
                <div class="select">
                    <select id="category" wire:model="categoryId" required>
                        <option value="">Sélectionner une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </fieldset>
            <fieldset class="autre">
                <div class="body-title mb-10">Autre information</div>
                <input wire:model="autre" class="mb-10" type="text" placeholder="Other information">
                @error('autre') <span class="error">{{ $message }}</span> @enderror
            </fieldset>

            <fieldset>
                <div class="body-title mb-10">Upload Image</div>
                <div class="upload-image mb-16">
                    <div class="item up-load">
                        @if ($image)
                            <img src="{{ $image->temporaryUrl() }}" alt="Preview" style="max-width: 50%; height: auto;">
                        @elseif($existingImage)
                            <img src="{{ asset('storage/' . $existingImage) }}" alt="Existing Image" style="max-width: 50%; height: auto;">
                        @endif
                        <label class="uploadfile" for="image">
                                <span class="icon">
                                    <i class="icon-upload-cloud"></i>
                                </span>
                            <span class="body-text">Déposez votre image ici ou sélectionnez <span class="tf-color">cliquez pour explorer</span></span>
                            <input type="file" id="image" wire:model="image">
                        </label>
                    </div>
                </div>
                @error('image') <span class="error">{{ $message }}</span> @enderror
            </fieldset>
            <!-- Hidden field for category_id -->
            <input type="hidden" wire:model="category_id" value="{{--{{ $category_id }}--}}">
        </div>
        <div class="cols gap10">
            @if($productId)
                <button class="tf-button" type="submit">Mettre à jour le produit</button>
                <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
            @else
                <button class="tf-button" type="submit">Ajouter le produit</button>
            @endif
        </div>
    </form>

    </div>

    <script>
        tinymce.init({
            selector: 'textarea#default',
            setup: function(editor) {
                editor.on('change', function() {
                @this.set('description', editor.getContent());
                });
                var form = document.getElementById('productForm');
                if (form) {
                    form.addEventListener('submit', function(event) {
                        editor.save(); // Force la sauvegarde du contenu dans le textarea
                        setTimeout(function() {
                            form.submit(); // Soumettre le formulaire après un léger délai
                        }, 100);
                    });
                } else {
                    console.error('Form element with ID "productForm" not found.');
                }
            }
        });
    </script>

</div>

