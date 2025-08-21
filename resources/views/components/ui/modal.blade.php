@props(['id'])

<div
    x-data="{ show: false }"
    x-show="show"
    x-on:open-modal.window="if ($event.detail.id === '{{ $id }}') show = true"
    x-on:close-modal.window="show = false"
    x-transition.opacity
    x-cloak
    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
>
    <div @click.outside="show = false" class="bg-white w-full max-w-md rounded-lg p-6 shadow-xl">
        {{ $slot }}
    </div>
</div>
