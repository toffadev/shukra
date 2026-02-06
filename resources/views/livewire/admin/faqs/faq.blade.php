<div>
    <!-- main-content-wrap -->
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Liste des FAQs</h3>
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
                    <div class="text-tiny">Liste des FAQs</div>
                </li>
            </ul>
        </div>

        <!-- faq-list -->
        <div class="wg-box">
            <div class="title-box">
                <i class="icon-question-circle"></i>
                <div class="body-text">Gérez ici les FAQs, vous pouvez les éditer, supprimer ou ajouter de nouvelles FAQ.</div>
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
                            <input type="text" placeholder="Rechercher une question..." class="" wire:model.live="search" tabindex="2" aria-required="true">
                        </fieldset>
                    </form>
                </div>
                <a class="tf-button style-1 w208" href="{{route('addfaq')}}" wire:navigate><i class="icon-plus"></i>Ajouter une nouvelle FAQ</a>
            </div>

            <div class="wg-table table-product-list">
                <ul class="table-title flex gap20 mb-14">
                    <li><div class="body-title">Question</div></li>
                    <li><div class="body-title">Réponse</div></li>
                    <li><div class="body-title">Statut</div></li>
                    <li><div class="body-title">Action</div></li>
                </ul>

                <ul class="flex flex-column">
                    @foreach ($faqs as $faq)
                        <li class="product-item gap14">
                            <div class="flex items-center justify-between gap20 flex-grow">
                                <div class="body-title-2">{{ $faq->question }}</div>
                                <div class="body-text">{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 50, '...') }}</div>
                                <div class="body-text">
                                    {{ $faq->is_active ? 'Actif' : 'Inactif' }}
                                </div>

                                <div class="list-icon-function">
                                    <div class="item edit">
                                        <a href="{{ route('editfaq', ['id' => $faq->id]) }}"><i class="icon-edit-3"></i></a>
                                    </div>
                                    <div class="item trash">
                                        <i class="icon-trash-2" onclick="confirmDelete({{ $faq->id }})"></i>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $faqs->links('pagination::bootstrap-4') }}
            </div>
        </div>
        <!-- /faq-list -->

        @push('scripts')
            <script>
                function confirmDelete(faqId) {
                    Swal.fire({
                        title: 'Es-tu sûr ?',
                        text: 'Une fois supprimée, cette FAQ ne pourra pas être récupérée !',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui, supprimer!',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                                Livewire.dispatch('delete', { id: faqId });
                                Swal.fire(
                                    'Supprimé!',
                                    'La FAQ a été supprimée avec succès.',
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
