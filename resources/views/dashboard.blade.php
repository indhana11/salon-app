<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h3>
                    <p class="text-gray-600">Kelola booking dan layanan salon Anda dengan mudah.</p>
                </div>
            </div>

            @if(auth()->user()->is_admin)
                <!-- Admin Dashboard -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-3xl font-bold text-pink-700">{{ \App\Models\Booking::count() }}</div>
                        <p class="text-gray-600 text-sm">Total Bookings</p>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-3xl font-bold text-blue-700">{{ \App\Models\Booking::where('status', 'confirmed')->count() }}</div>
                        <p class="text-gray-600 text-sm">Confirmed Bookings</p>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-3xl font-bold text-green-700">{{ \App\Models\Transaction::count() }}</div>
                        <p class="text-gray-600 text-sm">Total Transactions</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                        <div class="space-y-2">
                            <a href="{{ route('admin.bookings') }}" class="block text-pink-700 hover:underline">📅 Lihat Semua Bookings</a>
                            <a href="{{ route('employees.index') }}" class="block text-pink-700 hover:underline">👥 Kelola Karyawan</a>
                            <a href="{{ route('services.index') }}" class="block text-pink-700 hover:underline">✨ Kelola Layanan</a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Customer Dashboard -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Booking Anda</h3>
                        <div class="space-y-2">
                            @php
                                $myBookings = \App\Models\Booking::where('user_id', auth()->id())->count();
                                $pendingBookings = \App\Models\Booking::where('user_id', auth()->id())->where('status', 'pending')->count();
                                $confirmedBookings = \App\Models\Booking::where('user_id', auth()->id())->where('status', 'confirmed')->count();
                            @endphp
                            <p class="text-gray-700">Total Bookings: <span class="font-bold">{{ $myBookings }}</span></p>
                            <p class="text-gray-700">Pending: <span class="font-bold text-yellow-600">{{ $pendingBookings }}</span></p>
                            <p class="text-gray-700">Confirmed: <span class="font-bold text-blue-600">{{ $confirmedBookings }}</span></p>
                            <a href="{{ route('bookings.index') }}" class="inline-block mt-3 px-4 py-2 bg-pink-700 text-white rounded hover:bg-pink-800">Lihat Semua Bookings</a>
                            <a href="{{ route('bookings.create') }}" class="inline-block mt-3 ml-2 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Buat Booking Baru</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
