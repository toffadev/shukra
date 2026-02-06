<div>
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap-20 mb-27">
            <h3>Liste des paiements</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap-10">
                <li>
                    <a href="#"><div class="text-tiny">Dashboard</div></a>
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
                    <div class="text-tiny">Liste des paiements</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">
            <div class="title-box">
                <i class="icon-coffee"></i>
                <div class="body-text">Vous pouvez rechercher par méthode de paiement ou montant. Utilisez l'ID de paiement pour trouver le paiement exact que vous cherchez.</div>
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
                            <input type="text" placeholder="Rechercher ici..." wire:model.live="search" aria-required="true">
                        </fieldset>
                    </form>
                </div>
                <a class="tf-button style-1 w208" href="" wire:navigate><i class="icon-plus"></i>Ajouter nouveau</a>
            </div>

            <div class="wg-table">
                <ul class="table-title flex gap-20 mb-14">
                    <li><div class="body-title">Utilisateur</div></li>
                    <li><div class="body-title">Montant</div></li>
                    <li><div class="body-title">Méthode</div></li>
                    <li><div class="body-title">Statut</div></li>
                    <li><div class="body-title">Actions</div></li>
                </ul>
                <ul class="flex flex-column">
                    @foreach ($payments as $payment)
                        <li class="product-item gap-14">
                            <div class="flex items-center justify-between gap-20 flex-grow">
                                <div class="name">
                                    <span class="body-title-2">{{ $payment->user->name ?? 'Utilisateur anonyme' }}</span>
                                </div>

                                <div class="body-text">{{ number_format($payment->amount, 2) }} €</div>

                                <div class="body-text">{{ ucfirst($payment->method_type) }}</div>

                                <div class="body-text">
                                    <span class="{{ $payment->status == 'completed' ? 'text-green-500' : ($payment->status == 'failed' ? 'text-red-500' : 'text-yellow-500') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>

                                <div class="list-icon-function">
                                    <div class="item eye">
                                        <i class="icon-eye" wire:click="viewPaymentDetails({{ $payment->id }})"></i>
                                    </div>

                                    <div class="item trash">
                                        <i class="icon-trash-2" onclick="confirmDelete({{ $payment->id }})"></i>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $payments->links('pagination::bootstrap-4') }}
        </div>

        <!-- Modal -->
        <div class="modal fade {{ $showModal ? 'show' : '' }}" tabindex="-1" style="{{ $showModal ? 'display: block;' : 'display: none;' }}" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Détails du paiement</h5>
                        <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if($selectedPaymentDetails)
                            <p><strong>ID:</strong> {{ $selectedPaymentDetails->id }}</p>
                            <p><strong>Utilisateur:</strong> {{ $selectedPaymentDetails->user->name ?? 'N/A' }}</p>
                            <p><strong>Commande ID:</strong> {{ $selectedPaymentDetails->order->id ?? 'N/A' }}</p>
                            <p><strong>Don ID:</strong> {{ $selectedPaymentDetails->donation->id ?? 'N/A' }}</p>
                            <p><strong>Méthode:</strong> {{ $selectedPaymentDetails->method_type }}</p>
                            <p><strong>Montant:</strong> {{ number_format($selectedPaymentDetails->amount, 2) }} €</p>
                            <p><strong>Statut:</strong> {{ ucfirst($selectedPaymentDetails->status) }}</p>
                            <p><strong>Détails:</strong> {{ $selectedPaymentDetails->details ?? 'Aucun' }}</p>
                            <p><strong>Numéro:</strong> {{ $selectedPaymentDetails->numero ?? 'N/A' }}</p>
                            <p><strong>Autre:</strong> {{ $selectedPaymentDetails->autre ?? 'N/A' }}</p>
                        @else
                            <p>Aucun détail disponible.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>
        @push('scripts')
            <script>
                function confirmDelete(paymentId) {
                    Swal.fire({
                        title: 'Es-tu sûr ?',
                        text: 'Une fois supprimé, cette commande ne pourra pas être récupéré !',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui, supprimer!',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                                Livewire.dispatch('delete', { id: paymentId });
                                Swal.fire(
                                    'Supprimé!',
                                    'La commande a été supprimé avec succès.',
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
    </div>
</div>
