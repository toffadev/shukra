
<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Liste des utilisateurs</h3>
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
                        <select wire:model.lazy="perPage" class="" id="perPage">
                            <option value="3">3</option>
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                        </select>
                    </div>
                    <div class="text-tiny">entries</div>
                </div>
                <form class="form-search" wire:submit.prevent>
                    <fieldset class="name">
                        <input type="text" placeholder="Search here..." class=""  wire:model.live="search" tabindex="2" value="" aria-required="true" required="">
                    </fieldset>
                </form>
            </div>
            <a class="tf-button style-1 w208" href="" wire:navigate><i class="icon-plus"></i>Add new</a>
        </div>
        <div class="wg-table table-product-list">
            <ul class="table-title flex gap20 mb-14">
                <li>
                    <div class="body-title">Nom</div>
                </li>

                <li>
                    <div class="body-title ">Email</div>
                </li>

                <li>
                    <div class="body-title">Numéro de téléphone</div>
                </li>

                <li>
                    <div class="body-title">Adresse</div>
                </li>

                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @if($utilisateurs && $utilisateurs->isNotEmpty())
                    @foreach ($utilisateurs as $user)
                        <li class="product-item gap14">
                            <div class="flex items-center justify-between gap20 flex-grow">
                                <div class="name">
                                    <span class="body-title-2">{{ $user->name }}</span>
                                </div>

                                <div class="body-text">{{ $user->email }}</div>

                                <div class="body-text">{{ $user->phone_number ?? 'Non renseigné' }}</div>

                                <div class="body-text">{{ $user->address ?? 'Non renseignée' }}</div>

                                <div class="list-icon-function">
                                    <div class="item trash">
                                        <i class="icon-trash-2" onclick="confirmDelete({{ $user->id }})"></i>
                                        {{--<i class="icon-trash-2" wire:click="delete({{ $user->id }})" wire:confirm="Êtes-vous sûr de vouloir supprimer?"></i>--}}
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                @else
                    <p>Aucun utilisateurs trouvée.</p>
                @endif
            </ul>
        </div>
        @if($utilisateurs && $utilisateurs->isNotEmpty())
            <div class="d-flex justify-content-center mt-4">
                {{ $utilisateurs->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
    @push('scripts')
        <script>
            function confirmDelete(userId) {
                Swal.fire({
                    title: 'Es-tu sûr ?',
                    text: 'Une fois supprimé, cet utilisateur ne pourra pas être récupéré !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer!',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                            // Appel à Livewire seulement après confirmation
                            Livewire.dispatch('delete', { id: userId });
                        } else {
                            console.error('Livewire n\'est pas chargé ou la fonction dispatch n\'est pas disponible.');
                        }
                    } else {
                        Swal.fire(
                            'Annulé',
                            'L\'utilisateur n\'a pas été supprimé.',
                            'info'
                        );
                    }
                });
            }
        </script>

    @endpush
    <!-- /product-list -->
</div>
<!-- /main-content-wrap -->


