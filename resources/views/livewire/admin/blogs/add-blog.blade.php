<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $blogId ? 'Modifier' : 'Ajouter' }} un article de blog</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('blogs')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajout d'article</div>
                </li>
            </ul>
        </div>
        <!-- form-add-blog -->
        <form class="tf-section-2 form-add-blog" wire:submit.prevent="save" >
            <div class="wg-box">
                <fieldset class="title">
                    <div class="body-title mb-10">Titre du blog <span class="tf-color-1">*</span></div>
                    <input wire:model="title" class="mb-10" type="text" placeholder="Entrez le titre du blog" tabindex="0" aria-required="true" >
                    @error('title') <span class="error text-danger">{{ $message }}</span> @enderror
                </fieldset>


                <fieldset class="author">
                    <div class="body-title mb-10">Auteur <span class="tf-color-1">*</span></div>
                    <input wire:model="author" class="mb-10" type="text" placeholder="Entrez le nom de l'auteur" tabindex="0" aria-required="true" >
                    @error('author') <span class="error text-danger">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="content">
                    <div class="body-title mb-10">Contenu <span class="tf-color-1">*</span></div>
                    <textarea id="default" wire:model.lazy="content" class="mb-10" placeholder="Entrez le contenu du blog" tabindex="0" aria-required="true" ></textarea>
                    @error('content') <span class="error text-danger">{{ $message }}</span> @enderror
                </fieldset>
                @if(!$blogId)
                    <fieldset>
                        <div class="body-title mb-10">Images secondaire</div>
                        <div class="upload-image mb-16">

                            <div class="item up-load">
                                <label class="uploadfile" for="images">
                                    @if (count($photos) > 0)
                                            @foreach ($photos as $photo)
                                                <div style="margin-bottom: 10px;">
                                                    <p>Photo Preview:</p>
                                                    <img src="{{ $photo->temporaryUrl() }}" style="max-width: 200px;">
                                                </div>
                                            @endforeach
                                    @endif
                                <span class="icon">
                                    <i class="icon-upload-cloud"></i>
                                </span>
                                    <span class="body-text">Déposez votre image ici ou sélectionnez <span class="tf-color">cliquez pour explorer</span></span>
                                    <input type="file" id="images" multiple wire:model="photos">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                @endif
            </div>

            <div class="wg-box">
                <fieldset class="short">
                    <div class="body-title mb-10">Résumé</div>
                    <textarea wire:model="short" class="mb-10" placeholder="Résumé"></textarea>
                    @error('short') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="image">
                    <div class="body-title mb-10">Image principal</div>
                    <div class="upload-image mb-16">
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
                                <span class="text-tiny">Déposez votre image ici ou cliquez pour parcourir</span>
                                <input type="file" id="image" wire:model="image">
                            </label>
                        </div>
                    </div>
                    @error('image') <span class="error text-danger">{{ $message }}</span> @enderror
                </fieldset>
            </div>

            <div class="cols gap10 ">
                @if($blogId)
                    <button class="tf-button" type="submit">Mettre à jour le blog</button>
                    <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
                @else
                    <button class="tf-button" type="submit">Ajouter le blog</button>
                @endif
            </div>
        </form>
        <!-- /form-add-blog -->


        {{--<div class="flex justify-center mt-4">
            <button class="tf-button" type="submit">Ajouter la catégorie</button>
        </div>--}}

    </div>

        <script>
            tinymce.init({
                selector: 'textarea#default',
                setup: function(editor) {
                    editor.on('change', function() {
                    @this.set('content', editor.getContent());
                    });
                    var form = document.getElementById('blogForm');
                    if (form) {
                        form.addEventListener('submit', function(event) {
                            editor.save(); // Force la sauvegarde du contenu dans le textarea
                            setTimeout(function() {
                                form.submit(); // Soumettre le formulaire après un léger délai
                            }, 100);
                        });
                    } else {
                        console.error('Form element with ID "blogForm" not found.');
                    }
                }
            });
        </script>

</div>
