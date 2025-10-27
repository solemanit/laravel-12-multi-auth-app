<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Multi-Auth System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="min-h-screen bg-gradient-to-br from-blue-500 to-purple-600">
        <div class="container px-4 py-16 mx-auto">
            <!-- Header -->
            <div class="mb-12 text-center">
                <h1 class="mb-4 text-5xl font-bold text-white">Welcome to Multi-Auth System</h1>
                <p class="text-xl text-blue-100">Advanced Laravel Authentication with Role-Based Access Control</p>
            </div>

            <!-- Auth Buttons -->
            <div class="flex justify-center mb-16 space-x-4">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="px-8 py-3 font-semibold text-blue-600 transition bg-white rounded-lg shadow-lg hover:bg-blue-50">
                        Go to Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-8 py-3 font-semibold text-white transition bg-red-500 rounded-lg shadow-lg hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-3 font-semibold text-blue-600 transition bg-white rounded-lg shadow-lg hover:bg-blue-50">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-8 py-3 font-semibold text-white transition bg-green-500 rounded-lg shadow-lg hover:bg-green-600">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Features Grid -->
            <div class="grid max-w-6xl grid-cols-1 gap-8 mx-auto md:grid-cols-3">
                <div class="p-8 bg-white rounded-lg shadow-xl">
                    <h3 class="mb-2 text-xl font-bold text-gray-900">Secure Authentication</h3>
                    <p class="text-gray-600">Advanced security with Laravel Breeze and role-based access control</p>
                </div>

                <div class="p-8 bg-white rounded-lg shadow-xl">
                    <h3 class="mb-2 text-xl font-bold text-gray-900">Multi-Role System</h3>
                    <p class="text-gray-600">Separate dashboards for Admin and User roles with proper authorization</p>
                </div>

                <div class="p-8 bg-white rounded-lg shadow-xl">
                    <h3 class="mb-2 text-xl font-bold text-gray-900">User Management</h3>
                    <p class="text-gray-600">Admin can manage users, activate/deactivate accounts, and view statistics</p>
                </div>
            </div>

            <!-- Test Credentials -->
            <div class="max-w-2xl p-8 mx-auto mt-16 bg-white rounded-lg shadow-xl">
                <h3 class="mb-4 text-2xl font-bold text-gray-900">Test Credentials</h3>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="pl-4 border-l-4 border-red-500">
                        <h4 class="mb-2 font-bold text-red-600">Admin Account</h4>
                        <p class="text-sm text-gray-600">Email: <span class="font-mono">admin@example.com</span></p>
                        <p class="text-sm text-gray-600">Password: <span class="font-mono">password</span></p>
                    </div>
                    <div class="pl-4 border-l-4 border-blue-500">
                        <h4 class="mb-2 font-bold text-blue-600">User Account</h4>
                        <p class="text-sm text-gray-600">Email: <span class="font-mono">user@example.com</span></p>
                        <p class="text-sm text-gray-600">Password: <span class="font-mono">password</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
