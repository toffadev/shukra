<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap-20 mb-27">
        <h3>Liste des commandes</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap-10">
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
                <div class="text-tiny">Liste des produits</div>
            </li>
        </ul>
    </div>

    <!-- product-list -->
    <div class="wg-box">
        <div class="title-box">
            <i class="icon-coffee"></i>
            <div class="body-text">Vous pouvez rechercher par ID de produit : Chaque produit est doté d'un ID unique, que vous pouvez utiliser pour trouver le produit exact dont vous avez besoin.</div>
        </div>

        <div class="flex items-center justify-between gap-10 flex-wrap">
            <div class="wg-filter flex-grow">
                <div class="show">
                    <div class="text-tiny">Affichage</div>
                    <div class="select">
                        <select wire:model.lazy="perPage" id="perPage">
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
                        <input type="text" placeholder="Rechercher ici..." wire:model.live="search" aria-required="true" required>
                    </fieldset>
                </form>
            </div>
            <a class="tf-button style-1 w-208" href="" wire:navigate><i class="icon-plus"></i>Ajouter nouveau</a>
        </div>

        <div class="wg-table table-product-list">
            <ul class="table-title flex gap-20 mb-14">
                <li><div class="body-title">Nom de l'utilisateur</div></li>
                <li><div class="body-title">Montant total</div></li>
                <li><div class="body-title">Statut</div></li>
                <li><div class="body-title">Actions</div></li>
            </ul>
            <ul class="flex flex-column">
                @foreach ($orders as $order)
                    <li class="product-item gap-14">
                        <div class="flex items-center justify-between gap-20 flex-grow">
                            <div class="name">
                                <span class="body-title-2">{{ $order->user->name ?? 'Utilisateur anonyme' }}</span>
                            </div>
                            <div class="body-text">{{ number_format($order->total_amount, 2) }} €</div>
                            <div class="body-text">
                                <span class="{{ $order->status == 'completed' ? 'text-green-500' : ($order->status == 'canceled' ? 'text-red-500' : 'text-yellow-500') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div class="list-icon-function">
                                <div class="item eye">
                                    <i class="icon-eye" wire:click="viewOrderItems({{ $order->id }})"></i>
                                </div>
                                <div class="item trash">
                                    <i class="icon-trash-2" onclick="confirmDelete({{ $order->id }})"></i>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links('pagination::bootstrap-4') }}
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade {{ $showModal ? 'show' : '' }}" tabindex="-1" style="{{ $showModal ? 'display: block;' : 'display: none;' }}" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Éléments de la commande</h5>
                        <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if(!empty($selectedOrderItems))
                            <ul>
                                @foreach($selectedOrderItems as $item)
                                    <li>{{ $item->category->name }} - {{ $item->quantity }} x {{ number_format($item->price, 2) }} €</li>
                                @endforeach
                            </ul>
                        @else
                            <p>Aucun élément trouvé.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
            function confirmDelete(orderId) {
                Swal.fire({
                    title: 'Es-tu sûr ?',
                    text: 'Une fois supprimée, cette commande ne pourra pas être récupérée !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer !',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                            Livewire.dispatch('delete', { id: orderId });
                            Swal.fire(
                                'Supprimé !',
                                'La commande a été supprimée avec succès.',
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
    <!-- /product-list -->
</div>
<!-- /main-content-wrap -->
