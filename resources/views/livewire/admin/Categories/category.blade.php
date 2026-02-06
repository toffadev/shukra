<div>
    <!-- main-content-wrap -->
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Liste catégories</h3>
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
                <div class="body-text">Vous avez la possible sur cette page de voir la liste des kits, de l'éditer, de le suprrimer etc..</div>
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
                    <form class="form-search" wire:submit.prevent>
                        <fieldset class="name">
                            <input type="text" placeholder="Search here..." class=""  wire:model.live="search" tabindex="2" value="" aria-required="true" required="">
                        </fieldset>
                    </form>
                </div>
                <a class="tf-button style-1 w208" href="{{route('addcategory')}}" wire:navigate><i class="icon-plus"></i>Ajouter nouveau</a>
            </div>
            <div class="wg-table table-product-list">
                <ul class="table-title flex gap20 mb-14">
                    <li>
                        <div class="body-title">Image et Nom du kit</div>
                    </li>

                    <li>
                        <div class="body-title ">Prix</div>
                    </li>

                    <li>
                        <div class="body-title">Action</div>
                    </li>
                </ul>
                <ul class="flex flex-column">
                    @foreach ($categories as $category)
                        <li class="product-item gap14">
                            <div class="image no-bg">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="">
                            </div>
                            <div class="flex items-center justify-between gap20 flex-grow">
                                <div class="name">
                                    <a href="product-list.html" class="body-title-2">{{\Illuminate\Support\Str::limit($category->name, 30)}} </a>
                                </div>

                                <div class="body-text">{{$category->price}}</div>
                                <div class="list-icon-function">
                                    <div class="item eye">
                                        <a href="{{ route('category.photos', $category->id) }}"><i class="icon-eye"></i></a>
                                    </div>
                                    <div class="item edit">
                                        <a href="{{ route('editcategory', ['id' => $category->id]) }}"><i class="icon-edit-3"></i></a>
                                    </div>
                                    <div class="item trash">
                                        {{--<i class="icon-trash-2" wire:click="delete({{$category->id}})" wire:confirm="Etes vous sur de supprimer?"></i>--}}
                                        <i class="icon-trash-2" onclick="confirmDelete({{ $category->id }})"></i>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $categories->links('pagination::bootstrap-4') }}
            </div>
        </div>

        <!-- /product-list -->
        @push('scripts')
            <script>
                function confirmDelete(categoryId) {
                    Swal.fire({
                        title: 'Es-tu sûr ?',
                        text: 'Une fois supprimé, ce kit ne pourra pas être récupéré !',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui, supprimer!',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                                Livewire.dispatch('delete', { id: categoryId });
                                Swal.fire(
                                    'Supprimé!',
                                    'Le kit a été supprimé avec succès.',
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
    <!-- /main-content-wrap -->



</div>


