<!-- resources/views/components/navbar.blade.php -->
<div x-data="{ open: false }" class="bg-white shadow-md sticky top-0 w-full z-50">
    <div class="max-w-[85%] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="shrink-0 flex items-center">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-800">
                    IMS
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-6 items-center">
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-green-700  {{ request()->is('dashboard') ? 'text-green-700 bg-green-300':'' }}">Dashboard</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">Products</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">Category</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">Vendors</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">Purchase</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">Purchase Return</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">Sale</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">Sale Return</a>

                <!-- User Dropdown -->
                <div x-data="{ dropdown: false }" class="relative">
                    <button @click.prevent="dropdown = !dropdown" class="flex items-center gap-2 focus:outline-none  cursor-pointer">
                        <span class="text-gray-700">Hi, {{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="dropdown" @click.outside="dropdown = false"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-50">
                        <a href="#"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                        <form method="POST" action="">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Hamburger -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="text-gray-700 focus:outline-none">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="md:hidden bg-white border-t border-gray-200">
        <a href="#"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Dashboard</a>
        <a href="#"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Products</a>
        <a href="$"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Vendors</a>
        <a href="#"
            class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Orders</a>
        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
        <form method="POST" action="#">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</button>
        </form>
    </div>
</div>
