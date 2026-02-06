<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $partnershipId ? 'Modifier' : 'Ajouter' }} un partenaire</h3>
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
                    <div class="text-tiny">Ajout partenaire</div>
                </li>
            </ul>
        </div>
        <!-- form-add-partnership -->
        <div class="wg-box">
            <form class="form-new-product form-style-1" wire:submit.prevent="save">

                <!-- Nom du partenariat -->
                <fieldset class="name">
                    <div class="body-title">Nom du partenariat <span class="tf-color-1">*</span></div>
                    <input wire:model="name" class="flex-grow" type="text" placeholder="Nom du partenariat" tabindex="0" aria-required="true" required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Description -->
                <fieldset class="description">
                    <div class="body-title">Description <span class="tf-color-1">*</span></div>
                    <textarea id="default" wire:model.lazy="description" class="flex-grow" placeholder="Description" tabindex="0" aria-required="true" required></textarea>
                    @error('description') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Lien -->
                <fieldset class="link">
                    <div class="body-title">Lien</div>
                    <input wire:model="link" class="flex-grow" type="text" placeholder="Entrez le lien">
                    @error('link') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Informations de contact -->
                <fieldset class="contact-info">
                    <div class="body-title">Informations de contact</div>
                    <input wire:model="contact_info" class="flex-grow" type="text" placeholder="Entrez les informations de contact">
                    @error('contact_info') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Téléchargement de l'image -->

                    <fieldset>
                        <div class="body-title">Télécharger une image <span class="tf-color-1">*</span></div>
                        <div class="upload-image flex-grow">
                            <div class="item up-load">
                                <label class="uploadfile" for="image">
                                    @if ($image)
                                        <img src="{{ $image->temporaryUrl() }}" alt="Preview" style="max-width: 100%; height: auto;">
                                    @elseif($existingImage)
                                        <img src="{{ asset('storage/' . $existingImage) }}" alt="Existing Image" style="max-width: 100%; height: auto;">
                                    @endif
                            <span class="icon">
                                <i class="icon-upload-cloud"></i>
                            </span>
                                    <span class="body-text">Déposez votre image ici ou sélectionnez <span class="tf-color">cliquez pour explorer</span></span>
                                    <input type="file" id="image" wire:model="image">
                                </label>
                                @error('image') <span class="error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </fieldset>


                <!-- Boutons d'action -->
                <div class="bot">
                    <div></div>
                    @if($partnershipId)
                        <button class="tf-button w208" type="submit">Mettre à jour le partenariat</button>
                        <button class="tf-button w208" type="button" wire:click="resetForm">Annuler</button>
                    @else
                        <button class="tf-button w208" type="submit">Ajouter le partenariat</button>
                    @endif
                </div>

            </form>
        </div>
        <!-- /form-add-partnership -->

    </div>

    <script>
        tinymce.init({
            selector: 'textarea#default',
            setup: function(editor) {
                editor.on('change', function() {
                @this.set('description', editor.getContent());
                });
                var form = document.getElementById('partnershipForm');
                if (form) {
                    form.addEventListener('submit', function(event) {
                        editor.save(); // Force la sauvegarde du contenu dans le textarea
                        setTimeout(function() {
                            form.submit(); // Soumettre le formulaire après un léger délai
                        }, 100);
                    });
                } else {
                    console.error('Form element with ID "partnershipForm" not found.');
                }
            }
        });
    </script>

</div>
