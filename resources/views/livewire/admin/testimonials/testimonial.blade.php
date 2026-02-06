
<!-- main-content-wrap -->
<div class="main-content-wrap">
    {{--<style>
        .small-image {
            width: 50px !important;
            height: 50px !important;
            object-fit: cover !important;
            border-radius: 50% !important;
        }

    </style>--}}
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Liste témoignages</h3>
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
                <div class="text-tiny">Témoignage liste</div>
            </li>
        </ul>
    </div>
    <!-- product-list -->
    <div class="wg-box">
        <div class="title-box">
            <i class="icon-coffee"></i>
            <div class="body-text"> Astuce de recherche par le nom de l'auteur: chaque auteur est doté d'un nom unique, sur lequel vous pouvez compter pour trouver le témoignage exact dont vous avez besoin..</div>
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
                    <div class="text-tiny">Nombre de témognage</div>
                </div>
                <form class="form-search" wire:submit.prevent>
                    <fieldset class="name">
                        <input type="text" placeholder="Rechercher un auteur..." class=""  wire:model.live="search" tabindex="2" value="" aria-required="true" required="">
                    </fieldset>
                </form>
            </div>
            <a class="tf-button style-1 w208" href="{{route('addtestimonial')}}" wire:navigate><i class="icon-plus"></i>Ajouter nouveau</a>
        </div>
        <div class="wg-table table-product-list">
            <ul class="table-title flex gap20 mb-14">
                <li>
                    <div class="body-title">Image et auteur</div>
                </li>
                <li>
                    <div class="body-title">Bénéficiaire</div>
                </li>
                <li>
                    <div class="body-title">Extrait</div>
                </li>
                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @foreach ($testimonials as $testimonial)
                    <li class="product-item gap14">
                        <div class="image no-bg">
                            @if($testimonial->image)
                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="" class="small-image">
                            @endif
                        </div>
                        <div class="flex items-center justify-between gap20 flex-grow">
                            <div class="name">
                                <span class="body-title-2">{{$testimonial->author}}</span>
                            </div>
                            <div class="body-text">
                                {{$testimonial->beneficiary}}
                            </div>
                            <div class="body-text">
                                {{ Str::limit($testimonial->short, 30) }}
                            </div>
                            <div class="list-icon-function">
                                <div class="item eye">
                                    <a href=""><i class="icon-eye"></i></a>
                                </div>
                                <div class="item edit">
                                    <a href="{{ route('edittestimonial', ['id' => $testimonial->id]) }}"><i class="icon-edit-3"></i></a>
                                </div>
                                <div class="item trash">
                                    <i class="icon-trash-2" onclick="confirmDelete({{ $testimonial->id }})"></i>                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $testimonials->links('pagination::bootstrap-4') }}
        </div>
    </div>
    @push('scripts')
        <script>
            function confirmDelete(testimonialId) {
                Swal.fire({
                    title: 'Es-tu sûr ?',
                    text: 'Une fois supprimé, ce témoignage ne pourra pas être récupéré !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer!',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                            Livewire.dispatch('delete', { id: testimonialId });
                            Swal.fire(
                                'Supprimé!',
                                'Le témoignage a été supprimé avec succès.',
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


