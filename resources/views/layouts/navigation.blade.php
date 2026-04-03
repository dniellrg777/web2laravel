<nav x-data="{ open: false }" class="bg-white/5 backdrop-blur-md border-b border-white/10 relative z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <div class="flex">

                <div class="shrink-0 flex items-center">

                    <a href="{{ route('dashboard') }}">

                        <x-application-logo class="block h-9 w-auto fill-current text-white" />

                    </a>

                </div>



                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex items-center">

    <button id="id-nav-dashboard" onclick="tampilHalaman('dashboard')" class="nav-btn glow-on-hover px-4 py-1 text-sm text-white">

        Dashboard

    </button>

    

    <button id="id-nav-jadwal" onclick="tampilHalaman('jadwal')" class="nav-btn glow-on-hover px-4 py-1 text-sm text-white">

        Jadwal

    </button>



    <button id="id-nav-tugas" onclick="showMenu('tugas')" class="nav-btn glow-on-hover px-4 py-1 text-sm text-white">

        Tugas

    </button>



    <button id="id-nav-materi" onclick="showMenu('materi')" class="nav-btn glow-on-hover px-4 py-1 text-sm text-white">

        Materi

    </button>

</div>

            </div>



            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-xl text-white bg-white/[0] backdrop-blur-md border border-white/10 hover:bg-white/[0] focus:outline-none transition duration-300">

                            <div>{{ Auth::user()->name }}</div>



                            <div class="ms-1">

                                <svg class="fill-current h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">

                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />

                                </svg>

                            </div>

                        </button>

                    </x-slot>



                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">

                            {{ __('Profile') }}

                        </x-dropdown-link>



                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <x-dropdown-link :href="route('logout')"

                                    onclick="event.preventDefault();

                                                this.closest('form').submit();">

                                {{ __('Log Out') }}

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>



            <div class="-me-2 flex items-center sm:hidden">

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>



    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-black/50 backdrop-blur-lg">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link onclick="tampilHalaman('dashboard')" class="text-white">Dashboard</x-responsive-nav-link>

            <x-responsive-nav-link onclick="tampilHalaman('jadwal')" class="text-white">Jadwal</x-responsive-nav-link>

            <x-responsive-nav-link onclick="showMenu('tugas')" class="text-white">Tugas</x-responsive-nav-link>

            <x-responsive-nav-link onclick="showMenu('materi')" class="text-white">Materi</x-responsive-nav-link>

        </div>

    </div>

</nav>



<style>

    .glow-on-hover {

        border: 1px solid rgba(255, 255, 255, 0.1);

        outline: none;

        background: rgba(255, 255, 255, 0.05);

        cursor: pointer;

        position: relative;

        z-index: 0;

        border-radius: 8px;

        transition: 0.3s;

    }



    .glow-on-hover:before {

        content: '';

        background: linear-gradient(45deg, #ff0000, #ff7300, #fffb00, #48ff00, #00ffd5, #002bff, #7a00ff, #ff00c8, #ff0000);

        position: absolute;

        top: -2px; left: -2px;

        background-size: 400%;

        z-index: -1;

        filter: blur(5px);

        width: calc(100% + 4px);

        height: calc(100% + 4px);

        animation: glowing 20s linear infinite;

        opacity: 0;

        transition: opacity .3s ease-in-out;

        border-radius: 8px;

    }



    .glow-on-hover:hover:before { opacity: 1; }

    .glow-on-hover:active { background: transparent; }

    @keyframes glowing {

        0% { background-position: 0 0; }

        50% { background-position: 400% 0; }

        100% { background-position: 0 0; }

    }





    /* Tambahkan ini di bagian bawah <style> kamu */

.active-btn {

    background: rgba(255, 255, 255, 0.2) !important;

    border: 1px solid rgba(255, 255, 255, 0.4) !important;

    text-shadow: 0 0 8px rgba(255, 255, 255, 0.8);

}

.active-btn:before {

    opacity: 1 !important; /* Memaksa efek glow pelangi terus menyala */

}

</style>



