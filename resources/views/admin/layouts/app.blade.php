<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') • CCI VU Sialkot</title>
    <link rel="icon" href="{{ asset('images/cci-logo.jpg') }}" type="image/jpeg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-[#0a192f] text-slate-300 shrink-0 hidden md:flex flex-col md:sticky md:top-0 md:h-screen">
            <div class="h-16 px-5 flex items-center gap-3 border-b border-slate-800">
                <img src="{{ asset('images/cci-logo.jpg') }}" alt="CCI" class="w-9 h-9 rounded-lg object-cover">
                <div>
                    <div class="text-sm font-bold text-white leading-tight">CCI Admin</div>
                    <div class="text-[11px] text-sky-400">VU Sialkot Portal</div>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-xs font-semibold overflow-y-auto no-scrollbar">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                    <i class="fa fa-dashboard w-4 text-center"></i>
                    <span>Dashboard</span>
                </a>

                @if (auth()->user()->hasRole('content_manager'))
                    <div class="pt-3 pb-1 px-3 text-[10px] uppercase tracking-wider text-slate-500">Content Management</div>
                    <a href="{{ route('admin.sliders.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.sliders.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-picture-o w-4 text-center"></i>
                        <span>Hero Sliders</span>
                    </a>
                    <a href="{{ route('admin.important-dates.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.important-dates.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-calendar w-4 text-center"></i>
                        <span>Important Dates</span>
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.events.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-camera w-4 text-center"></i>
                        <span>Events &amp; Galleries</span>
                    </a>
                    <a href="{{ route('admin.success-stories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.success-stories.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-trophy w-4 text-center"></i>
                        <span>Success Stories</span>
                    </a>
                    <a href="{{ route('admin.courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.courses.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-book w-4 text-center"></i>
                        <span>CCI Courses</span>
                    </a>
                    <a href="{{ route('admin.achievers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.achievers.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-graduation-cap w-4 text-center"></i>
                        <span>Achievers</span>
                    </a>
                    <a href="{{ route('admin.faculty.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.faculty.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-id-badge w-4 text-center"></i>
                        <span>Faculty Directory</span>
                    </a>
                @endif

                @if (auth()->user()->hasRole('inquiry_officer'))
                    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa fa-envelope w-4 text-center"></i>
                            <span>Inquiries Inbox</span>
                        </span>
                        @php $newInqCount = \App\Models\ContactInquiry::where('status', 'new')->count(); @endphp
                        @if ($newInqCount > 0)
                            <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 text-[10px] font-extrabold">{{ $newInqCount }}</span>
                        @endif
                    </a>
                @endif

                @if (auth()->user()->role === 'super_admin')
                    <div class="pt-3 pb-1 px-3 text-[10px] uppercase tracking-wider text-slate-500">Administration</div>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-cog w-4 text-center"></i>
                        <span>Site Settings</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-users w-4 text-center"></i>
                        <span>Admin Users</span>
                    </a>
                    <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.activity-logs.*') ? 'bg-[#0066cc] text-white' : 'hover:bg-slate-800/70 hover:text-white' }}">
                        <i class="fa fa-history w-4 text-center"></i>
                        <span>Activity Logs</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 text-sky-400 hover:text-sky-300">
                    <i class="fa fa-external-link"></i>
                    <span>View Live Website</span>
                </a>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
                <h1 class="text-lg font-bold text-slate-900">@yield('page-title', 'Dashboard')</h1>

                <div class="relative">
                    <button type="button" id="admin-profile-btn" class="flex items-center gap-2.5 p-1.5 pr-3 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                        <img src="{{ auth()->user()->avatar_path ? asset(auth()->user()->avatar_path) : asset('images/cci-logo.jpg') }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-9 h-9 rounded-full object-cover border border-slate-200">
                        <div class="text-left hidden sm:block">
                            <div class="text-xs font-bold text-slate-800 leading-tight">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] uppercase tracking-wider text-slate-500">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
                        </div>
                        <i class="fa fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>

                    <div id="admin-profile-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-200 py-1.5 z-50">
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">
                            <i class="fa fa-user-circle w-4 text-center"></i>
                            <span>My Profile</span>
                        </a>
                        <div class="my-1 border-t border-slate-100"></div>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 cursor-pointer text-left">
                                <i class="fa fa-sign-out w-4 text-center"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="p-6 flex-1">
                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Global Enterprise Delete Confirmation Modal --}}
    <div id="confirm-delete-modal" class="fixed inset-0 z-[10000] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <i class="fa fa-exclamation-triangle text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Confirm Deletion</h3>
                    <p id="confirm-delete-msg" class="text-xs text-slate-500 mt-0.5">Are you sure you want to delete this item? This action cannot be undone.</p>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" id="confirm-delete-cancel" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer transition">Cancel</button>
                <button type="button" id="confirm-delete-submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer transition">Yes, Delete</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('confirm-delete-modal');
            const msgEl = document.getElementById('confirm-delete-msg');
            const cancelBtn = document.getElementById('confirm-delete-cancel');
            const submitBtn = document.getElementById('confirm-delete-submit');
            let pendingForm = null;

            document.querySelectorAll('form[onsubmit*="confirm("]').forEach((form) => {
                const raw = form.getAttribute('onsubmit') || '';
                const m = raw.match(/confirm\(['"]([^'"]+)['"]\)/);
                form.dataset.confirmMsg = m ? m[1] : 'Are you sure you want to delete this item?';
                form.removeAttribute('onsubmit');
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    pendingForm = form;
                    msgEl.textContent = form.dataset.confirmMsg;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            const close = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                pendingForm = null;
            };
            cancelBtn.addEventListener('click', close);
            modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
            submitBtn.addEventListener('click', () => {
                if (pendingForm) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Deleting...';
                    pendingForm.submit();
                }
            });

            // Global Double-Submit Guard & Button Loader for all Admin forms
            document.querySelectorAll('form').forEach((form) => {
                if (form.hasAttribute('data-confirm-msg') || form.method.toLowerCase() === 'get') return;
                form.addEventListener('submit', () => {
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn && !btn.disabled) {
                        btn.disabled = true;
                        btn.classList.add('opacity-75', 'cursor-not-allowed');
                        btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Please wait...';
                    }
                });
            });

            const pBtn = document.getElementById('admin-profile-btn');
            const pMenu = document.getElementById('admin-profile-menu');
            pBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                pMenu?.classList.toggle('hidden');
            });
            document.addEventListener('click', () => pMenu?.classList.add('hidden'));
        });
    </script>
</body>
</html>
