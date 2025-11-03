<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container mx-auto mt-5">
                        <h2 class="mb-5 text-2xl font-bold">Create New Product</h2>

                        <x-auth-session-status class="mb-4" :status="session('success')" />

                        <form action="{{ route('product-store') }}" method="POST" class="space-y-4">
                            @csrf <!-- Laravel CSRF protection -->

                            <!-- Product Name -->
                            <div class="form-group">
                                <label for="product_name" class="block text-sm font-medium text-gray-700">Product Name</label>
                                <input type="text" id="product_name" name="product_name"
                                    class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm 
                                           focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    required>
                            </div>

                            <!-- Unit -->
                            <div class="form-group">
                                <label for="unit" class="block text-sm font-medium text-gray-700">Unit</label>
                                <select id="unit" name="unit"
                                    class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm 
                                           focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    required>
                                    <option value="" disabled selected>Select a unit</option>
                                    <option value="kg">Kilogram (kg)</option>
                                    <option value="ltr">Liter (ltr)</option>
                                    <option value="pcs">Pieces (pcs)</option>
                                    <option value="box">Box</option>
                                </select>
                            </div>

                            <!-- Desc -->
                            <div class="form-group">
                                <label for="desc" class="block text-sm font-medium text-gray-700">Desc</label>
                                <input type="text" id="desc" name="desc"
                                    class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm 
                                           focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    required>
                            </div>

                            <!-- Barang Masuk -->
                            <div class="form-group">
                                <label for="barang_masuk" class="block text-sm font-medium text-gray-700">Barang Masuk</label>
                                <textarea id="barang_masuk" name="barang_masuk" rows="3"
                                    class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm 
                                           focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                            </div>

                            <!-- Stock -->
                            <div class="form-group">
                                <label for="stock" class="block text-sm font-medium text-gray-700">Stock</label>
                                <input type="number" id="stock" name="stock"
                                    class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm 
                                           focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    required>
                            </div>

                            <!-- Supplier -->
                            <div class="form-group">
                                <label for="supplier" class="block text-sm font-medium text-gray-700">Supplier</label>
                                <input type="text" id="supplier" name="supplier"
                                    class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm 
                                           focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    required>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white 
                                       bg-indigo-600 border border-transparent rounded-md shadow-sm 
                                       hover:bg-indigo-700 focus:outline-none focus:ring-2 
                                       focus:ring-offset-2 focus:ring-indigo-500">
                                Submit
                            </button>
                        </form>
                    </div>

                    @vite('resources/js/app.js') <!-- Include Vite's JS assets -->
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
