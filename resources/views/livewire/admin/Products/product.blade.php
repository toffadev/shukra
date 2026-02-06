
<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Liste de produit</h3>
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
                <div class="text-tiny">Liste de produit</div>
            </li>
        </ul>
    </div>
    <!-- product-list -->
    <div class="wg-box">
        <div class="title-box">
            <i class="icon-coffee"></i>
            <div class="body-text"> Nous avons sur cette page la liste des produits de kit. Ensuite nous avons la possibilité de sélectionner le nombre de produits sur une page ou de saisir le nom du produit pour l'afficher</div>
        </div>
        <div class="flex items-center justify-between gap10 flex-wrap">
            <div class="wg-filter flex-grow">
                <div class="show">
                    <div class="text-tiny">Sélectionner</div>
                    <div class="select">
                        <select wire:model.lazy="perPage" class="" id="perPage">
                            <option value="3">3</option>
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                        </select>
                    </div>
                </div>
                <form class="form-search" wire:submit.prevent>
                    <fieldset class="category">
                        <select wire:model.live="categoryId" aria-required="true">
                            <option value="">Toutes les catégories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </fieldset>
                </form>
            </div>
            <a class="tf-button style-1 w208" href="{{route('addproduct')}}" wire:navigate><i class="icon-plus"></i>Add new</a>
        </div>
        <div class="wg-table table-product-list">
            <ul class="table-title flex gap20 mb-14">
                <li>
                    <div class="body-title">Image et nom </div>
                </li>
                <li>
                    <div class="body-title">Nom du kit</div>
                </li>

                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @foreach ($products as $product)
                    <li class="product-item gap14">
                        <div class="image no-bg">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="">
                        </div>
                        <div class="flex items-center justify-between gap20 flex-grow">
                            <div class="name">
                                <a href="product-list.html" class="body-title-2">{{$product->name}} </a>
                            </div>
                            <div class="body-text">{{$product->category->name}}</div>

                            <div class="list-icon-function">
                                <div class="item eye">
                                    <a href=""><i class="icon-eye"></i></a>
                                </div>
                                <div class="item edit">
                                    <a href="{{ route('editproduct', ['id' => $product->id]) }}"><i class="icon-edit-3"></i></a>
                                </div>
                                <div class="item trash">
                                    <i class="icon-trash-2" onclick="confirmDelete({{ $product->id }})"></i>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links('pagination::bootstrap-4') }}
        </div>

    </div>
    @push('scripts')
        <script>
            function confirmDelete(productId) {
                Swal.fire({
                    title: 'Es-tu sûr ?',
                    text: 'Une fois supprimé, ce produit ne pourra pas être récupéré !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer!',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                            Livewire.dispatch('delete', { id: productId });
                            Swal.fire(
                                'Supprimé!',
                                'Le produit a été supprimé avec succès.',
                                'success'
                            );
                        } else {
                            Swal.fire(
                                'Annulé',
                                'Le produit n\'a pas été supprimé.',
                                'info'
                            );
                            /*console.error('Livewire n\'est pas chargé ou la fonction emit n\'est pas disponible.');*/
                        }
                    }
                });
            }
        </script>
    @endpush
    <!-- /product-list -->
</div>
<!-- /main-content-wrap -->



