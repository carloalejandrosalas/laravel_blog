<x-layout class="subscribers-index">
    <h1>Subscribers</h1>
    <ul>
        @foreach ($subscribers as $subscriber)
            <li>{{ $subscriber->email }}</li>
        @endforeach
    </ul>
</x-layout>
