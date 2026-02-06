
<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Liste des galléries</h3>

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
                <div class="text-tiny">Liste des galléries</div>
            </li>
        </ul>
    </div>
    <!-- product-list -->
    <div class="wg-box">
        <div class="title-box">
            <i class="icon-coffee"></i>
            <div class="body-text"> Vous avez la possible sur cette page de voir la liste des galléries, de l'éditer, de le suprrimer etc...</div>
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
            <a class="tf-button style-1 w208" href="{{route('addgallery')}}" wire:navigate><i class="icon-plus"></i>Add new</a>
        </div>
        <div class="wg-table ">
            <ul class="table-title flex gap20 mb-14">
                <li>
                    <div class="body-title">Image et nom de la gallérie</div>
                </li>
                <li>
                    <div class="body-title">Type</div>
                </li>
                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @foreach ($galleries as $gallery)
                    <li class="product-item gap14">
                        <div class="image no-bg">
                            {{--<img src="{{ asset('storage/' . $gallery->image) }}" alt="" class="small-image">--}}
                            @if($gallery->type === 'image')
                                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->name }}" class="small-image">
                            @elseif($gallery->type === 'video')
                                {{--<video class="small-image" controls>
                                    <source src="{{ asset('storage/' . $gallery->image) }}" type="video/mp4">
                                    Votre navigateur ne supporte pas la vidéo.
                                </video>--}}
                                video
                            @elseif($gallery->type === 'youtube')
                                <a href="{{ $gallery->image }}" class="body-title-2">{{\Illuminate\Support\Str::limit($gallery->image, 5)}} </a>

                                {{--<iframe width="100" height="100" src="{{ $gallery->image }}" frameborder="0" allowfullscreen></iframe>--}}
                            @endif
                        </div>
                        <div class="flex items-center justify-between gap20 flex-grow">
                            <div class="name">
                                <a href="#" class="body-title-2">{{\Illuminate\Support\Str::limit($gallery->name, 30)}} </a>
                            </div>

                            <div class="list-icon-function">
                                <div class="item eye">
                                    <a href="#"><i class="icon-eye"></i></a>
                                </div>
                                <div class="item edit">
                                    <a href="{{ route('editgallery', ['id' => $gallery->id]) }}"><i class="icon-edit-3"></i></a>
                                </div>
                                <div class="item trash">
                                    <i class="icon-trash-2" onclick="confirmDelete({{ $gallery->id }})"></i>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="divider"></div>
        <div class="flex items-center justify-between flex-wrap gap10">
            <div class="text-tiny">Showing 10 entries</div>
            <ul class="wg-pagination">
                <li>
                    <a href="#"><i class="icon-chevron-left"></i></a>
                </li>
                <li>
                    <a href="#">1</a>
                </li>
                <li class="active">
                    <a href="#">2</a>
                </li>
                <li>
                    <a href="#">3</a>
                </li>
                <li>
                    <a href="#"><i class="icon-chevron-right"></i></a>
                </li>
            </ul>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $galleries->links('pagination::bootstrap-4') }}
        </div>
    </div>
    <!-- /product-list -->

    @push('scripts')
        <script>
            function confirmDelete(galleryId) {
                Swal.fire({
                    title: 'Es-tu sûr ?',
                    text: 'Une fois supprimé, cette image ne pourra pas être récupéré !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer!',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                            Livewire.dispatch('delete', { id: galleryId });
                            Swal.fire(
                                'Supprimé!',
                                'L\'image a été supprimé avec succès.',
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


