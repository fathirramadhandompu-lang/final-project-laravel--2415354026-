<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP System</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>

    <style>
        .sidebar-collapsed { width: 5rem !important; }
        .sidebar-collapsed .sidebar-label { display: none; }
        .sidebar-collapsed .sidebar-logo { display: none; }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen text-gray-800 antialiased">

    <aside id="sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col min-h-screen transition-all duration-300 flex-shrink-0">
        <div class="px-4 py-4 flex items-center justify-between sidebar-header">
            <div class="sidebar-logo font-bold text-xl tracking-wider text-gray-900 flex items-center gap-2">
                <span class="text-indigo-600 text-2xl">⬢</span> ERP SYSTEM
            </div>
            <button id="sidebar-toggle" class="text-gray-400 hover:text-gray-600">
                <span class="iconify" data-icon="material-symbols:grid-layout-side-outline" style="font-size: 32px;"></span>
            </button>
        </div>

       <nav class="flex-1 px-4 mt-4 space-y-2">
          <a href="{{ url('/') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200 {{ Request::is('/') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <span class="iconify flex-shrink-0" data-icon="material-symbols:dashboard-outline" style="font-size: 22px;"></span>
        <span class="sidebar-label text-sm truncate">Dashboard</span>
        </a>
          <a href="{{ url('/customers') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200 {{ Request::is('customers*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <span class="iconify flex-shrink-0" data-icon="ic:baseline-people" style="font-size: 22px;"></span>
        <span class="sidebar-label text-sm truncate">Customers</span>
         </a>
         <a href="{{ url('/services') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200 {{ Request::is('services*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <span class="iconify flex-shrink-0" data-icon="mdi:cube" style="font-size: 22px;"></span>
        <span class="sidebar-label text-sm truncate">Services</span>
         </a>
    <a href="{{ url('/subscription') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200 {{ Request::is('subscription*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <span class="iconify flex-shrink-0" data-icon="material-symbols:note-rounded" style="font-size: 22px;"></span>
        <span class="sidebar-label text-sm truncate">Subscription</span>
    </a>
</nav>

        <div class="p-4 border-t border-gray-100">
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-gray-500 hover:text-red-600 rounded-lg">
                <span class="iconify" data-icon="material-symbols:logout" style="font-size: 24px;"></span>
                <span class="sidebar-label">Sign Out</span>
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <main class="flex-1 overflow-y-auto p-8 bg-gray-50">
            <div class="max-w-7xl mx-auto">
                {{ $slot }} </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebar-toggle');
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('sidebar-collapsed');
                const header = sidebar.querySelector('.sidebar-header');
                header.classList.toggle('justify-between');
                header.classList.toggle('justify-center');
            });
        });
    </script>
</body>
</html>