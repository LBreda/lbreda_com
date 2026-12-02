<div class="site-card flex flex-col my-4">
    <div class="site-card-heading flex items-center">
        <h3 class="text-xl">{{ $title }}</h3>
    </div>
    @if($image ?? false)
        <img src="{{ $image }}" alt="{{ $imageAlt }}">
    @endif
    <div class="site-card-body flex-grow">
        {{ $slot }}
    </div>
</div>