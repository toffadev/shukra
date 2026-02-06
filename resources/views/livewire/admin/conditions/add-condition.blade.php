<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $conditionId ? 'Modifier' : 'Ajouter' }} une Condition</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('conditions')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajout Condition</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">
            @if ($message = session('success'))
                <div class="alert alert-success">
                    {{ $message }}
                </div>
            @endif

            <!-- Formulaire d'ajout/modification FAQ -->
            <form class=" form-add-condition" wire:submit.prevent="save">
                <!-- Première section -->
                <fieldset class="contenu">
                    <div class="body-title mb-10">Contenu des conditions <span class="tf-color-1">*</span></div>
                    <textarea id="default" wire:model.lazy="contenu" class="mb-10" placeholder="Saisissez le contenu de la condition"></textarea>
                    @error('contenu') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <!-- Boutons -->
                <div class="cols gap10 text-center">
                    @if($conditionId)
                        <button class="tf-button" type="submit">Mettre à jour la condition</button>
                        <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
                    @else
                        <button class="tf-button" type="submit">Ajouter la condition</button>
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
                @this.set('contenu', editor.getContent());
                });
            }
        });
    </script>
</div>
