@props(['tab'])

<li class="me-2">
    <a x-on:click="tab = '{{ $tab }}'"
        :class="tab === '{{ $tab }}' ? 'inline-flex items-center justify-center p-4 text-blue-600 border-b-2 border-blue-600 rounded-t-lg cursor-pointer active group' : 'inline-flex items-center justify-center p-4 border-b-2 border-transparent rounded-t-lg cursor-pointer hover:text-gray-600 hover:border-gray-300'">
        {{ $slot }}
    </a>
</li>