<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body class="bg-[#1B004B] min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-[#162033] rounded-xl p-8 shadow-2xl">

        <!-- Logo Laravel -->
        <div class="flex justify-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-16 h-16 text-gray-300"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.5"
                    d="M7 21l5-3 5 3V8l-5-3-5 3v13z"/>
            </svg>
        </div>

        <!-- Error Message -->
        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-300 p-3 rounded-lg mb-4">
                <ul class="text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Register Form -->
        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm mb-2">
                    Name
                </label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your name"
                    class="w-full bg-[#0D1525] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500"
                >
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    class="w-full bg-[#0D1525] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500"
                >
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    class="w-full bg-[#0D1525] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500"
                >
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm mb-2">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    class="w-full bg-[#0D1525] border border-blue-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500"
                >
            </div>

            <!-- reCAPTCHA -->
            <form action="/submit" method="POST">
                    @csrf
                    <!-- Input text/email lainnya -->

                    <div class="mb-3">
                        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY=') }}">

                        </div>
                        @error('g-recaptcha-response')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit">Kirim</button>
                </form>

                <!-- Load Script reCaptcha -->
                 <script src="https://www.google.com/recaptcha/api.js" async defer></script>

            <!-- Footer -->
            <div class="flex items-center justify-between mt-6">

                <a href="{{ route('login') }}"
                    class="text-gray-400 hover:text-white text-sm">
                    ← Kembali
                </a>

                <div class="flex items-center gap-3">

                    <span class="text-gray-400 text-sm">
                        Already registered?
                    </span>

                    <button
                        type="submit"
                        class="bg-gray-200 hover:bg-white text-black font-semibold px-5 py-2 rounded-md transition"
                    >
                        REGISTER
                    </button>

                </div>
            </div>

        </form>
    </div>

</body>
</html>