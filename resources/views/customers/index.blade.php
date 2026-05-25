<x-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Customers Management</h1>
            <p class="text-sm text-gray-500">Manage your client records and account status</p>
        </div>
        <button onclick="toggleModal('addCustomerModal')" class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium text-sm shadow-sm transition">
            + Add New Customer
        </button>
    </div>

    @if(session('toast_success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg text-sm shadow-sm">
            {{ session('toast_success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-visible">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-xs font-semibold text-gray-500 bg-gray-50/70">
                    <th class="py-3.5 px-6">ID</th>
                    <th class="py-3.5 px-6">Name</th>
                    <th class="py-3.5 px-6">Email / Phone</th>
                    <th class="py-3.5 px-6">Address</th>
                    <th class="py-3.5 px-6">Status</th>
                    <th class="py-3.5 px-6 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse ($customers as $customer)
                @php $cId = $customer['customer_id'] ?? $customer['id'] ?? 0; @endphp
                <tr class="hover:bg-gray-50/50 transition">
                    <td class="py-4 px-6 text-gray-500 font-mono text-xs">#{{ $cId }}</td>
                    <td class="py-4 px-6 font-medium text-gray-900">{{ $customer['name'] ?? '-' }}</td>
                    <td class="py-4 px-6 text-gray-500">
                        <div>{{ $customer['email'] ?? '-' }}</div>
                        <div class="text-xs text-gray-400">{{ $customer['phone'] ?? '-' }}</div>
                    </td>
                    <td class="py-4 px-6 text-gray-500 max-w-xs truncate">{{ $customer['address'] ?? '-' }}</td>
                    <td class="py-4 px-6">
                        @if($customer['status'] ?? false)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>
                        @endif
                    </td>
                    
                    <td class="py-4 px-6 text-center relative whitespace-nowrap">
                        <div class="inline-block text-left relative">
                            <button onclick="toggleDropdown(event, this)" class="text-gray-400 hover:text-gray-700 font-bold px-3 py-1 text-xl rounded hover:bg-gray-100 focus:outline-none transition">
                                ≡
                            </button>
                            <div class="dropdown-menu hidden absolute right-0 mt-2 w-44 rounded-xl shadow-xl bg-white border border-gray-200 ring-1 ring-black ring-opacity-5 z-50 overflow-hidden py-1 text-left">
                                <form action="{{ url('/customers/'.$cId.'/activate') }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Active
                                    </button>
                                </form>

                                <form action="{{ url('/customers/'.$cId.'/deactivate') }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3">
                                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        Deactivate
                                    </button>
                                </form>

                                <button type="button" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Edit
                                </button>

                                <div class="border-t border-gray-100 my-1"></div>

                                <form action="{{ url('/customers/'.$cId) }}" method="POST" onsubmit="return confirm('Delete this customer?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-3 font-medium">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-400 italic">No customers data found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="addCustomerModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Add New Customer</h3>
                <button onclick="toggleModal('addCustomerModal')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
            </div>
            <form action="{{ url('/customers') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Customer ID</label>
                    <input type="number" name="customer_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Customer Name</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Phone Number</label>
                    <input type="text" name="phone" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Address</label>
                    <textarea name="address" rows="2" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-gray-500"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal('addCustomerModal')" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg text-sm font-medium shadow-sm">Save Customer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleDropdown(event, button) {
            event.stopPropagation();
            const currentMenu = button.nextElementSibling;
            document.querySelectorAll('.dropdown-menu').forEach(menu => { if (menu !== currentMenu) menu.classList.add('hidden'); });
            currentMenu.classList.toggle('hidden');
        }
        window.addEventListener('click', () => { document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.add('hidden')); });
        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.classList.toggle('hidden'); modal.classList.toggle('flex');
        }
    </script>
</x-layout>