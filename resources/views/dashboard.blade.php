<x-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
            <p class="text-sm text-gray-500">Real-time data integration from API Port 8001</p>
        </div>
        <button class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium shadow-sm transition flex items-center gap-2 text-sm">
            <span>+</span> Add Data
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-xs font-semibold text-gray-500 bg-gray-50/70">
                    <th class="py-3.5 px-6">Customer ID</th>
                    <th class="py-3.5 px-6">Customer Name</th>
                    <th class="py-3.5 px-6">Email</th>
                    <th class="py-3.5 px-6">Address</th>
                    <th class="py-3.5 px-6">Status</th>
                    <th class="py-3.5 px-6 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                
                @forelse ($customers as $customer)
                <tr class="hover:bg-gray-50/50 transition">
                    <td class="py-4 px-6 text-gray-500 font-mono text-xs">
                        {{ $customer['customer_id'] ?? $customer['id'] ?? '-' }}
                    </td>
                    <td class="py-4 px-6 font-medium text-gray-900">
                        {{ $customer['name'] ?? '-' }}
                    </td>
                    <td class="py-4 px-6 text-gray-500">
                        {{ $customer['email'] ?? '-' }}
                    </td>
                    <td class="py-4 px-6 text-gray-500">
                        {{ $customer['address'] ?? '-' }}
                    </td>
                    <td class="py-4 px-6">
                        @if(($customer['status'] ?? false) === true || ($customer['status'] ?? '') === 'active' || ($customer['status'] ?? '') === 'Aktif')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-center">
                        <button class="text-gray-400 hover:text-gray-600 font-bold px-2 text-lg">≡</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-400 italic">
                        Data kosong atau gagal memuat data dari API port 8001.
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</x-layout>