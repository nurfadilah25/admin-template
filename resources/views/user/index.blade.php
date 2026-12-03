<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
