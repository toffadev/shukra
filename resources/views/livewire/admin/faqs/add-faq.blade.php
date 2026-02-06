<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $faqId ? 'Modifier' : 'Ajouter' }} une FAQ</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('faqs')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajout FAQ</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">

            <!-- Formulaire d'ajout/modification FAQ -->
            <form class=" form-add-faq" wire:submit.prevent="save">
                <!-- Première section -->

                    <fieldset class="question">
                        <div class="body-title mb-10">Question <span class="tf-color-1">*</span></div>
                        <input wire:model="question" class="mb-10" type="text" placeholder="Entrez la question de la FAQ" tabindex="0" aria-required="true" required>
                        @error('question') <span class="error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="answer">
                        <div class="body-title mb-10">Réponse <span class="tf-color-1">*</span></div>
                        <textarea id="default" wire:model.lazy="answer" class="mb-10" placeholder="Entrez la réponse de la FAQ"></textarea>
                        @error('answer') <span class="error">{{ $message }}</span> @enderror
                    </fieldset>

                    <fieldset class="mb-4 is_active">
                        <div class="body-title mb-10">Statut</div>
                        <label>
                            <input wire:model="is_active" type="checkbox" checked="checked">
                            Activer la FAQ
                        </label>
                    </fieldset>
                <!-- Boutons -->
                <div class="cols gap10 text-center">
                    @if($faqId)
                        <button class="tf-button" type="submit">Mettre à jour la FAQ</button>
                        <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
                    @else
                        <button class="tf-button" type="submit">Ajouter la FAQ</button>
                    @endif
                </div>
            </form>
            <!-- /form-add-faq -->
        </div>
    </div>

    <!-- TinyMCE script pour la gestion de la réponse -->
    <script>
        tinymce.init({
            selector: 'textarea#default',
            setup: function(editor) {
                editor.on('change', function() {
                @this.set('answer', editor.getContent());
                });
            }
        });
    </script>
</div>
