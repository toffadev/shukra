<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $categoryId ? 'Modifier' : 'Ajouter' }} un Kit</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('category')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajout kit</div>
                </li>
            </ul>
        </div>
        <!-- form-add-category -->
        <form class="tf-section-2 form-add-product" wire:submit.prevent="save">
            <div class="wg-box">
                <fieldset class="name">
                    <div class="body-title mb-10">Nom du kit <span class="tf-color-1">*</span></div>
                    <input wire:model="name" class="mb-10" type="text" placeholder="Entrez le nom du kit" tabindex="0" aria-required="true" required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
                <fieldset class="numero">
                    <div class="body-title mb-10">Numéro</div>
                    <input wire:model="numero" class="mb-10" type="number" placeholder="Entrez le numéro" >
                    @error('numero') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="price">
                    <div class="body-title mb-10">Prix</div>
                    <input wire:model="price" class="mb-10" type="number" placeholder="Entrez le prix">
                    @error('price') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
                <fieldset class="description">
                    <div class="body-title mb-10">Description <span class="tf-color-1">*</span></div>
                    <textarea id="default" wire:model.lazy="description" class="mb-10" placeholder="Description" tabindex="0" aria-required="true" required></textarea>
                    @error('description') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
            </div>
            <div class="wg-box">
                <fieldset class="autre">
                    <div class="body-title mb-10">Autre</div>
                    <input wire:model="autre" class="mb-10" type="text" placeholder="Autre information">
                    @error('autre') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
                <fieldset class="short">
                    <div class="body-title mb-10">Résumé</div>
                    <textarea wire:model="short" class="mb-10" placeholder="Résumé"></textarea>
                    @error('short') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
                @if(!$categoryId)
                <fieldset>
                    <div class="body-title mb-10">Télécharger les images <span class="tf-color-1">*</span> </div>
                    <div class="upload-image mb-16">

                        <div class="item up-load">
                            <label class="uploadfile" for="images">
                                @if (count($photos) > 0)
                                    @foreach ($photos as $photo)
                                        <div style="margin-bottom: 10px;">
                                            <p>Photo Preview:</p>
                                            <img src="{{ $photo->temporaryUrl() }}" style="max-width: 50px;">
                                        </div>
                                    @endforeach
                                @endif
                                <span class="icon">
                                    <i class="icon-upload-cloud"></i>
                                </span>
                                <span class="text-tiny">Télécharger votre image ou sélectionner <span class="tf-color">le clique ici</span></span>
                                <input type="file" id="images" multiple wire:model="photos">
                            </label>
                        </div>
                    </div>
                </fieldset>
                @endif

            </div>
            <div class="cols gap10 ">
                @if($categoryId)
                    <button class="tf-button" type="submit">Mettre à jour la catégorie</button>
                    <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
                @else
                    <button class="tf-button" type="submit">Ajouter la catégorie</button>
                @endif
            </div>
        </form>
        <!-- /form-add-category -->

        {{--<div class="flex justify-center mt-4">
            <button class="tf-button" type="submit">Ajouter la catégorie</button>
        </div>--}}

    </div>
    <script>
        tinymce.init({
            selector: 'textarea#default',
            setup: function(editor) {
                editor.on('change', function() {
                @this.set('description', editor.getContent());
                });
                var form = document.getElementById('categoryForm');
                if (form) {
                    form.addEventListener('submit', function(event) {
                        editor.save(); // Force la sauvegarde du contenu dans le textarea
                        setTimeout(function() {
                            form.submit(); // Soumettre le formulaire après un léger délai
                        }, 100);
                    });
                } else {
                    console.error('Form element with ID "categoryForm" not found.');
                }
            }
        });
    </script>

</div>
