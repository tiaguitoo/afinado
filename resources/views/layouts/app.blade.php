<x-layout :vite="true">
    <div class="contentor contentor--estreito seccao">
        @isset($header)
            <div style="margin-bottom:1.5rem">{{ $header }}</div>
        @endisset
        {{ $slot }}
    </div>
</x-layout>
