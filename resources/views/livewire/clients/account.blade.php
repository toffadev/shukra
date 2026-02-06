<div>
    <!-- Page Banner Section Start -->
    <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Mon compte</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                        <li><a href="{{route('account')}}" wire:navigate>Mon compte</a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">
            <div class="row mbn-30">

                <!-- My Account Tab Menu Start -->
                <div class="col-lg-3 col-12 mb-30">
                    <div class="myaccount-tab-menu nav" role="tablist">
                        <a href="#"  wire:click.prevent="setActiveTab('dashboad')" class="{{ $activeTab === 'dashboad' ? 'active' : '' }}" data-bs-toggle="tab"><i class="fa fa-dashboard"></i>
                            Tableau de bord</a>

                        <a href="#" wire:click.prevent="setActiveTab('orders')" class="{{ $activeTab === 'orders' ? 'active' : '' }}" data-bs-toggle="tab"><i class="fa fa-cart-arrow-down"></i> Commandes</a>

                        <a href="#" wire:click.prevent="setActiveTab('donations')" class="{{ $activeTab === 'donations' ? 'active' : '' }}" data-bs-toggle="tab"><i class="fa fa-cart-arrow-down"></i> Donations</a>

                       {{-- <a href="#" wire:click.prevent="setActiveTab('payment-method')" class="{{ $activeTab === 'payment-method' ? 'active' : '' }}" data-bs-toggle="tab"><i class="fa fa-credit-card"></i> Méthode
                            de paiement
                        </a>--}}

                        <a href="#" wire:click.prevent="setActiveTab('account-info')" class="{{ $activeTab === 'account-info' ? 'active' : '' }}" data-bs-toggle="tab"><i class="fa fa-map-marker"></i> Editer addresse</a>

                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa fa-sign-out"></i> Déconnexion
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
                <!-- My Account Tab Menu End -->

                <!-- My Account Tab Content Start -->
                <div class="col-lg-9 col-12 mb-30">
                    <div class="tab-content" id="myaccountContent">
                        <!-- Single Tab Content Start -->
                        <div class="tab-pane fade {{ $activeTab === 'dashboad' ? 'show active' : '' }}" id="dashboad" role="tabpanel">
                            <div class="myaccount-content">
                                <h3>Tableau de bord</h3>

                                <div class="welcome">
                                    <p>Bonjour, <strong>{{ Auth::user()->name }}</strong> (Si ce n'est pas <strong>{{ Auth::user()->name }} !</strong><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout"> Déconnectez vous</a>)
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                    </p>
                                </div>

                                <p class="mb-0">Depuis le tableau de bord de votre compte. vous pouvez facilement vérifier les commandes, les donations et autres</p>
                            </div>
                        </div>
                        <!-- Single Tab Content End -->

                        <!-- Single Tab Content Start -->
                        <div class="tab-pane fade {{ $activeTab === 'orders' ? 'show active' : '' }}" id="orders" role="tabpanel">
                            <div class="myaccount-content">
                                <h3>Commandes</h3>

                                <!-- Ligne avec les 2 select -->
                                <div class="row mb-3">
                                    <!-- Select à gauche -->
                                    <div class="col-md-6">
                                        <select class="form-select" wire:model.lazy="statusFilter">
                                            <option value="">Tous les statuts</option>
                                            <option value="pending">En attente</option>
                                            <option value="canceled">Annulé</option>
                                            <option value="completed">Livré</option>
                                            <option value="paid">payé</option>
                                        </select>
                                        <select class="form-select mt-2" wire:model.lazy="perPage" id="perPage">
                                            <option value="3">3</option>
                                            <option value="5">5</option>
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                        </select>
                                    </div>

                                    <!-- Select à droite -->
                                    <!-- Select pour le tri -->
                                    <div class="col-md-6 text-md-end">
                                        <select class="form-select" wire:model.lazy="sortColumn">
                                            <option value="created_at">Trier par date</option>
                                            <option value="total_amount">Trier par montant</option>
                                        </select>
                                        <select class="form-select mt-2" wire:model.lazy="sortDirection">
                                            <option value="asc">Ascendant</option>
                                            <option value="desc">Descendant</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Table des commandes -->
                                <div class="myaccount-table table-responsive text-center">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @foreach ($orders as $order)
                                            <tr>
                                                <td>{{ $order->reference }}</td>
                                                <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                                <td>
                                                    @if($order->status == 'completed')
                                                    Livré
                                                    @elseif($order->status == 'paid')
                                                        payé
                                                    @elseif($order->status == 'pending')
                                                        En cours
                                                    @elseif($order->status == 'canceled')
                                                        Annulé
                                                    @endif
                                                </td>
                                                <td>{{ $order->total_amount }}</td>
                                                <td>
                                                    <button type="button" wire:click="viewOrderItems({{ $order->id }})" class="btn btn-dark btn-round">
                                                        Détail
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- Single Tab Content End -->

                        <!-- Single Tab Content Start for Donations -->
                        <div class="tab-pane fade {{ $activeTab === 'donations' ? 'show active' : '' }}" id="donations" role="tabpanel">
                            <div class="myaccount-content">
                                <h3>Donations</h3>

                                <!-- Ligne avec les 2 select -->
                                <div class="row mb-3">
                                    <!-- Select à gauche -->
                                    <div class="col-md-6">
                                        <select class="form-select" wire:model.lazy="statusFilter">
                                            <option value="">Tous les statuts</option>
                                            <option value="pending">En attente</option>
                                            <option value="canceled">Annulé</option>
                                            <option value="completed">Complété</option>
                                            <option value="paid">Payé</option>
                                        </select>
                                        <select class="form-select mt-2" wire:model.lazy="perPage" id="perPage">
                                            <option value="3">3</option>
                                            <option value="5">5</option>
                                            <option value="10">10</option>
                                            <option value="20">20</option>
                                        </select>
                                    </div>

                                    <!-- Select à droite -->
                                    <!-- Select pour le tri -->
                                    <div class="col-md-6 text-md-end ">
                                        <select class="form-select" wire:model.lazy="sortColumn">
                                            <option value="created_at">Trier par date</option>
                                            <option value="amount">Trier par montant</option>
                                        </select>
                                        <select class="form-select" wire:model.lazy="sortDirection">
                                            <option value="asc">Ascendant</option>
                                            <option value="desc">Descendant</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Table des dons -->
                                <div class="myaccount-table table-responsive text-center">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Type</th>
                                            <th>Montant</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @foreach ($donations as $donation)
                                            <tr>
                                                <td>{{ $donation->reference }}</td>
                                                <td>{{ $donation->created_at->format('d-m-Y') }}</td>
                                                <td>
                                                    @if($donation->status == 'completed')
                                                        Livré
                                                    @elseif($donation->status == 'paid')
                                                        payé
                                                    @elseif($donation->status == 'pending')
                                                        En cours
                                                    @elseif($donation->status == 'canceled')
                                                        Annulé
                                                    @endif
                                                </td>
                                                <td>{{ ucfirst($donation->type) }}</td>
                                                <td>{{ $donation->amount ?? 'N/A' }}</td>
                                                <td>
                                                    <button type="button" wire:click="viewDonationDetails({{ $donation->id }})" class="btn btn-dark btn-round">
                                                        Détail
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- Single Tab Content End for Donations -->

                        <!-- Single Tab Content Start -->
                        {{--<div class="tab-pane fade {{ $activeTab === 'payment-method' ? 'show active' : '' }}" id="payment-method" role="tabpanel">
                            <div class="myaccount-content">
                                <h3>Méthode de paiment</h3>

                                <p class="saved-message">Vous ne pouvez pas encore enregistrer votre mode de paiement.</p>
                            </div>
                        </div>--}}
                        <!-- Single Tab Content End -->

                        <!-- Single Tab Content Start -->
                        <div class="tab-pane fade {{ $activeTab === 'account-info' ? 'show active' : '' }}" id="account-info" role="tabpanel">
                            <div class="myaccount-content">
                                <h3>Editer vos informations de livraison</h3>
                                @if ($lastPaidOrder)
                                    <div class="mb-4">
                                        <h4>Référence de la dernière commande :  #{{ $lastPaidOrder->reference }}</h4>
                                    </div>
                                @endif

                                <div class="account-details-form">
                                    <form wire:submit.prevent="updateDeliveryInfo">
                                        <div class="row">
                                            <div class="col-lg-6 col-12 mb-30">
                                                <input wire:model.defer="delivery_address1" placeholder="Adresse de livraison 1" type="text" required>
                                            </div>

                                            <div class="col-lg-6 col-12 mb-30">
                                                <input wire:model.defer="delivery_address2" placeholder="Adresse de livraison 2" type="text">
                                            </div>

                                            <div class="col-lg-6 col-12 mb-30">
                                                <input wire:model.defer="delivery_city" placeholder="Ville" type="text" required>
                                            </div>

                                            <div class="col-lg-6 col-12 mb-30">
                                                <input wire:model.defer="delivery_state" placeholder="État / Région" type="text">
                                            </div>

                                            <div class="col-lg-6 col-12 mb-30">
                                                <input wire:model.defer="delivery_postal_code" placeholder="Code postal" type="text">
                                            </div>

                                            <div class="col-lg-6 col-12 mb-30">
                                                <input wire:model.defer="delivery_country" placeholder="Pays" type="text" required>
                                            </div>

                                            <div class="col-lg-6 col-12 mb-30">
                                                <input wire:model.defer="phone_number" placeholder="Numéro de téléphone" type="text" required>
                                            </div>

                                            <div class="col-12">
                                                <button type="submit" class="btn btn-dark btn-round btn-lg">Enregistrer les modifications</button>
                                            </div>
                                        </div>

                                        @if (session()->has('message'))
                                            <div class="alert alert-success mt-2">
                                                {{ session('message') }}
                                            </div>
                                        @endif
                                    </form>

                                </div>
                            </div>

                        </div>
                        <!-- Single Tab Content End -->
                    </div>
                </div>
                <!-- My Account Tab Content End -->
            </div>
        </div>
        <!-- Modal -->
{{--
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
--}}
        <div class="modal fade {{ $showModal ? 'show' : '' }}" tabindex="-1" style="{{ $showModal ? 'display: block;' : 'display: none;' }}" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Détails de la commande</h5>
                        <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if(!empty($selectedOrderItems))
                            <!-- Affichage des éléments de la commande sous forme de tableau -->
                            <table class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Sous-total</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($selectedOrderItems as $item)
                                    <tr>
                                        <td>{{ $item->category->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->price, 2) }} €</td>
                                        <td>{{ number_format($item->price * $item->quantity, 2) }} €</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                            <!-- Total général -->
                            <div class="text-end mt-3">
                                <h5>Total :
                                    <strong>{{ number_format($selectedOrderItems->sum(function($item) {
                                return $item->price * $item->quantity;
                            }), 2) }} €</strong>
                                </h5>
                            </div>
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

    </div><!-- Page Section End -->
</div>
