<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }
    </script>
    @livewireStyles
</head>
<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white transform -translate-x-full md:translate-x-0 transition duration-300 z-50">

        @php $currentUser = Auth::user(); @endphp
        <div class="p-6 text-2xl font-bold border-b border-gray-700">
            {{ $currentUser && $currentUser->role === 'user' ? 'User Panel' : '🚀 Admin Panel' }}
        </div>

        @if ($currentUser && $currentUser->role === 'user')
            <div class="px-4 py-4 border-b border-gray-700">
                <div class="flex items-center gap-3">
                    <img src="{{ $currentUser->profile_photo ? asset('storage/' . $currentUser->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($currentUser->name) . '&background=64748b&color=fff' }}" class="w-12 h-12 rounded-full object-cover border border-white/20" alt="Avatar">
                    <div>
                        <p class="font-semibold text-sm">{{ $currentUser->name }}</p>
                        <p class="text-xs text-gray-400">{{ $currentUser->email }}</p>
                    </div>
                </div>
            </div>

            <nav class="mt-6 space-y-2 px-4">
                <a href="/user-attendance" class="block py-2 px-4 rounded-lg hover:bg-gray-700 {{ request()->is('user-attendance*') ? 'bg-gray-700' : '' }}">Attendance</a>
                <a href="/user-profile" class="block py-2 px-4 rounded-lg hover:bg-gray-700 {{ request()->is('user-profile*') ? 'bg-gray-700' : '' }}">Profile</a>
                <a href="/logout" class="block py-2 px-4 rounded-lg hover:bg-gray-700 text-red-400">Logout</a>
            </nav>
        @else
            <nav class="mt-6 space-y-2 px-4">
                <a href="#" class="block py-2 px-4 rounded-lg hover:bg-gray-700">🏠 Dashboard</a>
                <a href="/user" class="block py-2 px-4 rounded-lg hover:bg-gray-700">👤 Users</a>
                <a href="/position" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Position</a>
                <a href="/employee" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Employee</a>
                <a href="/payroll" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Payroll</a>
                <a href="/attendance" class="block py-2 px-4 rounded-lg hover:bg-gray-700"> Attendance</a>
                <a href="/logout" class="block py-2 px-4 rounded-lg hover:bg-gray-700 text-red-500"> Logout</a>
            </nav>
        @endif
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col md:ml-64">

        <!-- Navbar -->
        <header class="bg-white shadow p-4 flex items-center justify-between">
            <button onclick="toggleSidebar()" class="md:hidden text-gray-700">
                ☰
            </button>

            <h1 class="text-xl font-semibold">Dashboard</h1>

            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Hi, {{ $currentUser?->name ?? 'Guest' }}</span>
                @if ($currentUser)
                    <img src="{{ $currentUser->profile_photo ? asset('storage/' . $currentUser->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($currentUser->name) . '&background=64748b&color=fff' }}" class="w-10 h-10 rounded-full object-cover" alt="Avatar">
                @endif
            </div>
        </header>

        <!-- Content -->
        <main class="p-6 overflow-y-auto">

            

          
            @yield('content')

        </main>
    </div>

</div>
@livewireScripts
</body>
</html>