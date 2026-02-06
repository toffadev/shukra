<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3 class="mb-4">{{ $promotionalCodeId ? 'Modifier' : 'Ajouter' }} un Code Promotionnel</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{route('promotions')}}" wire:navigate><div class="text-tiny">Liste</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Ajout Code</div>
                </li>
            </ul>
        </div>

        <!-- form-add-promotional-code -->
        <form class="tf-section-2 form-add-product" wire:submit.prevent="save">
            <!-- Première section -->
            <div class="wg-box">
                <fieldset class="code">
                    <div class="body-title mb-10">Code <span class="tf-color-1">*</span></div>
                    <input wire:model="code" class="mb-10" type="text" placeholder="Entrez le code promotionnel" tabindex="0" aria-required="true" required>
                    @error('code') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="discount_amount">
                    <div class="body-title mb-10">Montant de réduction</div>
                    <input wire:model="discount_amount" class="mb-10" type="number" step="0.01" placeholder="Montant fixe de réduction">
                    @error('discount_amount') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="discount_percentage">
                    <div class="body-title mb-10">Pourcentage de réduction</div>
                    <input wire:model="discount_percentage" class="mb-10" type="number" step="0.01" placeholder="Pourcentage de réduction">
                    @error('discount_percentage') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
            </div>

            <!-- Deuxième section -->
            <div class="wg-box">
                <fieldset class="expires_at">
                    <div class="body-title mb-10">Date d'expiration</div>
                    <input wire:model="expires_at" class="mb-10" type="date" placeholder="Date d'expiration">
                    @error('expires_at') <span class="error">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="conditions">
                    <div class="body-title mb-10">Conditions d'utilisation</div>
                    <textarea id="default" wire:model.lazy="conditions" class="mb-10" placeholder="Conditions d'utilisation"></textarea>
                    @error('conditions') <span class="error">{{ $message }}</span> @enderror
                </fieldset>
            </div>

            <!-- Boutons -->
            <div class="cols gap10">
                @if($promotionalCodeId)
                    <button class="tf-button" type="submit">Mettre à jour le code promotionnel</button>
                    <button class="tf-button" type="button" wire:click="resetForm">Annuler</button>
                @else
                    <button class="tf-button" type="submit">Ajouter le code promotionnel</button>
                @endif
            </div>
        </form>
        <!-- /form-add-promotional-code -->
    </div>
    <script>
        tinymce.init({
            selector: 'textarea#default',
            setup: function(editor) {
                editor.on('change', function() {
                @this.set('conditions', editor.getContent());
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
