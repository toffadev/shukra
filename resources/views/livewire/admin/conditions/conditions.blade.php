<div>
    <!-- main-content-wrap -->
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Liste des conditions</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="index.html"><div class="text-tiny">Dashboard</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="#"><div class="text-tiny">Support</div></a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Liste des conditions</div>
                </li>
            </ul>
        </div>

        <!-- faq-list -->
        <div class="wg-box">
            <div class="title-box">
                <i class="icon-question-circle"></i>
                <div class="body-text">Gérez ici les Conditions, vous pouvez éditer, supprimer ou ajouter une condition s'il en a pas.</div>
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
                            <input type="text" placeholder="Rechercher une condition..." class="" wire:model.live="search" tabindex="2" aria-required="true">
                        </fieldset>
                    </form>
                </div>
                <a class="tf-button style-1 w208" href="{{route('addcondition')}}" wire:navigate><i class="icon-plus"></i>Ajouter une condition </a>
            </div>

            <div class="wg-table table-product-list">
                <ul class="table-title flex gap20 mb-14">
                    <li><div class="body-title">contenu de la condition</div></li>
                    <li><div class="body-title">Statut</div></li>
                    <li><div class="body-title">Action</div></li>
                </ul>

                <ul class="flex flex-column">
                    @foreach ($conditions as $condition)
                        <li class="product-item gap14">
                            <div class="flex items-center justify-between gap20 flex-grow">
                                <div class="body-title-2">{{ $condition->contenu }}</div>
                                <div class="body-text">{{ \Illuminate\Support\Str::limit(strip_tags($condition->contenu), 50, '...') }}</div>
                                <div class="list-icon-function">
                                    <div class="item edit">
                                        <a href="{{ route('editcondition', ['id' => $condition->id]) }}"><i class="icon-edit-3"></i></a>
                                    </div>
                                    <div class="item trash">
                                        <i class="icon-trash-2" onclick="confirmDelete({{ $condition->id }})"></i>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $conditions->links('pagination::bootstrap-4') }}
            </div>
        </div>
        <!-- /faq-list -->

        @push('scripts')
            <script>
                function confirmDelete(conditionId) {
                    Swal.fire({
                        title: 'Es-tu sûr ?',
                        text: 'Une fois supprimée, cette Condition ne pourra pas être récupérée !',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui, supprimer!',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                                Livewire.dispatch('delete', { id: conditionId });
                                Swal.fire(
                                    'Supprimé!',
                                    'La condition a été supprimée avec succès.',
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
