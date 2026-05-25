<x-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Subscriptions Management</h1>
            <p class="text-sm text-gray-500">Manage customer packages and network status</p>
        </div>
        <button onclick="toggleModal('addSubModal')" class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium text-sm shadow-sm transition">
            + New Subscription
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
                    <th class="py-3.5 px-6">Sub ID</th>
                    <th class="py-3.5 px-6">Customer</th>
                    <th class="py-3.5 px-6">Service Package</th>
                    <th class="py-3.5 px-6">Start Date</th>
                    <th class="py-3.5 px-6">End Date</th>
                    <th class="py-3.5 px-6">Status</th>
                    <th class="py-3.5 px-6 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse ($subscriptions as $sub)
                <tr class="hover:bg-gray-50/50 transition">
                    <td class="py-4 px-6 text-gray-500 font-mono text-xs">#{{ $sub['id'] ?? '-' }}</td>
                    <td class="py-4 px-6 font-medium text-gray-900">{{ $sub['customer']['name'] ?? 'Unknown' }}</td>
                    <td class="py-4 px-6 text-gray-600 font-medium">{{ $sub['service']['name'] ?? 'Unknown' }}</td>
                    <td class="py-4 px-6 text-gray-500">{{ isset($sub['start_date']) ? date('d M Y', strtotime($sub['start_date'])) : '-' }}</td>
                    <td class="py-4 px-6 text-gray-500">{{ isset($sub['end_date']) ? date('d M Y', strtotime($sub['end_date'])) : '-' }}</td>
                    <td class="py-4 px-6">
                        @switch(strtolower($sub['status'] ?? ''))
                            @case('active') <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span> @break
                            @case('trial') <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Trial</span> @break
                            @case('isolir') <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">Isolir</span> @break
                            @case('dismantle') <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Dismantle</span> @break
                            @default <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>
                        @endswitch
                    </td>
                    
                    <td class="py-4 px-6 text-center relative whitespace-nowrap">
                        <div class="inline-block text-left relative">
                            <button onclick="toggleDropdown(event, this)" class="text-gray-500 hover:text-gray-800 font-bold px-3 py-1 text-xl rounded hover:bg-gray-100 focus:outline-none transition">
                                ≡
                            </button>
                            <div class="dropdown-menu hidden absolute right-0 mt-2 w-44 rounded-xl shadow-xl bg-white border border-gray-200 ring-1 ring-black ring-opacity-5 z-50 overflow-hidden py-1 text-left">
                                <form action="{{ url('/subscriptions/'.$sub['id'].'/activate') }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Active
                                    </button>
                                </form>
                                <form action="{{ url('/subscriptions/'.$sub['id'].'/deactivate') }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Deactive
                                    </button>
                                </form>
                                <form action="{{ url('/subscriptions/'.$sub['id'].'/trial') }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Trial
                                    </button>
                                </form>
                                <form action="{{ url('/subscriptions/'.$sub['id'].'/isolir') }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-3">
                                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Isolir
                                    </button>
                                </form>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form action="{{ url('/subscriptions/'.$sub['id'].'/dismantle') }}" method="POST" onsubmit="return confirm('Dismantle this subscription?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-3 font-medium">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Dismantle
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-gray-400 italic">No subscription logs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="addSubModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">New Subscription</h3>
                <button onclick="toggleModal('addSubModal')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
            </div>
            <form action="{{ url('/subscriptions') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Customer</label>
                    <select name="customer_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                        @foreach($customers as $c)
                            <option value="{{ $c['customer_id'] ?? $c['id'] }}">{{ $c['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Service</label>
                    <select name="service_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                        @foreach($services as $s)
                            <option value="{{ $s['service_id'] ?? $s['id'] }}">{{ $s['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Start Date</label>
                        <input type="date" name="start_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">End Date</label>
                        <input type="date" name="end_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal('addSubModal')" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg text-sm font-medium shadow-sm">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleDropdown(event, button) {
            event.stopPropagation();
            document.querySelectorAll('.dropdown-menu').forEach(menu => { if (menu !== button.nextElementSibling) menu.classList.add('hidden'); });
            button.nextElementSibling.classList.toggle('hidden');
        }
        window.addEventListener('click', function() { document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.add('hidden')); });
        function toggleModal(id) {
            const m = document.getElementById(id);
            m.classList.toggle('hidden'); m.classList.toggle('flex');
        }
    </script>
</x-layout>