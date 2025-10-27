<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash-message />
            <!-- Rest of content -->
        </div>
    </div>
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <!-- Welcome Message -->
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="mb-2 text-3xl font-bold">Welcome back, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600">You are logged in as <span
                            class="font-semibold text-blue-600">Administrator</span></p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-4">
                <div class="p-6 mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-900">Total Users</p>
                            <p class="text-3xl font-bold">{{ $totalUsers }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-900">Active Users</p>
                            <p class="text-3xl font-bold">{{ $activeUsers }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-900">Inactive Users</p>
                            <p class="text-3xl font-bold">{{ $inactiveUsers }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-900">Total Admins</p>
                            <p class="text-3xl font-bold">{{ $totalAdmins }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h4 class="mb-4 text-lg font-semibold">Quick Actions</h4>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('admin.users') }}"
                            class="px-6 py-3 text-white transition bg-blue-500 rounded-lg hover:bg-blue-600">
                            Manage Users
                        </a>
                        <a href="{{ route('admin.profile.edit') }}"
                            class="px-6 py-3 text-white transition bg-gray-500 rounded-lg hover:bg-gray-600">
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
