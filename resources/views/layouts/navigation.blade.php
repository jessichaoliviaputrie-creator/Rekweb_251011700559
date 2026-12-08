
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Logo dan Menu Kiri --}}
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="/">
                        <span class="text-xl font-bold text-gray-700">
                            Laravel
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link
                        :href="route('mahasiswa.index')"
                        :active="request()->routeIs('mahasiswa.*')">
                        Mahasiswa
                    </x-nav-link>

                    <x-nav-link
                        :href="route('products.index')"
                        :active="request()->routeIs('products.*')">
                        Products
                    </x-nav-link>

                    <x-nav-link
                        :href="route('about')"
                        :active="request()->routeIs('about')">
                        About
                    </x-nav-link>
                </div>
            </div>

            {{-- Akun Kanan --}}
            <div class="flex items-center">
                @auth
                    <div class="me-4 text-sm text-gray-700">
                        {{ Auth::user()->name }}
                        <span class="ml-1 text-gray-500">
                            ({{ ucfirst(Auth::user()->role) }})
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="text-sm text-gray-600 hover:text-gray-900 underline">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm text-gray-600 hover:text-gray-900">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="ml-4 text-sm text-gray-600 hover:text-gray-900">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>
