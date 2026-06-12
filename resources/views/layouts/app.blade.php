<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NÉCTAR - Premium Honey Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.02em;
        }
    </style>
</head>

<body class="bg-[#FAFAFA] text-[#111111]">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-light tracking-widest font-serif">NÉCTAR</a>
        <div class="hidden md:flex space-x-8 text-sm uppercase tracking-widest font-medium">
            <a href="#" class="hover:text-amber-600 transition">Shop All</a>
            <a href="#" class="hover:text-amber-600 transition">Our Story</a>
            <a href="#" class="hover:text-amber-600 transition">Benefits</a>
        </div>
        <div class="flex space-x-4 text-sm font-medium">
            <a href="#" class="uppercase tracking-wider">Cart (0)</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-100 py-12 px-6 text-center text-xs tracking-widest text-gray-400 uppercase">
        © 2026 NÉCTAR Honey Atelier. All Rights Reserved.
    </footer>

</body>

</html>