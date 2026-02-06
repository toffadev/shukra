<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $testimonialId ? 'Modifier' : 'Ajouter' }} un témoignage</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('testimonials')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajout d'un témoignage</div>
                </li>
            </ul>
        </div>
        <!-- form-add-testimonial -->
        <div class="wg-box">
            <form id="testimonialForm" class="form-new-product form-style-1" wire:submit.prevent="save">

                <!-- Auteur -->
                <fieldset class="author">
                    <div class="body-title">Auteur <span class="tf-color-1">*</span></div>
                    <input wire:model="author" class="flex-grow" type="text" placeholder="Entrez le nom de l'auteur" tabindex="0" aria-required="true" >
                    @error('author') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Bénéficiaire -->
                <fieldset class="beneficiary">
                    <div class="body-title">Bénéficiaire</div>
                    <input wire:model="beneficiary" class="flex-grow" type="text" placeholder="Entrez le nom du bénéficiaire">
                    @error('beneficiary') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Résumé -->
                <fieldset class="short">
                    <div class="body-title">Résumé <span class="tf-color-1">*</span></div>
                    <textarea wire:model="short" class="flex-grow" placeholder="Résumé" tabindex="0" aria-required="true" ></textarea>
                    @error('short') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Contenu -->
                <fieldset class="content">
                    <div class="body-title">Contenu</div>
                    <textarea id="default" wire:model.lazy="content" class="flex-grow" placeholder="Contenu"></textarea>
                    @error('content') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Téléchargement de l'image -->

                    <fieldset>
                        <div class="body-title">Télécharger une image <span class="tf-color-1">*</span></div>
                        <div class="upload-image flex-grow">
                            <div class="item up-load">
                                <label class="uploadfile" for="image">
                                    @if ($image)
                                        <img src="{{ $image->temporaryUrl() }}" alt="Preview" style="max-width: 50%; height: auto;">
                                    @elseif($existingImage)
                                        <img src="{{ asset('storage/' . $existingImage) }}" alt="Existing Image" style="max-width: 100%; height: auto;">
                                    @endif
                            <span class="icon">
                                <i class="icon-upload-cloud"></i>
                            </span>
                                    <span class="body-text">Déposez votre image ici ou sélectionnez <span class="tf-color">cliquez pour explorer</span></span>
                                    <input type="file" id="image" wire:model="image">
                                </label>
                            </div>
                            @error('image') <span class="error">{{ $message }}</span> @enderror
                        </div>
                    </fieldset>


                <!-- Boutons d'action -->
                <div class="bot">
                    <div></div>
                    @if($testimonialId)
                        <button class="tf-button w208" type="submit">Mettre à jour le témoignage</button>
                        <button class="tf-button w208" type="button" wire:click="resetForm">Annuler</button>
                    @else
                        <button class="tf-button w208" type="submit">Ajouter le témoignage</button>
                    @endif
                </div>

            </form>
        </div>
        <!-- /form-add-testimonial -->

        <!-- /form-add-testimonial -->

    </div>
    <script>
        tinymce.init({
            selector: 'textarea#default',
            setup: function(editor) {
                editor.on('change', function() {
                @this.set('content', editor.getContent());
                });
            }
        });
    </script>

</div>
