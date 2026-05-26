@extends('admin.layout')

@section('content')

@php
    $bookingCount = \App\Models\Booking::count();
    $artistCount = \App\Models\Artist::count();
    $galleryCount = \App\Models\Gallery::count();
    $newsCount = \App\Models\News::count();
    $messageCount = \App\Models\Contact::count();

    $latestBookings = \App\Models\Booking::latest()->take(5)->get();
@endphp

<!-- HEADER -->
<div class="flex justify-between items-center mb-10">

    <div>
        <h1 class="text-3xl font-semibold">Dashboard</h1>
        <p class="text-gray-400 text-sm">
            LOLOTINK Admin Panel
        </p>
    </div>

    <div class="bg-white/5 px-4 py-2 rounded-xl text-sm">
        {{ now()->format('d M Y') }}
    </div>

</div>

<!-- STATS -->
<div class="grid grid-cols-5 gap-6 mb-10">

    <div class="card">
        <p>Bookings</p>
        <h2>{{ $bookingCount }}</h2>
    </div>

    <div class="card">
        <p>Artists</p>
        <h2>{{ $artistCount }}</h2>
    </div>

    <div class="card">
        <p>Gallery</p>
        <h2>{{ $galleryCount }}</h2>
    </div>

    <div class="card">
        <p>News</p>
        <h2>{{ $newsCount }}</h2>
    </div>

    <div class="card">
        <p>Messages</p>
        <h2>{{ $messageCount }}</h2>
    </div>

</div>

<!-- LATEST BOOKINGS -->
<div class="bg-white/5 border border-white/10 rounded-2xl p-6">

    <h2 class="mb-6 text-lg">
        Latest Bookings
    </h2>

    <table class="w-full text-sm">

        <thead class="text-gray-400 border-b border-white/10">
            <tr>
                <th class="pb-3 text-left">Name</th>
                <th class="pb-3 text-left">Phone</th>
                <th class="pb-3 text-left">Style</th>
                <th class="pb-3 text-left">Date</th>
            </tr>
        </thead>

        <tbody class="text-gray-300">

        @foreach($latestBookings as $b)
        <tr class="border-b border-white/5">

            <td class="py-3">{{ $b->name }}</td>

            <td>{{ $b->phone }}</td>

            <td>{{ $b->style }}</td>

            <td>{{ $b->date }}</td>

        </tr>
        @endforeach

        </tbody>

    </table>

</div>

<style>
.card{
    background: linear-gradient(
        to bottom right,
        rgba(255,255,255,0.1),
        rgba(255,255,255,0.03)
    );

    padding:20px;

    border-radius:20px;

    border:1px solid rgba(255,255,255,0.1);
}

.card p{
    color:#aaa;
    font-size:12px;
}

.card h2{
    font-size:28px;
    margin-top:10px;
}
</style>

@endsection