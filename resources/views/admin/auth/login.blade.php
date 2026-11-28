<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Admin — Coway Indonesia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#00A8E1] via-[#0068B5] to-[#004785] flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 border border-white/60">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 176 46" class="h-9 w-auto" aria-label="Coway">
                    <g fill="none" stroke="#00A8E1" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M 26 13 A 11 11 0 1 0 26 25" />
                        <circle cx="49" cy="19" r="11" />
                        <path d="M 73 9.5 L 79 29.5 L 86.5 13 L 94 29.5 L 100 9.5" />
                        <circle cx="122" cy="19" r="11" />
                        <path d="M 133 9 L 133 29.5" />
                        <path d="M 147 9.5 L 158.4 27.5" />
                        <path d="M 168 9.5 L 152 39.5" />
                    </g>
                </svg>
            </a>
            <h1 class="mt-4 text-xl font-extrabold text-slate-900">Masuk Dashboard Admin</h1>
            <p class="mt-1 text-xs text-slate-500">Administrator &amp; Health Planner Coway Indonesia</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@coway.test"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:bg-white focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:bg-white focus:border-[#00A8E1] focus:outline-none focus:ring-2 focus:ring-[#00A8E1]/20" />
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#00A8E1] focus:ring-[#00A8E1]" />
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-[#0068B5] hover:underline">← Kembali ke Beranda</a>
            </div>

            <button type="submit"
                    class="w-full mt-2 py-3 px-5 rounded-xl text-sm font-bold text-white bg-[#00A8E1] hover:bg-[#0068B5] shadow-lg shadow-[#00A8E1]/30 transition-colors">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>
