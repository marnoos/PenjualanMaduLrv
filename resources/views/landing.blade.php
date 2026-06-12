@extends('layouts.app')

@section('content')
<section class="relative h-[85vh] bg-gray-900 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-60" style="background-image: url('https://images.unsplash.com/photo-1587049352846-4a222e784d38?q=80&w=1600');"></div>
    <div class="relative z-10 text-center text-white px-4">
        <span class="text-xs uppercase tracking-[0.3em] font-light block mb-3">Pure, Raw & Filtered</span>
        <h1 class="text-5xl md:text-7xl font-light font-serif tracking-wide mb-6">Nature's Liquid Gold</h1>
        <a href="#collection" class="inline-block border border-white text-white uppercase text-xs tracking-[0.2em] px-8 py-3 hover:bg-white hover:text-black transition duration-300">
            Explore Collection
        </a>
    </div>
</section>

<section id="collection" class="max-w-7xl mx-auto px-6 py-20">
    <div class="flex justify-between items-end mb-12">
        <div>
            <span class="text-xs text-gray-400 uppercase tracking-widest">Selected Essence</span>
            <h2 class="text-2xl font-light uppercase tracking-wider mt-1">The Honey Edit</h2>
        </div>
        <a href="#" class="text-xs uppercase tracking-wider border-b border-black pb-1 hover:text-gray-500 transition">View All</a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-10">
        @forelse($products as $product)
        <div class="group relative">
            <a href="{{ route('product.show', $product->slug) }}">
                <div class="aspect-[3/4] w-full bg-gray-100 overflow-hidden mb-4">
                    <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?q=80&w=600' }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="flex justify-between items-start text-sm">
                    <div>
                        <h3 class="font-normal text-gray-900">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $product->nectar_source }} — {{ $product->weight }}</p>
                    </div>
                    <p class="font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </a>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-400 text-sm">
            Belum ada produk yang tersedia. Silakan isi seeder terlebih dahulu.
        </div>
        @endforelse
    </div>
</section>
@endsection