<div>
    <form class="form-search flex-grow" wire:submit.prevent="updatedSearch">
        <fieldset class="name">
            <input type="text" wire:model.lazy="search" placeholder="Search here..." class="show-search" tabindex="2" aria-required="true" required="">
        </fieldset>
    </form>
</div>
