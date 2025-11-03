<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <div class="overflow-x-auto">
            @if (session('success'))
            <div id="alert-success"
                class="mb-4 flex items-center justify-between bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-md"
                role="alert">
                <div>
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
                <button onclick="document.getElementById('alert-success').remove()"
                    class="text-green-700 hover:text-green-900 font-bold px-2">
                    ×
                </button>
            </div>

            @elseif (session('error'))
                <div id="alert-error"
                    class="mb-4 flex items-center justify-between bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-md"
                    role="alert">
                    <div>
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                    <button onclick="document.getElementById('alert-error').remove()"
                        class="text-red-700 hover:text-red-900 font-bold px-2">
                        ×
                    </button>
                </div>
            @endif


            <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari produk..." 
                    class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button 
                    type="submit" 
                    class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Cari
                </button>
            </form>

        </div>
    </div>


    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">
                <a href="{{ route('product-create') }}">
                    <button
                        class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                        Add Product Data
                    </button>
                </a>
        <!-- Export Data -->
        <div class="relative inline-block text-left">
            <button id="exportButton"
                class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 flex items-center">
                Eksport sebagai
                <svg class="w-4 h-4 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <!-- Dropdown menu -->
            <div id="exportMenu"
                class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                <a href="{{ route('product-export-pdf') }}"
                class="block px-4 py-2 text-gray-700 hover:bg-green-100 hover:text-green-700 transition">PDF</a>
                <a href="{{ route('product-export-jpg') }}"
                class="block px-4 py-2 text-gray-700 hover:bg-green-100 hover:text-green-700 transition">JPG</a>
                <a href="{{ route('product-export-excel') }}"
                    class="block px-4 py-2 text-gray-700 hover:bg-green-100 hover:text-green-700 transition">Excel</a>
            </div>
            </div>

            <script>
            const exportButton = document.getElementById('exportButton');
            const exportMenu = document.getElementById('exportMenu');

            exportButton.addEventListener('click', () => {
                exportMenu.classList.toggle('hidden');
            });

            // Tutup dropdown saat klik di luar area menu
            window.addEventListener('click', (e) => {
                if (!exportButton.contains(e.target) && !exportMenu.contains(e.target)) {
                exportMenu.classList.add('hidden');
                }
            });
            </script>


            <table class="min-w-full mt-4 border border-collapse border-gray-200">
                <thead>
                       <tr>
                            <th class="px-4 py-2 border border-gray-300">
                            <a href="?sort_by=id&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">
                                ID
                            </a>
                            </th>
                            <th class="px-4 py-2 border border-gray-300">
                            <a href="?sort_by=product_name&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">
                                Product Name
                            </a>
                            <th class="px-4 py-2 border border-gray-300">
                                <a href="?sort_by=unit&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">Unit</a>
                            </th>
                            <th class="px-4 py-2 border border-gray-300">
                                <a href="?sort_by=type&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">Desc</a>
                            </th>
                            <th class="px-4 py-2 border border-gray-300">
                                <a href="?sort_by=information&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">Barang Masuk</a>
                            </th>
                            <th class="px-4 py-2 border border-gray-300">
                                <a href="?sort_by=qty&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">Stock</a>
                            </th>
                            <th class="px-4 py-2 border border-gray-300">
                                <a href="?sort_by=producer&direction={{ request('direction') == 'asc' ? 'desc' : 'asc' }}">Supplier</a>
                            </th>
                            <th class="px-4 py-2 border border-gray-300">Aksi</th>
                        </tr>   
                </thead>

                <tbody>
                    @forelse ($data as $item)
                        <tr class="bg-white">
                            <td class="px-4 py-2 border border-gray-200">{{ $item->id }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->product_name }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->desc }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->barang_masuk }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->stock }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->supplier }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-detail', $item->id) }}"
                                    class="px-2 text-blue-600 hover:text-blue-800">Detail
                                </a>
                                <a href="{{ route('product-edit', $item->id) }}"
                                    class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                                {{-- <button class="px-2 text-red-600 hover:text-red-800"
                                    onclick="confirmDelete('{{ $item->id }}', '{{ route('product-delete', $item->id) }}')">
                                    Hapus
                                </button> --}}
                                 <button class="px-2 text-red-600 hover:text-red-800"
                                    onclick="confirmDelete('{{ route('product-deleted', $item->id) }}')">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-2xl font-bold text-red-600">
                                No products found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{-- pagination --}}
             {{-- <div class="mt-4">
                {{ $data->links() }}
            </div> --}}
              <div class="mt-4">
                {{ $data->appends(['search'=>request('search')])->links() }}
            </div>
        </div>

    </div>


    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                // Buat form delete secara dinamis
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;


                // Tambahkan CSRF token
                let csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);


                // Tambahkan method spoofing untuk DELETE
                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);


                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</x-app-layout>
