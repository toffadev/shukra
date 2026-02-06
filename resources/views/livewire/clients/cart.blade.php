<div>
    <!-- Page Banner Section Start -->
    <style>

        .swal-small-popup {
            font-size: 0.875rem;
            width: 300px;
        }

        tr {
            border: none !important; /* Supprime toutes les bordures */
        }

        .plus {
            background: none;
            border: none;
            padding: 0;
            font: inherit;
            cursor: pointer;
        }

        .quantity-wrapper {
            display: flex;
            gap: 10px; /* Espace entre les boutons */
            align-items: center;
            justify-content: center;
        }

        .btn-icon {
            background-color: #f0f0f0;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s;
            cursor: pointer;
        }

        .btn-icon:hover {
            background-color: #e0e0e0;
        }

        i {
            font-size: 18px; /* Taille des icônes */
            color: #333;
        }

        table tbody tr {
            border: 1px solid transparent;
        }

        table tbody tr td {
            border: 1px solid transparent !important;
        }
    </style>

    <div class="page-banner-section section" style="background-image: url('{{asset('clients/assets/images/hero/hero-1.jpg')}}')">
        <div class="container">
            <div class="row">
                <div class="page-banner-content col">

                    <h1>Panier</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="{{ route('index') }}" wire:navigate>Accueil</a></li>
                        <li><a href="{{ route('cart.show') }}" wire:navigate>Panier</a></li>
                    </ul>

                </div>
            </div>
        </div>
    </div><!-- Page Banner Section End -->

    <!-- Page Section Start -->
    <div class="page-section section section-padding">
        <div class="container">

            <form action="#">
                <div class="row mbn-40">
                    <div class="col-12 mb-40">
                        <div class="cart-table table-responsive">
                            <table >
                                <thead>
                                <tr>
                                    <th class="pro-thumbnail">Image</th>
                                    <th class="pro-title">Kit</th>
                                    <th class="pro-price">Price</th>
                                    <th class="pro-quantity">Quantité</th>
                                    <th class="pro-subtotal">Total</th>
                                    <th class="pro-remove">Supprimer</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($cartItems as $categoryId => $item)
                                    <tr>
                                        <td class="pro-thumbnail">
                                            <a href="#">
                                                <img src="{{ $item['photo'] ? asset('storage/' . $item['photo'])
                                                : asset('clients/assets/images/product/product-1.jpg') }}" alt="{{ $item['name'] }}">
                                                {{--<img src="{{ $item['photo'] ? asset('storage/' . $item['photo']) : asset('clients/assets/images/product/product-1.jpg') }}"
                                                     alt="{{ $item['name'] }}" style="height: 100px; width: auto;">--}}

                                            </a>
                                        </td>
                                        <td class="pro-title"><a href="#">{{ $item['name'] }}</a></td>
                                        <td class="pro-price"><span class="amount">€{{ number_format($item['price'], 2) }}</span></td>
                                        <td class="pro-quantity">
                                            <div class="quantity-wrapper" >
                                                <button class="plus btn-icon" wire:click.prevent="decrementQuantity({{ $categoryId }})">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                                <button class="plus btn-icon" >
                                                    {{ $item['quantity'] }}
                                                </button>

                                                <button class="plus btn-icon" wire:click.prevent="incrementQuantity({{ $categoryId }})">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>

                                        <td class="pro-subtotal">€{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                        <td class="pro-remove">
                                            <a href="#" wire:click.prevent="removeFromCart({{ $categoryId }})">×</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-7 col-12 mb-40">
                        <div class="cart-buttons mb-30">
                            {{--<input type="submit" value="Mettre à jour le panier" />--}}
                            <a href="{{route('shop')}}" wire:navigate>Continuer mes achats</a>
                        </div>
                        <div class="cart-coupon">
                            <h4>Coupon</h4>
                            <p>Entrez votre code promo si vous en avez un.</p>
                           {{-- <div class="cuppon-form">
                                <input type="text" wire:model="couponCode" placeholder="Coupon code" />
                                <input type="button" wire:click="applyCoupon" value="Appliquer le coupon" />
                                --}}{{--<button type="button" wire:click="applyCoupon">Appliquer le coupon</button>--}}{{--
                            </div>--}}
                            <div class=" d-flex" style="max-width: 300px;">
                                <input type="text" wire:model="couponCode" class="form-control me-2" placeholder="Coupon code" />
                                <input type="button" wire:click="applyCoupon" class="btn btn-dark text-light" value="Appliquer" />
                            </div>



                        </div>
                    </div>
                    <div class="col-lg-4 col-md-5 col-12 mb-40">
                        <div class="cart-total fix">
                            <h3>Total du panier</h3>
                            <table>
                                <tbody>
                                <tr class="cart-subtotal">
                                    <th>Subtotal</th>
                                    <td><span class="amount">€{{ number_format($totalAmount + $discountAmount, 2) }}</span></td>
                                </tr>
                                @if ($appliedCoupon)
                                    <tr>
                                        <td>Rabais ({{ $appliedCoupon->code }})</td>
                                        <td colspan="4">- €{{ number_format($discountAmount, 2) }}</td>
                                    </tr>
                                @endif
                                <tr class="order-total">
                                    <th>Total</th>
                                    <td>
                                        <strong><span class="amount">€{{ number_format($totalAmount, 2) }}</span></strong>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <div class="proceed-to-checkout section mt-30">
                                <a href="#" wire:click.prevent="navigateToCheckout">Passer à la caisse</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div><!-- Page Section End -->
    {{--<script>
        window.addEventListener('cart-updated', event => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: event.detail.message,
                timer: 1500,
                showConfirmButton: false
            });
        });
    </script>--}}
    {{--<script>
        window.addEventListener('cart-updated', event => {
            let cartDetail = event.detail[0]; // Accéder au premier élément du tableau
            let message = cartDetail.message;
            //let iconType = 'success';
            let iconType = cartDetail.action === 'applyCoupon' && message.includes('Coupon applied') ? 'success' : 'error';

            Swal.fire({
                icon: iconType,
                title: 'Mise à jour du panier',
                text: message,
                position: 'top-end',
                toast: true,
                timer: 1500,
                showConfirmButton: false,
                customClass: {
                    popup: 'swal-small-popup',
                }
            });
        });
    </script>--}}

    <script>
        window.addEventListener('cart-updated', event => {
            let cartDetail = event.detail[0]; // Accéder au premier élément du tableau
            let message = cartDetail.message;
            let action = cartDetail.action;

            let iconType = 'success'; // Par défaut, on affiche une icône de succès

            // Vérifier le type d'action pour déterminer l'icône
            if (action === 'removeFromCart') {
                iconType = 'error'; // Icône de suppression
            } else if (action === 'applyCoupon') {
                // Vérifier si le coupon a été appliqué avec succès ou non
                if (message.includes('Coupon applied')) {
                    iconType = 'success'; // Coupon appliqué avec succès
                } else {
                    iconType = 'error'; // Erreur d'application du coupon
                }
            } else if (action === 'incrementQuantity' || action === 'decrementQuantity') {
                iconType = 'success'; // Icône de succès pour l'incrémentation ou la décrémentation
            }

            Swal.fire({
                icon: iconType,
                title: 'Mise à jour du panier',
                text: message,
                position: 'top-end',
                toast: true,
                timer: 1500,
                showConfirmButton: false,
                customClass: {
                    popup: 'swal-small-popup',
                }
            });
        });
    </script>


</div>
