 <div>
        <style>
            .product-item {
                position: relative; /* Permet de positionner le tooltip par rapport à cet élément */
            }
            .tooltip-content {
                position: absolute;
                top: -50%; /* Place le tooltip au-dessus de l'élément */
                left: 0; /* Aligne à gauche du parent */
                z-index: 100; /* S'assure que le tooltip est au-dessus des autres éléments */
                background-color: white; /* Optionnel : pour rendre le tooltip plus visible */
                border: 1px solid #ddd; /* Optionnel : une bordure légère */
                padding: 10px;
                width: 100%; /* Assure que le tooltip prend la même largeur que le kit */
                box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); /* Pour un effet plus professionnel */
                display: block; /* Par défaut, caché */
            }

        </style>
        <!-- Page Banner Section Start -->
        <div class="page-banner-section section" style="background-image: url({{asset('clients/assets/images/hero/hero-1.jpg')}})">
            <div class="container">
                <div class="row">
                    <div class="page-banner-content col">

                        <h1>Shop</h1>
                        <ul class="page-breadcrumb">
                            <li><a href="{{route('index')}}" wire:navigate>Accueil</a></li>
                            <li><a href="{{route('shop')}}" wire:navigate>Boutique</a></li>
                        </ul>

                    </div>
                </div>
            </div>
        </div><!-- Page Banner Section End -->

        <!-- Page Section Start -->
        <div class="page-section section section-padding">
            <div class="container">

                <div class="row">

                    {{--<div class="col-12 d-flex justify-content-between align-items-center">
                        <!-- Le select de gauche -->
                        <div class="product-show">
                            <select class="form-select" wire:model.lazy="perPage" id="perPage">
                                <option value="10">Afficher : 10</option>
                                <option value="20">Afficher :20</option>
                                <option value="30">Afficher :30</option>
                            </select>
                        </div>
                        <!-- Les selects de droite, dans une colonne flex-->
                        <div class="d-flex gap-2">

                            <div class="product-short">
                                <select class="form-select" wire:model.lazy="sortColumn">
                                    <option value="created_at">Trier par date</option>
                                    <option value="price">Trier par montant</option>
                                </select>
                            </div>
                            <div class="product-short">
                                <select class="form-select" wire:model.lazy="sortDirection">
                                    <option value="asc">Ascendant</option>
                                    <option value="desc">Descendant</option>
                                </select>
                            </div>
                        </div>
                    </div>--}}


                    @foreach ($categories as $category)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-40 mx-auto">
                            <div class="product-item" data-category-id="{{ $category->id }}" >
                                <div class="product-inner">
                                    <div class="image">
                                        <img src="{{ $category->photos->isNotEmpty() ? asset('storage/' . $category->photos->first()->photo)
                                        : asset('clients/assets/images/product/product-1.jpg') }}" width="270" height="320" alt="Image">
                                        <div class="image-overlay">
                                            <div class="action-buttons">
                                                <button class="add-to-cart-btn" data-category-id="{{ $category->id }}" data-quantity="1">ajouter au panier</button>
                                                <button class="add-to-cart-btn" data-category-id="{{ $category->id }}" data-quantity="1" data-don="true">Offrir un kit</button>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="content">

                                        <div class="content-left">
                                            <h4 class="title"><a href="{{ route('categories.show', ['slug' => $category->slug]) }}" wire:navigate>{{ $category->name }}</a></h4>
                                            <div class="ratting">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-half-o"></i>
                                                <i class="fa fa-star-o"></i>
                                            </div>
                                        </div>
                                        <div class="content-right">
                                            <span class="price">{{ $category->price ? '€' . number_format($category->price, 2) : 'N/A' }}</span>
                                            <a href="{{ route('categories.show', ['slug' => $category->slug]) }}" class="btn btn-danger my-3 w-100">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>

                                    </div>

                                </div>
                                <!-- Afficher le tooltip -->
                                <div class="tooltip-content" style="display: none;">
                                    @livewire('clients.category-products', ['categoryId' => $category->id], key($category->id))
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="col-12">
                        <ul class="d-flex justify-content-center mt-4">
                            {{ $categories->links('pagination::bootstrap-4') }}
                        </ul>
                    </div>

                </div>

            </div>
        </div><!-- Page Section End -->

        <div class="container-fluid">
            <div class="row">
                <div class="brand-slider">
                    @foreach ($partnerships->take(6) as $index => $partnership)
                        <div class="brand-item col">
                            @if($partnership->image && file_exists(public_path('storage/' .$partnership->image)))
                                <img src="{{asset('storage/'.$partnership->image)}}" alt="{{$partnership->image}}" >
                            @else
                                <img src="{{asset('clients/assets/images/brands/brand-1.png')}}" alt="Image">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <script>
            document.querySelectorAll('.product-item').forEach(item => {
                item.addEventListener('mouseover', function () {
                    let categoryId = this.getAttribute('data-category-id');
                    let tooltip = this.querySelector('.tooltip-content');
                    tooltip.style.display = 'block';
                    // Utilise dispatch pour émettre l'événement 'loadProducts' avec l'ID de la catégorie
                    Livewire.dispatch('loadProducts', { categoryId: categoryId });
                });

                item.addEventListener('mouseout', function () {
                    let tooltip = this.querySelector('.tooltip-content');
                    tooltip.style.display = 'none';
                });
            });

        </script>
     <script>
         /*document.addEventListener('DOMContentLoaded', function () {
             document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                 button.addEventListener('click', function () {
                     const categoryId = this.getAttribute('data-category-id');
                     const quantity = this.getAttribute('data-quantity');
                     const don = this.getAttribute('data-don') || null;
                     Livewire.dispatch('add-to-cart', {
                         categoryId: parseInt(categoryId),
                         quantity: parseInt(quantity),
                         don: don ? true : null
                     });
                 });
             });
         });*/
         function attachCartEventListeners() {
             document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                 button.addEventListener('click', function() {
                     const categoryId = this.getAttribute('data-category-id');
                     const quantity = this.getAttribute('data-quantity');
                     const don = this.getAttribute('data-don') || null;

                     Livewire.dispatch('add-to-cart', {
                         categoryId: parseInt(categoryId),
                         quantity: parseInt(quantity),
                         don: don ? true : null
                     });
                 });
             });
         }

         document.addEventListener('DOMContentLoaded', function () {
             // Attache les événements pour le premier chargement de la page
             attachCartEventListeners();
         });

         document.addEventListener('livewire:navigated', () => {
             // Réattache les événements après une navigation Livewire
             attachCartEventListeners();
         }, { once: true });

     </script>

    </div>

