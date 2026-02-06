{{--<div>
    <li>

        <a href="#" wire:click="incrementLikes"><i class="fa fa-heart text-danger"></i> {{ $blog->likes }} Likes</a>
    </li>
</div>--}}

<div>
    <button wire:click="incrementLikes" class="btn btn-link p-0 text-decoration-none">
        <i class="fa fa-heart text-danger"></i>
        <span>{{ $blog->likes }} Likes</span>
    </button>
</div>
