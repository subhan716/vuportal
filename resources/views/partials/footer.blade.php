<footer class="mt-10 bg-[#0a192f] text-slate-300 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-6 items-start">
            {{-- Brand & Summary --}}
            <div class="md:col-span-4 space-y-3">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/cci-logo.jpg') }}" alt="CCI" class="w-9 h-9 rounded-lg object-cover border border-slate-700">
                    <div>
                        <h2 class="text-white text-sm font-extrabold leading-tight">Computer Connection Institute</h2>
                        <p class="text-[11px] text-sky-400">VU Sialkot Campus (PSKT01)</p>
                    </div>
                </div>
                <p class="text-xs leading-relaxed text-slate-400">
                    Two campuses with 360+ computer systems, modern labs, lecture halls &amp; library. Offering VU MS, BS, ADP, B.Ed &amp; CCI professional IT courses.
                </p>
                <div class="flex items-center gap-2 pt-1">
                    <a href="https://www.facebook.com/pskt01" target="_blank" rel="noopener" title="Facebook" class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-[#39579a] text-slate-300 hover:text-white flex items-center justify-center text-xs transition"><i class="fa fa-facebook"></i></a>
                    <a href="https://twitter.com/pskt01" target="_blank" rel="noopener" title="Twitter" class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-[#00abf0] text-slate-300 hover:text-white flex items-center justify-center text-xs transition"><i class="fa fa-twitter"></i></a>
                    <a href="https://www.linkedin.com/company/pskt01" target="_blank" rel="noopener" title="LinkedIn" class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-[#0077b5] text-slate-300 hover:text-white flex items-center justify-center text-xs transition"><i class="fa fa-linkedin"></i></a>
                    <a href="https://www.pinterest.com/vusialkotofficial/" target="_blank" rel="noopener" title="Pinterest" class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-[#c9171e] text-slate-300 hover:text-white flex items-center justify-center text-xs transition"><i class="fa fa-pinterest"></i></a>
                </div>
            </div>

            {{-- Important Links (Accordion on Mobile, Open on Tablet/Desktop) --}}
            <div class="md:col-span-4 border-t border-slate-800 pt-3 md:border-0 md:pt-0">
                <details class="group md:hidden">
                    <summary class="flex items-center justify-between text-white text-xs font-bold uppercase tracking-wider cursor-pointer list-none">
                        <span>Important Links</span>
                        <i class="fa fa-chevron-down text-[10px] text-slate-400 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <ul class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs mt-3">
                        @foreach ([
                            ['VULMS', 'http://vulms.vu.edu.pk'],
                            ['VU Societies', 'http://societies.vu.edu.pk'],
                            ['VU Email', 'http://gmail.vu.edu.pk'],
                            ['VU Contact List', 'http://www.vu.edu.pk/contact.aspx'],
                            ['We Care', 'http://wecare.vu.edu.pk'],
                            ['Global Languages', 'http://gl.vu.edu.pk'],
                            ['Open CourseWare', 'http://ocw.vu.edu.pk'],
                            ['VU Datesheet', 'http://datesheet.vu.edu.pk'],
                            ['Student Handbook', 'http://handbook.vu.edu.pk/'],
                            ['MIT OCW', 'http://ocw.mit.edu/index.htm'],
                            ['Khan Academy', 'http://www.khanacademy.org/'],
                        ] as [$label, $href])
                            <li><a href="{{ $href }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-sky-400 transition truncate block">&rsaquo; {{ $label }}</a></li>
                        @endforeach
                    </ul>
                </details>

                <div class="hidden md:block">
                    <h3 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Important Links</h3>
                    <ul class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs">
                        @foreach ([
                            ['VULMS', 'http://vulms.vu.edu.pk'],
                            ['VU Societies', 'http://societies.vu.edu.pk'],
                            ['VU Email', 'http://gmail.vu.edu.pk'],
                            ['VU Contact List', 'http://www.vu.edu.pk/contact.aspx'],
                            ['We Care', 'http://wecare.vu.edu.pk'],
                            ['Global Languages', 'http://gl.vu.edu.pk'],
                            ['Open CourseWare', 'http://ocw.vu.edu.pk'],
                            ['VU Datesheet', 'http://datesheet.vu.edu.pk'],
                            ['Student Handbook', 'http://handbook.vu.edu.pk/'],
                            ['MIT OCW', 'http://ocw.mit.edu/index.htm'],
                            ['Khan Academy', 'http://www.khanacademy.org/'],
                        ] as [$label, $href])
                            <li><a href="{{ $href }}" target="_blank" rel="noopener" class="text-slate-400 hover:text-sky-400 transition truncate block">&rsaquo; {{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Contact Info (Accordion on Mobile, Open on Tablet/Desktop) --}}
            <div class="md:col-span-4 border-t border-slate-800 pt-3 md:border-0 md:pt-0 text-xs">
                <details class="group md:hidden">
                    <summary class="flex items-center justify-between text-white text-xs font-bold uppercase tracking-wider cursor-pointer list-none">
                        <span>Campuses &amp; Contact</span>
                        <i class="fa fa-chevron-down text-[10px] text-slate-400 group-open:rotate-180 transition-transform"></i>
                    </summary>
                    <div class="space-y-2 mt-3">
                        <div class="p-2.5 rounded-lg bg-slate-900/70 border border-slate-800">
                            <div class="font-bold text-white">Main Campus (Railway Road)</div>
                            <div class="text-slate-400">Next to HBL, City Br., Sialkot • +92 52 4598908-10</div>
                        </div>
                        <div class="p-2.5 rounded-lg bg-slate-900/70 border border-slate-800">
                            <div class="font-bold text-white">Shahabpura Campus</div>
                            <div class="text-slate-400">Near MCB, City Tower, Sialkot • +92 52 3258906-07</div>
                        </div>
                        <div class="text-slate-400 pt-0.5">
                            <i class="fa fa-envelope text-sky-400 mr-1.5"></i>
                            <a href="mailto:info@cci.edu.pk" class="hover:text-white">info@cci.edu.pk</a> &bull;
                            <a href="mailto:pskt01@vu.edu.pk" class="hover:text-white">pskt01@vu.edu.pk</a>
                        </div>
                    </div>
                </details>

                <div class="hidden md:block space-y-2.5">
                    <h3 class="text-white text-xs font-bold uppercase tracking-wider mb-3">Campuses &amp; Contact</h3>
                    <div class="p-2.5 rounded-lg bg-slate-900/70 border border-slate-800">
                        <div class="font-bold text-white">Main Campus (Railway Road)</div>
                        <div class="text-slate-400">Next to HBL, City Br., Sialkot • +92 52 4598908-10</div>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-900/70 border border-slate-800">
                        <div class="font-bold text-white">Shahabpura Campus</div>
                        <div class="text-slate-400">Near MCB, City Tower, Sialkot • +92 52 3258906-07</div>
                    </div>
                    <div class="text-slate-400 pt-0.5">
                        <i class="fa fa-envelope text-sky-400 mr-1.5"></i>
                        <a href="mailto:info@cci.edu.pk" class="hover:text-white">info@cci.edu.pk</a> &bull;
                        <a href="mailto:pskt01@vu.edu.pk" class="hover:text-white">pskt01@vu.edu.pk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-800/80 py-3 px-4 text-center text-[11px] text-slate-500">
        &copy; {{ date('Y') }} Computer Connection Institute (VU Sialkot). All Rights Reserved.
    </div>

    <a href="#home" class="scrollup hidden fixed bottom-12 right-4 w-9 h-9 rounded-full bg-[#003366] hover:bg-[#0066cc] text-white shadow-lg flex items-center justify-center z-50 transition" aria-label="Scroll to top">
        <i class="fa fa-angle-up text-lg"></i>
    </a>
</footer>
