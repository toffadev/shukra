
<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Liste des donateurs</h3>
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
                <div class="text-tiny">Product List</div>
            </li>
        </ul>
    </div>
    <!-- product-list -->
    <div class="wg-box">
        <div class="title-box">
            <i class="icon-coffee"></i>
            <div class="body-text">Tip search by Product ID: Each product is provided with a unique ID, which you can rely on to find the exact product you need.</div>
        </div>
        <div class="flex items-center justify-between gap10 flex-wrap">
            <div class="wg-filter flex-grow">
                <div class="show">
                    <div class="text-tiny">Showing</div>
                    <div class="select">
                        <div class="select">
                            <select wire:model.lazy="perPage" class="" id="perPage">
                                <option value="3">3</option>
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="20">20</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-tiny">entries</div>
                </div>
                <form class="form-search">
                    <fieldset class="name">
                        <input type="text" placeholder="Search here..." class="" name="name" tabindex="2" value="" aria-required="true" required="">
                    </fieldset>
                    <div class="button-submit">
                        <button class="" type="submit"><i class="icon-search"></i></button>
                    </div>
                </form>
            </div>
            <a class="tf-button style-1 w208" href="{{route('addcategory')}}" wire:navigate><i class="icon-plus"></i>Add new</a>
        </div>
        <div class="wg-table">
            <ul class="table-title flex gap20 mb-14">
                <li>
                    <div class="body-title">Nom du donateur</div>
                </li>

                <li>
                    <div class="body-title">Montant du don</div>
                </li>

                <li>
                    <div class="body-title">Nombre de catégories</div>
                </li>

                <li>
                    <div class="body-title">Statut anonyme</div>
                </li>

                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @if($donations && $donations->isNotEmpty())
                    @foreach ($donations as $donation)
                        <li class="product-item gap14">
                            <div class="flex items-center justify-between gap20 flex-grow">
                                <div class="name">
                                    @if ($donation->anonymous)
                                        <span class="body-title-2">Anonyme</span>
                                    @else
                                        <span class="body-title-2">{{ $donation->user->name ?? 'Utilisateur inconnu' }}</span>
                                    @endif
                                </div>

                                <div class="body-text">
                                    {{ $donation->amount ? number_format($donation->amount, 2) . ' €' : 'Don matériel' }}
                                </div>

                                <div class="body-text">
                                    10
                                </div>

                                <div class="body-text">
                                    {{ $donation->anonymous ? 'Oui' : 'Non' }}
                                </div>

                                <div class="list-icon-function">
                                    <div class="item trash">
                                        <i class="icon-trash-2" wire:click="delete({{ $donation->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer?"></i>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                @else
                    <p>Aucune donation trouvée.</p>
                @endif
            </ul>
        </div>
        @if($donations && $donations->isNotEmpty())
        <div class="d-flex justify-content-center mt-4">
            {{ $donations->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
    @push('scripts')
        <script>
            function confirmDelete(donationId) {
                Swal.fire({
                    title: 'Es-tu sûr ?',
                    text: 'Une fois supprimé, cette donation ne pourra pas être récupéré !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer!',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                            Livewire.dispatch('delete', { id: donationId });
                            Swal.fire(
                                'Supprimé!',
                                'La donation a été supprimé avec succès.',
                                'success'
                            );
                        } else {
                            console.error('Livewire n\'est pas chargé ou la fonction emit n\'est pas disponible.');
                        }
                    }
                });
            }
        </script>
    @endpush
    <!-- /product-list -->
</div>
<!-- /main-content-wrap -->


