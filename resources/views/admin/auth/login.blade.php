<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login • CCI VU Sialkot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-[400px] bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="h-1.5 bg-gradient-to-r from-[#003366] via-[#0066cc] to-[#38bdf8]"></div>

        <div class="p-8 space-y-6">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/cci-logo.jpg') }}" alt="CCI Logo" class="w-12 h-12 rounded-xl border border-slate-200 object-cover shrink-0">
                <div>
                    <h1 class="text-lg font-extrabold text-[#0a192f] leading-tight">CCI • VU Sialkot</h1>
                    <p class="text-xs text-slate-500 font-medium">Admin Portal Sign In</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="admin@cci.edu.pk"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20 transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 bg-slate-50/50 focus:bg-white focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20 transition">
                </div>

                <button type="submit" id="login-submit-btn"
                        class="w-full py-2.5 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white font-bold text-sm shadow-sm transition cursor-pointer">
                    Sign In
                </button>
            </form>

            <script>
                document.querySelector('form')?.addEventListener('submit', () => {
                    const btn = document.getElementById('login-submit-btn');
                    if (btn) {
                        btn.disabled = true;
                        btn.classList.add('opacity-75', 'cursor-not-allowed');
                        btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1.5"></i> Signing in...';
                    }
                });
            </script>

            <div class="pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-[#0066cc] transition">
                    &larr; Back to Main Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>
