<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Product Detail') }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <div class="overflow-x-auto rounded-lg bg-white p-6 shadow-md">

            <!-- Back button -->
            <a href="{{ route('product-index') }}" 
               class="text-blue-500 hover:underline">← Back</a>

            <div class="mt-4">
                <h3 class="mb-4 text-2xl font-semibold">{{ $product->product_name }}</h3>
                <p><strong>Code:</strong> {{ $product->id }}</p>
                <p><strong>Unit:</strong> {{ $product->unit }}</p>
                <p><strong>Desc:</strong> {{ $product->desc }}</p>
                <p><strong>Barang_Masuk:</strong> {{ $product->barang_masuk }}</p>
                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                <p><strong>Supplier:</strong> {{ $product->supplier }}</p>
            </div>

        </div>
    </div>
</x-app-layout>
