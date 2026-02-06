
<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Liste partenaire</h3>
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
                <div class="text-tiny">Liste de partenaire</div>
            </li>
        </ul>
    </div>
    <!-- product-list -->
    <div class="wg-box">
        <div class="title-box">
            <i class="icon-coffee"></i>
            <div class="body-text"> Vous avez la possible sur cette page de voir la liste des partenaires, de l'éditer, de le suprrimer etc..</div>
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
            <a class="tf-button style-1 w208" href="{{route('addpartnership')}}"><i class="icon-plus"></i>Add new</a>
        </div>
        <div class="wg-table ">
            <ul class="table-title flex gap20 mb-14">
                <li>
                    <div class="body-title">Image et Nom du Partenaire</div>
                </li>

                <li>
                    <div class="body-title">Lien</div>
                </li>

                <li>
                    <div class="body-title">Contact Info</div>
                </li>

                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @foreach ($partnerships as $partnership)
                    <li class="product-item gap14">
                        <div class="image no-bg">
                            <img src="{{ asset('storage/' . $partnership->image) }}" alt="">
                        </div>
                        <div class="flex items-center justify-between gap20 flex-grow">
                            <div class="name">
                                <a href="{{ $partnership->link }}" class="body-title-2">{{\Illuminate\Support\Str::limit($partnership->name, 30)}} </a>
                            </div>

                            <div class="body-text">
                                @if ($partnership->link)
                                    <a href="{{ $partnership->link }}" target="_blank">{{ $partnership->link }}</a>
                                @else
                                    N/A
                                @endif
                            </div>

                            <div class="body-text">{{\Illuminate\Support\Str::limit($partnership->contact_info, 30)}}</div>

                            <div class="list-icon-function">
                                <div class="item edit">
                                    <a href="{{ route('editpartnership', ['id' => $partnership->id]) }}"><i class="icon-edit-3"></i></a>
                                </div>
                                <div class="item trash">
                                    <i class="icon-trash-2" onclick="confirmDelete({{ $partnership->id }})"></i>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $partnerships->links('pagination::bootstrap-4') }}
        </div>
    </div>
    @push('scripts')
        <script>
            function confirmDelete(partnershipId) {
                Swal.fire({
                    title: 'Es-tu sûr ?',
                    text: 'Une fois supprimé, ce partenaire ne pourra pas être récupéré !',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer!',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (typeof Livewire !== 'undefined' && typeof Livewire.dispatch === 'function') {
                            Livewire.dispatch('delete', { id: partnershipId });
                            Swal.fire(
                                'Supprimé!',
                                'Le partenaire a été supprimé avec succès.',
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


