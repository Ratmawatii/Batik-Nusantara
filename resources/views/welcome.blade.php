<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Batik Nusantara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-[#f5efe6] flex items-center justify-center relative overflow-hidden">

    <!-- ================= BATIK MEGA MENDUNG BACKGROUND ================= -->
    <svg class="absolute inset-0 w-full h-full opacity-30" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <!-- Gradient -->
            <linearGradient id="batik-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#1e3a8a"/>
                <stop offset="50%" stop-color="#7c2d12"/>
                <stop offset="100%" stop-color="#92400e"/>
            </linearGradient>

            <!-- Mega Mendung Pattern -->
            <pattern id="mega-mendung" width="280" height="160" patternUnits="userSpaceOnUse">

                <!-- Layer 1 (Outer) -->
                <path
                    d="M20 100
                       C20 60, 70 45, 110 65
                       C130 35, 180 40, 205 65
                       C240 50, 270 70, 270 95
                       C280 120, 240 145, 200 135
                       C180 155, 130 155, 110 135
                       C70 150, 20 130, 20 100 Z"
                    fill="none"
                    stroke="url(#batik-gradient)"
                    stroke-width="4"
                />

                <!-- Layer 2 (Middle) -->
                <path
                    d="M55 100
                       C55 75, 85 70, 110 80
                       C125 60, 160 60, 175 80
                       C200 70, 225 80, 225 100
                       C225 120, 200 130, 175 120
                       C160 140, 125 140, 110 120
                       C85 130, 55 120, 55 100 Z"
                    fill="none"
                    stroke="#c2410c"
                    stroke-width="3"
                />

                <!-- Layer 3 (Inner) -->
                <path
                    d="M90 100
                       C90 85, 110 85, 120 90
                       C130 80, 150 80, 160 90
                       C175 85, 190 90, 190 100
                       C190 110, 175 115, 160 110
                       C150 120, 130 120, 120 110
                       C110 115, 90 110, 90 100 Z"
                    fill="none"
                    stroke="#fde68a"
                    stroke-width="2"
                />
            </pattern>
        </defs>

        <!-- Animated Background -->
        <rect width="100%" height="100%" fill="url(#mega-mendung)">
            <animateTransform
                attributeName="transform"
                type="translate"
                from="0 0"
                to="80 40"
                dur="120s"
                repeatCount="indefinite"
            />
        </rect>
    </svg>

    <!-- ================= MAIN CARD ================= -->
    <div class="relative z-10 w-full max-w-5xl bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl grid grid-cols-1 md:grid-cols-2 overflow-hidden">

        <!-- LEFT BRANDING -->
        <div class="hidden md:flex flex-col justify-center bg-gradient-to-br from-amber-700 via-orange-800 to-amber-900 text-white p-14">
            <h1 class="text-5xl font-extrabold leading-tight tracking-wide">
                Batik<br>Nusantara
            </h1>

            <p class="mt-6 text-amber-100 text-lg">
                Mengangkat warisan budaya Indonesia<br>
                melalui wirausaha modern & berkelanjutan.
            </p>

            <div class="mt-12 border-l-4 border-amber-300 pl-5 italic text-sm">
                “Setiap motif punya makna,<br>
                setiap usaha punya cerita.”
            </div>
        </div>

        <!-- RIGHT LOGIN -->
        <div class="p-10 md:p-14 flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-amber-800 mb-2">
                Selamat Datang 👋
            </h2>
            <p class="text-gray-600 mb-8">
                Silakan masuk untuk mengelola usaha batik Anda
            </p>

            <form class="space-y-6">
                @csrf

                <div>
                    <label class="text-sm font-semibold text-gray-700">Email</label>
                    <input
                        type="email"
                        placeholder="email@batiknusantara.id"
                        class="mt-1 w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600"
                    >
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Password</label>
                    <input
                        type="password"
                        placeholder="••••••••"
                        class="mt-1 w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600"
                    >
                </div>

                <div class="flex justify-between items-center text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" class="rounded text-amber-700 focus:ring-amber-600">
                        <span class="text-gray-600">Ingat saya</span>
                    </label>
                    <a href="#" class="text-amber-700 hover:underline">
                        Lupa password?
                    </a>
                </div>

                <button
                    class="w-full bg-gradient-to-r from-amber-600 to-orange-700 hover:from-amber-700 hover:to-orange-800 text-white font-semibold py-3 rounded-xl shadow-lg transition">
                    Masuk ke Dashboard
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600">
                Belum punya akun?
                <a href="#" class="text-amber-700 font-bold hover:underline">
                    Daftar Wirausaha
                </a>
            </p>
        </div>
    </div>

</body>
</html>
