<div>
    <!-- main-content-wrap -->
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Liste des Codes Promotionnels</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="#"><div class="text-tiny">Ecommerce</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Liste des Codes</div>
                </li>
            </ul>
        </div>

        <!-- codes-list -->
        <div class="wg-box">
            <div class="title-box">
                <i class="icon-ticket"></i>
                <div class="body-text">Gérez ici les codes promotionnels, vous pouvez les éditer, supprimer ou ajouter de nouveaux codes.</div>
            </div>
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <div class="show">
                        <div class="text-tiny">Afficher</div>
                        <div class="select">
                            <select wire:model.lazy="perPage" class="" id="perPage">
                                <option value="3">3</option>
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="20">20</option>
                            </select>
                        </div>
                        <div class="text-tiny">entrées</div>
                    </div>
                    <form class="form-search" wire:submit.prevent>
                        <fieldset class="name">
                            <input type="text" placeholder="Rechercher un code..." class="" wire:model.live="search" tabindex="2" aria-required="true">
                        </fieldset>
                    </form>
                </div>
                <a class="tf-button style-1 w208" href="{{route('addpromotion')}}" wire:navigate><i class="icon-plus"></i>Ajouter un nouveau</a>
            </div>

            <div class="wg-table table-product-list">
                <ul class="table-title flex gap20 mb-14">
                    <li><div class="body-title">Code de promotion</div></li>
                    <li><div class="body-title">Montant de réduction</div></li>
                    <li><div class="body-title">Pourcentage de réduction</div></li>
                    <li><div class="body-title">Date d'expiration</div></li>
                    <li><div class="body-title">Action</div></li>
                </ul>

                <ul class="flex flex-column">
                    @foreach ($codes as $code)
                        <li class="product-item gap14">
                            <div class="image no-bg">
                                <img src="{{ asset('storage/' . $code->image) }}" alt="">
                            </div>
                            <div class="flex items-center justify-between gap20 flex-grow">

                                    <div class="body-title-2">{{ $code->code }}</div>
                                    <div class="body-text">
                                        {{ $code->discount_amount ? $code->discount_amount . '€' : 'N/A' }}
                                    </div>
                                    <div class="body-text">
                                        {{ $code->discount_percentage ? $code->discount_percentage . '%' : 'N/A' }}
                                    </div>
                                    <div class="body-text">
                                        {{ $code->expires_at ? \Carbon\Carbon::parse($code->expires_at)->format('d/m/Y') : 'Pas de date d\'expiration' }}
                                    </div>

                                <div class="list-icon-function">
                                    <div class="item edit">
                                        <a href="{{ route('editpromotion', ['id' => $code->id]) }}"><i class="icon-edit-3"></i></a>
                                    </div>
                                    <div class="item trash">
                                        <i class="icon-trash-2" onclick="confirmDelete({{ $code->id }})"></i>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach

                </ul>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $codes->links('pagination::bootstrap-4') }}
            </div>
        </div>
        <!-- /codes-list -->

        @push('scripts')
            <script>
                function confirmDelete(codeId) {
                    Swal.fire({
                        title: 'Es-tu sûr ?',
                        text: 'Une fois supprimé, ce code promotionnel ne pourra pas être récupéré !',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui, supprimer!',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                                Livewire.dispatch('delete', { id: codeId });
                                Swal.fire(
                                    'Supprimé!',
                                    'Le code a été supprimé avec succès.',
                                    'success'
                                );
                            } else {
                                console.error('Livewire n\'est pas chargé ou la fonction dispatch n\'est pas disponible.');
                            }
                        }
                    });
                }
            </script>
        @endpush
    </div>
    <!-- /main-content-wrap -->
</div>
