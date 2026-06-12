@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
        <div class="sticky top-24 bg-gray-100 aspect-[3/4]">
            <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?q=80&w=600' }}" class="w-full h-full object-cover">
        </div>

        <div class="md:pl-6">
            <span class="text-xs text-amber-600 font-medium uppercase tracking-widest">{{ $product->nectar_source }} Honey</span>
            <h1 class="text-3xl md:text-4xl font-light tracking-wide mt-2 text-gray-900">{{ $product->name }}</h1>
            <p class="text-xl font-light mt-2 text-gray-800">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

            <div class="border-t border-b border-gray-200 my-8 py-4 flex justify-between text-xs text-gray-500 uppercase tracking-wider">
                <span>Volume: {{ $product->weight }}</span>
                <span>In Stock: {{ $product->stock }} units</span>
            </div>

            <div class="text-sm text-gray-600 leading-relaxed space-y-4 mb-8">
                <p>{{ $product->description }}</p>
            </div>

            <button class="w-full bg-[#111111] text-white uppercase text-xs tracking-[0.2em] py-4 hover:bg-amber-700 transition duration-300">
                Add to Bag
            </button>
        </div>
    </div>
</div>
@endsection