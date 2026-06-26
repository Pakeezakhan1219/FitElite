<x-app-layout>
    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    Admin Dashboard
                </h1>

                <p class="text-gray-500 mt-1">
                    Welcome back, {{ auth()->user()->name }} 👋
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-8">

            <!-- Quick Actions -->
            <h2 class="text-xl font-semibold text-gray-800 mb-4">
                Quick Actions
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

                <button
                    class="bg-blue-600 text-white rounded-xl p-6 shadow hover:bg-blue-700 transition">

                    <h3 class="text-lg font-bold">
                        Add Product
                    </h3>

                    <p class="text-sm mt-2">
                        Coming in Phase 4
                    </p>

                </button>

                <button
                    class="bg-green-600 text-white rounded-xl p-6 shadow hover:bg-green-700 transition">

                    <h3 class="text-lg font-bold">
                        Categories
                    </h3>

                    <p class="text-sm mt-2">
                        Coming Soon
                    </p>

                </button>

                <button
                    class="bg-purple-600 text-white rounded-xl p-6 shadow hover:bg-purple-700 transition">

                    <h3 class="text-lg font-bold">
                        Orders
                    </h3>

                    <p class="text-sm mt-2">
                        Coming Soon
                    </p>

                </button>

                <button
                    class="bg-orange-500 text-white rounded-xl p-6 shadow hover:bg-orange-600 transition">

                    <h3 class="text-lg font-bold">
                        Customers
                    </h3>

                    <p class="text-sm mt-2">
                        Coming Soon
                    </p>

                </button>

            </div>

            <!-- Statistics -->
            <h2 class="text-xl font-semibold text-gray-800 mb-4">
                Overview
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">Total Products</p>

                    <h2 class="text-4xl font-bold text-blue-600 mt-3">
                        --
                    </h2>

                    <p class="text-gray-400 mt-2 text-sm">
                        Available after Product Module
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">Total Orders</p>

                    <h2 class="text-4xl font-bold text-green-600 mt-3">
                        --
                    </h2>

                    <p class="text-gray-400 mt-2 text-sm">
                        Available after Order Module
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">Registered Users</p>

                    <h2 class="text-4xl font-bold text-purple-600 mt-3">
                        --
                    </h2>

                    <p class="text-gray-400 mt-2 text-sm">
                        Available after User Module
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">Revenue</p>

                    <h2 class="text-4xl font-bold text-orange-500 mt-3">
                        ₨ --
                    </h2>

                    <p class="text-gray-400 mt-2 text-sm">
                        Available after Payments Module
                    </p>
                </div>

            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow p-6">

                <h2 class="text-xl font-semibold text-gray-800 mb-4">
                    Recent Activity
                </h2>

                <div
                    class="border-2 border-dashed border-gray-300 rounded-lg p-10 text-center">

                    <h3 class="text-lg font-semibold text-gray-600">
                        No Activity Yet
                    </h3>

                    <p class="text-gray-400 mt-2">
                        This section will display the latest orders,
                        new users and system activities.
                    </p>

                </div>

            </div>

        </div>

    </div>
</x-app-layout>