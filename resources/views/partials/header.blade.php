<header class="fixed top-0 left-0 right-0 z-[9999]">
    {{-- Top University Utility Bar --}}
    <div class="bg-[#0a192f] text-slate-300 text-xs py-1.5 px-4 hidden md:block border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-5">
                <span><i class="fa fa-university text-[#38bdf8] mr-1.5"></i>Campus Code: <strong class="text-white">PSKT01</strong></span>
                <span><i class="fa fa-phone text-[#38bdf8] mr-1.5"></i>+92 52 4598908 - 10</span>
                <a href="mailto:info@cci.edu.pk" class="hover:text-white transition"><i class="fa fa-envelope text-[#38bdf8] mr-1.5"></i>info@cci.edu.pk</a>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('contact') }}" class="text-sky-300 hover:text-white font-semibold transition">
                    Contact Us
                </a>
            </div>
        </div>
    </div>

    {{-- Main Glassmorphic Navbar --}}
    <div class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center justify-between gap-4">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <img src="{{ asset('images/cci-logo.jpg') }}" alt="CCI Logo" class="h-11 w-11 rounded-lg object-cover border border-slate-200 shadow-sm">
                <div class="leading-tight">
                    <span class="block text-base sm:text-lg font-extrabold text-[#0a192f] tracking-tight group-hover:text-[#0066cc] transition">CCI • VU Sialkot</span>
                    <span class="block text-[11px] font-medium text-slate-500">Computer Connection Institute</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-1 text-[13px] font-semibold text-slate-700">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'text-[#0066cc] bg-blue-50/80' : 'hover:text-[#0066cc] hover:bg-slate-50' }}">
                    Home
                </a>

                {{-- Campus Life Dropdown --}}
                <div class="relative group">
                    <button type="button" class="px-3.5 py-2 rounded-lg flex items-center gap-1.5 hover:text-[#0066cc] hover:bg-slate-50 transition cursor-pointer {{ request()->routeIs('campus.*') ? 'text-[#0066cc] bg-blue-50/80' : '' }}">
                        <span>Campus Life</span>
                        <i class="fa fa-chevron-down text-[10px] opacity-70"></i>
                    </button>
                    <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full pt-2 w-60 z-50">
                        <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                            {{-- Virtual Tours Sub-menu --}}
                            <div class="relative group/sub">
                                <a href="#" onclick="return false;" class="flex items-center justify-between px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">
                                    <span>Virtual Tours</span>
                                    <i class="fa fa-chevron-right text-[9px] opacity-60"></i>
                                </a>
                                <div class="invisible opacity-0 translate-x-1 group-hover/sub:visible group-hover/sub:opacity-100 group-hover/sub:translate-x-0 transition-all duration-150 absolute left-full top-0 pl-1 w-52">
                                    <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                                        <a href="{{ route('campus.tour', 'railway-road') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Railway Road Campus</a>
                                        <a href="{{ route('campus.tour', 'shahabpura') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Shahab Pura Campus</a>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('campus.faculty') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Campus Faculty</a>

                            {{-- Event Gallery Sub-menu --}}
                            <div class="relative group/sub">
                                <a href="#" onclick="return false;" class="flex items-center justify-between px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">
                                    <span>Event Gallery</span>
                                    <i class="fa fa-chevron-right text-[9px] opacity-60"></i>
                                </a>
                                <div class="invisible opacity-0 translate-x-1 group-hover/sub:visible group-hover/sub:opacity-100 group-hover/sub:translate-x-0 transition-all duration-150 absolute left-full top-0 pl-1 w-52">
                                    <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                                        <a href="{{ route('campus.event', 'sports-gala-1') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Sport Gala</a>
                                        <a href="{{ route('campus.event', 'itcd-inter-city-49') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">ITCD</a>
                                        <a href="{{ route('campus.event', '1st-convocation-48') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Convocation</a>
                                        <a href="{{ route('campus.event', 'independence-day-50') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Independence Day</a>
                                        <a href="{{ route('campus.event', 'teacher-training-46') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Teacher Workshop</a>
                                        <a href="{{ route('campus.event', 'programming-competition-47') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Program Competition</a>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('campus.facilities') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Campus Facilities</a>
                            <a href="{{ route('campus.gold-medalists') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Gold Medalist</a>
                            <a href="{{ route('campus.position-holders') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Position Holder</a>
                        </div>
                    </div>
                </div>

                {{-- Academic Program Dropdown --}}
                <div class="relative group">
                    <button type="button" class="px-3.5 py-2 rounded-lg flex items-center gap-1.5 hover:text-[#0066cc] hover:bg-slate-50 transition cursor-pointer {{ request()->routeIs('programs.*') ? 'text-[#0066cc] bg-blue-50/80' : '' }}">
                        <span>Academic Program</span>
                        <i class="fa fa-chevron-down text-[10px] opacity-70"></i>
                    </button>
                    <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full pt-2 w-56 z-50">
                        <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                            {{-- VU Programs Sub-menu --}}
                            <div class="relative group/sub">
                                <a href="#" onclick="return false;" class="flex items-center justify-between px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">
                                    <span>VU Programs</span>
                                    <i class="fa fa-chevron-right text-[9px] opacity-60"></i>
                                </a>
                                <div class="invisible opacity-0 translate-x-1 group-hover/sub:visible group-hover/sub:opacity-100 group-hover/sub:translate-x-0 transition-all duration-150 absolute left-full top-0 pl-1 w-60">
                                    <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                                        <a href="http://www.vu.edu.pk/pages/FacultyofArts.aspx" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Faculty of Arts</a>
                                        <a href="http://www.vu.edu.pk/pages/FacultyofCS_IT.aspx" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Faculty of CS &amp; IT</a>
                                        <a href="http://www.vu.edu.pk/pages/FacultyofEducation.aspx" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Faculty of Education</a>
                                        <a href="http://www.vu.edu.pk/pages/FacultyofManagement.aspx" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Faculty of Management</a>
                                        <a href="http://www.vu.edu.pk/pages/FacultyofScience_Technology.aspx" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Faculty of Science &amp; Technology</a>
                                        <a href="http://www.vu.edu.pk/pages/CertificateCourses" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Certificate Courses</a>
                                        <a href="http://www.vu.edu.pk/pages/ZeroSemester.aspx" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Zero Semester</a>
                                        <a href="http://www.vu.edu.pk/pages/AdditionalSpecialization.aspx" target="_blank" rel="noopener" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Specialization Certificate</a>
                                    </div>
                                </div>
                            </div>

                            {{-- CCI Programs Sub-menu --}}
                            <div class="relative group/sub">
                                <a href="#" onclick="return false;" class="flex items-center justify-between px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">
                                    <span>CCI Programs</span>
                                    <i class="fa fa-chevron-right text-[9px] opacity-60"></i>
                                </a>
                                <div class="invisible opacity-0 translate-x-1 group-hover/sub:visible group-hover/sub:opacity-100 group-hover/sub:translate-x-0 transition-all duration-150 absolute left-full top-0 pl-1 w-60">
                                    <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                                        <a href="{{ route('programs.show', 'it-office') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">IT Office</a>
                                        <a href="{{ route('programs.show', 'web-designing') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Web Page Designing</a>
                                        <a href="{{ route('programs.show', 'graphic-design') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Graphic Designing</a>
                                        <a href="{{ route('programs.show', 'advance-hardware') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Advance Hardware</a>
                                        <a href="{{ route('programs.show', 'networking-plus') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Networking Plus</a>
                                        <a href="{{ route('programs.show', 'ccna') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">CCNA</a>
                                        <a href="{{ route('programs.show', 'peachtree') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">PeachTree</a>
                                        <a href="{{ route('programs.show', 'import-export') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Import &amp; Export Management</a>
                                        <a href="{{ route('programs.show', 'ielts') }}" class="block px-4 py-1.5 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">IELTS</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- About Dropdown --}}
                <div class="relative group">
                    <button type="button" class="px-3.5 py-2 rounded-lg flex items-center gap-1.5 hover:text-[#0066cc] hover:bg-slate-50 transition cursor-pointer {{ request()->routeIs('about.*') ? 'text-[#0066cc] bg-blue-50/80' : '' }}">
                        <span>About</span>
                        <i class="fa fa-chevron-down text-[10px] opacity-70"></i>
                    </button>
                    <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full pt-2 w-52 z-50">
                        <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                            <a href="{{ route('about.page', 'welcome') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Welcome Message</a>
                            <a href="{{ route('about.page', 'ceo-message') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">CEO Message</a>
                            <a href="{{ route('about.page', 'affiliations') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">Affiliations</a>
                            <a href="{{ route('about.page', 'harassment-policy') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-[#0066cc]">HEC Harassment Policy</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('contact') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('contact') ? 'text-[#0066cc] bg-blue-50/80' : 'hover:text-[#0066cc] hover:bg-slate-50' }}">
                    Contact
                </a>
            </nav>

            {{-- Right Actions: Sleek Inline Search Bar + Apply CTA --}}
            <div class="flex items-center gap-3">
                <form action="{{ route('search') }}" method="GET"
                      class="hidden sm:flex items-center bg-slate-100/90 hover:bg-slate-100 focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0066cc]/30 focus-within:border-[#0066cc] border border-slate-200 rounded-full px-3.5 py-1.5 transition-all duration-200 w-48 lg:w-56 focus-within:w-64">
                    <i class="fa fa-search text-slate-400 text-xs mr-2"></i>
                    <input type="text" name="query" value="{{ request('query') }}"
                           placeholder="Search campus, events..."
                           class="w-full bg-transparent text-xs text-slate-800 placeholder-slate-400 focus:outline-none">
                </form>

                {{-- Mobile / Tablet Hamburger --}}
                <button type="button" id="mobile-menu-toggle" aria-label="Toggle Menu"
                        class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <i class="fa fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Mobile / Tablet Drawer --}}
        <div id="mobile-menu-drawer" class="hidden lg:hidden bg-white border-t border-slate-200 max-h-[80vh] overflow-y-auto px-4 py-4 space-y-3 shadow-lg">
            <form action="{{ route('search') }}" method="GET" class="flex items-center bg-slate-100 border border-slate-200 rounded-full px-3.5 py-2">
                <i class="fa fa-search text-slate-400 text-xs mr-2"></i>
                <input type="text" name="query" value="{{ request('query') }}" placeholder="Search campus, events..."
                       class="w-full bg-transparent text-xs text-slate-800 focus:outline-none">
            </form>

            <nav class="space-y-1 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 hover:text-[#0066cc]">Home</a>

                <details class="group">
                    <summary class="px-3 py-2 rounded-lg hover:bg-blue-50 cursor-pointer flex items-center justify-between list-none">
                        <span>Campus Life</span>
                        <i class="fa fa-chevron-down text-xs opacity-60"></i>
                    </summary>
                    <div class="pl-5 space-y-1 py-1 text-xs font-medium text-slate-600">
                        <a href="{{ route('campus.tour', 'railway-road') }}" class="block py-1.5 hover:text-[#0066cc]">Railway Road Campus Tour</a>
                        <a href="{{ route('campus.tour', 'shahabpura') }}" class="block py-1.5 hover:text-[#0066cc]">Shahabpura Campus Tour</a>
                        <a href="{{ route('campus.faculty') }}" class="block py-1.5 hover:text-[#0066cc]">Campus Faculty</a>
                        <a href="{{ route('campus.facilities') }}" class="block py-1.5 hover:text-[#0066cc]">Campus Facilities</a>
                        <a href="{{ route('campus.gold-medalists') }}" class="block py-1.5 hover:text-[#0066cc]">Gold Medalists</a>
                        <a href="{{ route('campus.position-holders') }}" class="block py-1.5 hover:text-[#0066cc]">Position Holders</a>
                    </div>
                </details>

                <details class="group">
                    <summary class="px-3 py-2 rounded-lg hover:bg-blue-50 cursor-pointer flex items-center justify-between list-none">
                        <span>Academic Program</span>
                        <i class="fa fa-chevron-down text-xs opacity-60"></i>
                    </summary>
                    <div class="pl-5 space-y-1 py-1 text-xs font-medium text-slate-600">
                        <a href="{{ route('programs.show', 'it-office') }}" class="block py-1.5 hover:text-[#0066cc]">IT Office</a>
                        <a href="{{ route('programs.show', 'web-designing') }}" class="block py-1.5 hover:text-[#0066cc]">Web Page Designing</a>
                        <a href="{{ route('programs.show', 'graphic-design') }}" class="block py-1.5 hover:text-[#0066cc]">Graphic Designing</a>
                        <a href="{{ route('programs.show', 'ccna') }}" class="block py-1.5 hover:text-[#0066cc]">CCNA</a>
                        <a href="{{ route('programs.show', 'ielts') }}" class="block py-1.5 hover:text-[#0066cc]">IELTS</a>
                    </div>
                </details>

                <details class="group">
                    <summary class="px-3 py-2 rounded-lg hover:bg-blue-50 cursor-pointer flex items-center justify-between list-none">
                        <span>About</span>
                        <i class="fa fa-chevron-down text-xs opacity-60"></i>
                    </summary>
                    <div class="pl-5 space-y-1 py-1 text-xs font-medium text-slate-600">
                        <a href="{{ route('about.page', 'welcome') }}" class="block py-1.5 hover:text-[#0066cc]">Welcome Message</a>
                        <a href="{{ route('about.page', 'ceo-message') }}" class="block py-1.5 hover:text-[#0066cc]">CEO Message</a>
                        <a href="{{ route('about.page', 'affiliations') }}" class="block py-1.5 hover:text-[#0066cc]">Affiliations</a>
                        <a href="{{ route('about.page', 'harassment-policy') }}" class="block py-1.5 hover:text-[#0066cc]">HEC Harassment Policy</a>
                    </div>
                </details>

                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg hover:bg-blue-50 hover:text-[#0066cc]">Contact</a>
            </nav>
        </div>
    </div>
</header>
