
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Status Akun --}}
            <div class="mb-6 overflow-hidden rounded-lg shadow-sm
                @auth
                    bg-green-100
                @else
                    bg-yellow-100
                @endauth
            ">
                <div class="p-6 text-gray-900">
                    @auth
                        <h3 class="text-lg font-bold">
                            Anda sedang login sebagai {{ ucfirst(Auth::user()->role) }}
                        </h3>

                        <p class="mt-2">
                            Selamat datang, {{ Auth::user()->name }}!
                        </p>

                        <p class="mt-1 text-sm">
                            Role akun Anda: {{ Auth::user()->role }}
                        </p>
                    @else
                        <h3 class="text-lg font-bold">
                            Anda sedang mengakses sebagai Guest
                        </h3>

                        <p class="mt-2">
                            Silakan login untuk mengakses fitur akun.
                        </p>

                        <a href="{{ route('login') }}"
                           class="mt-3 inline-block text-blue-700 underline">
                            Login sekarang
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Pesan Dashboard --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-lg font-medium">
                    Selamat Datang Pada Website Mahasiswa Sistem Informasi
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
