<x-guest-layout>

<div class="glass w-full max-w-md p-8
bg-[#636E72]
border border-[#DFE6E9]/20
shadow-2xl rounded-2xl">

    <!-- Doodle -->
    <div class="flex justify-center mb-6">
        <div id="face" class="relative w-32 h-32 bg-white rounded-full shadow overflow-hidden">

            <div class="eye left absolute w-6 h-6 bg-black rounded-full top-10 left-6 flex items-center justify-center overflow-hidden">
                <div class="pupil w-2 h-2 bg-white rounded-full"></div>
            </div>

            <div class="eye right absolute w-6 h-6 bg-black rounded-full top-10 right-6 flex items-center justify-center overflow-hidden">
                <div class="pupil w-2 h-2 bg-white rounded-full"></div>
            </div>

            <!-- Hands -->
            <div class="hands">
                <div class="hand left"></div>
                <div class="hand right"></div>
            </div>

        </div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-[#DFE6E9]" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Title -->
        <h2 class="text-3xl font-bold text-[#DFE6E9] text-center mb-6">
            Login
        </h2>

        <!-- Email -->
        <div>
            <x-input-label for="email" class="text-white" :value="__('Email')" />

            <x-text-input 
                id="email"
                class="block mt-1 w-full bg-[#DFE6E9]/10 border-[#DFE6E9]/30 text-[#DFE6E9] placeholder-[#DFE6E9]/60"
                type="email"
                name="email"
                :value="old('email')"
                required autofocus
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" class="text-white" :value="__('Password')" />

            <x-text-input
                id="password"
                class="block mt-1 w-full bg-[#DFE6E9]/10 border-[#DFE6E9]/30 text-[#DFE6E9]"
                type="password"
                name="password"
                required
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
        </div>

        <!-- Remember -->
        <div class="block mt-4 text-[#DFE6E9]">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember"
                class="rounded border-[#DFE6E9]/40 text-[#D63031]">
                <span class="ms-2 text-sm">Remember me</span>
            </label>
        </div>

        <!-- Button -->
        <div class="flex items-center justify-between mt-6">

            @if (Route::has('password.request'))
                <a class="text-sm text-[#DFE6E9]/80 hover:text-[#DFE6E9]"
                   href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif

            <button
                class="px-5 py-2 bg-[#D63031] hover:bg-[#b62829]
                text-white rounded-lg shadow">
                Login
            </button>

        </div>

    </form>

</div>

<!-- STYLE + SCRIPT -->
<style>
#face.curious .eye {
    width: 35px;
    height: 35px;
}

#face.closed .eye {
    width: 35px;
    height: 35px;
}

/* Hands */
.hands {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    pointer-events: none;
}

.hand {
    width: 35px;
    height: 60px;
    background: #000000;
    border-radius: 20px;
    position: absolute;
    top: 55px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s ease;
    box-shadow: 0 2px 5px rgba(255, 0, 0, 0.8);
}

.hand.left { left: 15px; }
.hand.right { right: 15px; }

/* Saat password → tangan naik */
#face.closed .hand {
    opacity: 1;
    transform: translateY(0);
}

.glass {
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pupils = document.querySelectorAll('.pupil');
    const face = document.getElementById('face');
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    document.addEventListener('mousemove', (e) => {
        pupils.forEach(pupil => {
            const rect = pupil.parentElement.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;

            const angle = Math.atan2(y, x);
            const radius = 4;

            pupil.style.transform =
                `translate(${Math.cos(angle)*radius}px, ${Math.sin(angle)*radius}px)`;
        });
    });

    email.addEventListener('focus', () => {
        face.classList.add('curious');
        face.classList.remove('closed');
    });

    password.addEventListener('focus', () => {
        face.classList.add('closed');
        face.classList.remove('curious');
    });

    email.addEventListener('blur', () => {
        face.classList.remove('curious');
    });

    password.addEventListener('blur', () => {
        face.classList.remove('closed');
    });
});
</script>

</x-guest-layout>