<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold leading-tight text-gray-800">
            {{ __('Product Dashboard') }}
        </h2>
    </x-slot>

    <div class="container mx-auto p-6">
        <!-- Header tombol -->
        <div class="flex justify-between items-center mb-6">
            <!-- Kiri: Tambah produk -->
            <a href="{{ route('product-create') }}">
                <button class="px-5 py-3 text-white bg-green-600 hover:bg-green-700 rounded-xl shadow-md transition">
                    + Add Product
                </button>
            </a>

            <!-- Kanan: Export -->
            <div class="flex space-x-3">
                <a href="{{ route('export.excel') }}">
                    <button class="px-5 py-3 text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-md transition">
                        Export Excel
                    </button>
                </a>

                <a href="{{ route('export.pdf') }}">
                    <button class="px-5 py-3 text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-md transition">
                        Export PDF
                    </button>
                </a>

                <a href="{{ route('export.png') }}">
                    <button class="px-5 py-3 text-white bg-yellow-500 hover:bg-yellow-600 rounded-xl shadow-md transition">
                        Export PNG
                    </button>
                </a>
            </div>
        </div>

        <!-- Tabel produk -->
        <div class="bg-white shadow-md rounded-xl p-4 overflow-x-auto">
            <table id="productTable" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Product Name</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Unit</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Type</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Information</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Qty</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Producer</th>
                        <th class="px-4 py-2 text-center text-xs font-semibold text-gray-600 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($data as $product)
                        <tr>
                            <td class="px-4 py-2">{{ $product->id }}</td>
                            <td class="px-4 py-2">{{ $product->product_name }}</td>
                            <td class="px-4 py-2">{{ $product->unit }}</td>
                            <td class="px-4 py-2">{{ $product->type }}</td>
                            <td class="px-4 py-2">{{ $product->information }}</td>
                            <td class="px-4 py-2">{{ $product->qty }}</td>
                            <td class="px-4 py-2">{{ $product->producer }}</td>
                            <td class="px-4 py-2 text-center">
                                <a href="{{ route('product-edit', $product->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a> |
                                <a href="{{ route('product-detail', $product->id) }}" class="text-green-600 hover:text-green-800">View</a> |
                                <button onclick="confirmDelete({{ $product->id }}, '{{ route('product-delete', $product->id) }}')" class="text-red-600 hover:text-red-800">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- alert section -->
    @if (session('success'))
        <div class="max-w-3xl mx-auto mt-4">
            <div class="flex items-center justify-between p-4 text-green-800 bg-green-100 border border-green-300 rounded-lg shadow-sm">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove();" class="text-green-600 hover:text-green-900">&times;</button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-3xl mx-auto mt-4">
            <div class="flex items-center justify-between p-4 text-red-800 bg-red-100 border border-red-300 rounded-lg shadow-sm">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove();" class="text-red-600 hover:text-red-900">&times;</button>
            </div>
        </div>
    @endif

    <!-- data tables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.tailwindcss.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.tailwindcss.min.js"></script>

    <style>
        /* Dropdown show entries */
        select[name="productTable_length"] {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: white;
            background-image: url("data:image/svg+xml;utf8,<svg fill='gray' height='10' width='10' xmlns='http://www.w3.org/2000/svg'><polygon points='0,0 10,0 5,7'/></svg>");
            background-repeat: no-repeat;
            background-position: right 0.7rem center;
            background-size: 0.65rem;
            padding-right: 1.8rem !important;
        }

        /* Pagination Styling */
        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: 1px solid #d1d5db !important;
            background-color: #f9fafb !important;
            border-radius: 0.5rem;
            padding: 6px 12px !important;
            margin: 0 3px !important;
            font-size: 0.875rem;
            color: #374151 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #22c55e !important;
            color: white !important;
            border: 1px solid #22c55e !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #e5e7eb !important;
        }
    </style>

    <script>
        $(document).ready(function() {
            const table = $('#productTable').DataTable({
                pageLength: 2,
                lengthMenu: [2, 5, 10, 50, 100],
                ordering: true,
                searching: true,
                dom:
                    "<'flex flex-col md:flex-row justify-between items-center mb-4'<'flex items-center space-x-2'l><'mt-2 md:mt-0'f>>" +
                    "<'overflow-x-auto'tr>" +
                    "<'flex flex-col md:flex-row justify-between items-center mt-4 space-y-2 md:space-y-0'<'text-gray-600 text-sm'i><'flex items-center space-x-2'p>>",
                language: {
                    search: "",
                    searchPlaceholder: "Search product...",
                    lengthMenu: "Show _MENU_ per page",
                    info: "Showing <span class='font-semibold'>_START_</span>–<span class='font-semibold'>_END_</span> of <span class='font-semibold'>_TOTAL_</span> products",
                    paginate: {
                        previous: "Prev",
                        next: "Next"
                    }
                }
            });

            $('select[name="productTable_length"]').addClass(
                'border border-gray-300 rounded-lg px-3 py-1 text-sm focus:ring-2 focus:ring-green-500 focus:outline-none'
            );
            $('input[type="search"]').addClass(
                'border border-gray-300 rounded-lg px-3 py-1 text-sm bg-white focus:ring-2 focus:ring-green-500 focus:outline-none'
            );

            // hide alert ( 3 detik )
            setTimeout(() => {
                document.querySelectorAll('.bg-green-100, .bg-red-100').forEach(el => {
                    el.style.transition = "opacity 0.5s ease";
                    el.style.opacity = "0";
                    setTimeout(() => el.remove(), 500);
                });
            }, 3000);
        });

        function confirmDelete(id, deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;

                let csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);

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
