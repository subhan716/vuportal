@extends('admin.layouts.app')

@section('title', $course->exists ? 'Edit Course' : 'Add Course')
@section('page-title', $course->exists ? 'Edit Course: ' . $course->title : 'Add Course')

@section('content')
@if ($errors->any())
    <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
@endif

@if ($course->exists)
    <div class="flex gap-2 border-b border-slate-200 pb-3 mb-5">
        <button type="button" data-ctab="details" class="course-tab-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#003366] text-white shadow-sm cursor-pointer transition">
            Course Details
        </button>
        <button type="button" data-ctab="modules" class="course-tab-btn px-4 py-2 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-600 hover:border-[#0066cc] hover:text-[#0066cc] cursor-pointer transition">
            Curriculum Modules ({{ $course->modules->count() }})
        </button>
    </div>
@endif

<div data-cpanel="details" class="course-tab-panel">
<form action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($course->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-slate-900">Course Information</h2>
                <p class="text-xs text-slate-500">Course title, duration, and overview</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Course Title</label>
                    <input type="text" name="title" value="{{ old('title', $course->title) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Duration</label>
                    <input type="text" name="duration" value="{{ old('duration', $course->duration) }}" placeholder="e.g. 02 months"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Overview</label>
                <textarea name="overview" rows="6" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#0066cc] focus:ring-2 focus:ring-[#0066cc]/20">{{ old('overview', $course->overview) }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Thumbnail &amp; Publishing</h2>
            <img id="course-preview" src="{{ $course->exists && $course->image_path ? asset($course->image_path) : '' }}" alt=""
                 class="{{ $course->exists && $course->image_path ? '' : 'hidden' }} w-full h-36 object-contain bg-slate-50 rounded-xl border border-slate-200 p-2">

            <label class="block border-2 border-dashed border-slate-300 hover:border-[#0066cc] rounded-xl p-4 text-center cursor-pointer transition bg-slate-50/50">
                <i class="fa fa-cloud-upload text-xl text-[#0066cc] mb-1"></i>
                <div class="text-xs font-bold text-slate-700">Upload Course Image</div>
                <div class="text-[11px] text-slate-400">JPG, PNG, WEBP up to 5MB</div>
                <input type="file" name="image" accept="image/*" class="hidden"
                       onchange="const f=this.files[0]; if(f){const img=document.getElementById('course-preview'); img.src=URL.createObjectURL(f); img.classList.remove('hidden');}">
            </label>

            <div class="grid grid-cols-2 gap-3 items-center">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $course->sort_order ?? 0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 pt-5 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->exists ? $course->is_active : true))>
                    <span>Published</span>
                </label>
            </div>

            <div class="flex gap-2.5 pt-2">
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold shadow-sm transition cursor-pointer">Save Course</button>
                <a href="{{ route('admin.courses.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Back</a>
            </div>
        </div>
    </div>
</form>
</div>

@if ($course->exists)
    <div data-cpanel="modules" class="course-tab-panel hidden bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-900">Curriculum Modules ({{ $course->modules->count() }})</h3>
            <button type="button" id="admin-toggle-modules" class="text-xs font-bold text-[#0066cc] hover:underline cursor-pointer">
                Expand All
            </button>
        </div>

        {{-- Add New Module (Dynamic Topic Tag Builder) --}}
        <form action="{{ route('admin.courses.modules.store', $course) }}" method="POST" id="add-module-form" class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
            @csrf
            <h4 class="text-xs font-bold text-[#003366] uppercase tracking-wider">+ Add New Module</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Module Title</label>
                    <input type="text" name="title" placeholder="e.g. MS Excel" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:border-[#0066cc]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Add Topics (Press Enter or Click + Add)</label>
                    <div class="flex gap-2">
                        <input type="text" id="topic-input" placeholder="e.g. Formulas & Functions" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:outline-none focus:border-[#0066cc]">
                        <button type="button" id="add-topic-btn" class="px-3.5 py-2 rounded-xl bg-slate-200 hover:bg-[#0066cc] hover:text-white text-slate-700 text-xs font-bold shrink-0 cursor-pointer transition">+ Add</button>
                    </div>
                </div>
            </div>

            <div id="topics-container" class="flex flex-wrap gap-2"></div>

            <button type="submit" class="px-4 py-2 rounded-xl bg-[#003366] hover:bg-[#0066cc] text-white text-xs font-bold cursor-pointer transition">Save Module</button>
        </form>

        {{-- Compact Collapsible Modules List (Fixed-Height Scrollable) --}}
        <div class="space-y-2 max-h-[380px] overflow-y-auto pr-1">
            @foreach ($course->modules as $mod)
                <details class="admin-mod group border border-slate-200 rounded-xl bg-white overflow-hidden">
                    <summary class="flex items-center justify-between px-4 py-2.5 cursor-pointer list-none bg-slate-50/70 hover:bg-slate-100/70 transition">
                        <div class="flex items-center gap-2.5">
                            <span class="text-xs font-bold text-slate-400">{{ $loop->iteration }}.</span>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#003366]">{{ $mod->title }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-blue-50 text-[#0066cc] text-[10px] font-bold">{{ count($mod->topics ?? []) }} Topics</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <form action="{{ route('admin.courses.modules.destroy', $mod) }}" method="POST" onsubmit="return confirm('Delete this module?')" onclick="event.stopPropagation()">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2 py-0.5 rounded bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-[11px] font-bold cursor-pointer transition">Delete</button>
                            </form>
                            <i class="fa fa-chevron-down text-[10px] text-slate-400 group-open:rotate-180 transition-transform"></i>
                        </div>
                    </summary>
                    <div class="px-4 py-3 border-t border-slate-100">
                        <ul class="list-disc pl-5 text-xs text-slate-600 grid grid-cols-1 sm:grid-cols-2 gap-1">
                            @foreach ($mod->topics ?? [] as $t)
                                <li>{{ $t }}</li>
                            @endforeach
                        </ul>
                    </div>
                </details>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabBtns = document.querySelectorAll('.course-tab-btn');
            const tabPanels = document.querySelectorAll('.course-tab-panel');
            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.ctab;
                    tabBtns.forEach((b) => {
                        const active = b.dataset.ctab === target;
                        b.className = active
                            ? 'course-tab-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#003366] text-white shadow-sm cursor-pointer transition'
                            : 'course-tab-btn px-4 py-2 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-600 hover:border-[#0066cc] hover:text-[#0066cc] cursor-pointer transition';
                    });
                    tabPanels.forEach((p) => p.classList.toggle('hidden', p.dataset.cpanel !== target));
                });
            });

            const btn = document.getElementById('admin-toggle-modules');
            const mods = document.querySelectorAll('.admin-mod');
            let open = false;
            btn?.addEventListener('click', () => {
                open = !open;
                mods.forEach((m) => m.open = open);
                btn.textContent = open ? 'Collapse All' : 'Expand All';
            });

            // Dynamic Topic Tag Builder
            const topicInput = document.getElementById('topic-input');
            const addTopicBtn = document.getElementById('add-topic-btn');
            const topicsContainer = document.getElementById('topics-container');
            const addModuleForm = document.getElementById('add-module-form');

            const addTopic = () => {
                const val = (topicInput?.value || '').trim();
                if (!val) return;
                const pill = document.createElement('span');
                pill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-[#003366] text-xs font-semibold';
                pill.innerHTML = `<span>${val.replace(/</g, '&lt;')}</span><input type="hidden" name="topics[]" value="${val.replace(/"/g, '&quot;')}"><button type="button" class="text-red-500 hover:text-red-700 font-bold cursor-pointer">&times;</button>`;
                pill.querySelector('button').addEventListener('click', () => pill.remove());
                topicsContainer.appendChild(pill);
                topicInput.value = '';
                topicInput.focus();
            };

            addTopicBtn?.addEventListener('click', addTopic);
            topicInput?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addTopic();
                }
            });
            addModuleForm?.addEventListener('submit', (e) => {
                if (topicInput.value.trim()) addTopic();
                if (topicsContainer.querySelectorAll('input[name="topics[]"]').length === 0) {
                    e.preventDefault();
                    topicInput.focus();
                }
            });
        });
    </script>
@endif
@endsection
