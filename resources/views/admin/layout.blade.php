<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LOLOTINK Admin</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-black text-white flex">

<!-- BACKGROUND -->
<div class="fixed inset-0 -z-10 bg-gradient-to-br from-black via-gray-900 to-black"></div>

<!-- SIDEBAR -->
<aside class="w-64 h-screen bg-white/5 border-r border-white/10 p-6">

    <h1 class="text-2xl mb-10 tracking-widest">
        LOLOTINK
    </h1>

    <nav class="space-y-4 text-sm">

        <a href="{{ route('dashboard') }}"
           class="block text-gray-300 hover:text-white">
           Dashboard
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="block text-gray-300 hover:text-white">
           Bookings
        </a>

        <a href="{{ route('admin.artists.index') }}"
           class="block text-gray-300 hover:text-white">
           Artists
        </a>

        <a href="{{ route('admin.gallery.index') }}"
           class="block text-gray-300 hover:text-white">
           Gallery
        </a>

        <a href="{{ route('admin.news.index') }}"
           class="block text-gray-300 hover:text-white">
           News
        </a>

        <a href="{{ route('admin.messages.index') }}"
           class="block text-gray-300 hover:text-white">
           Messages
        </a>

        <hr class="border-white/10 my-6">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="text-red-400 hover:text-red-500">
                Logout
            </button>
        </form>

    </nav>

</aside>

<!-- CONTENT -->
<main class="flex-1 p-10">
    @yield('content')
</main>

</body>
</html>