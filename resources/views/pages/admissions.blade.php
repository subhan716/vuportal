@extends('layouts.app')

@section('title', trim('Admissions '.$session).' - Virtual University Sialkot')

@section('hero')
<section class="on-ink mt-[72px] bg-ink text-white md:mt-[103px]">
    <div class="shell py-12 lg:py-16">
        <h1 class="font-display text-4xl leading-tight font-medium text-balance lg:text-[3.5rem]">{{ $session ? $session.' admissions are open' : 'Admissions' }}</h1>
        <div class="my-6 h-px w-20 bg-gold"></div>
        <p class="max-w-[60ch] text-[17px] leading-relaxed text-slate-200">Apply for a Virtual University of Pakistan degree through the Sialkot campuses. VU admits students twice a year: spring (February to March) and fall (August to September).</p>
    </div>
</section>
@endsection

@section('content')
<section id="apply" class="shell grid gap-12 py-12 lg:grid-cols-12 lg:gap-16 lg:py-20">
    <div class="lg:col-span-7">
        <h2 class="heading-section">How to apply</h2>
        <p class="mt-4 text-[17px] leading-relaxed text-prose">Visit either campus with your original educational documents, CNIC or B-Form, two passport size photographs with a blue background, and two sets of attested photocopies of all required documents. The online admission form is filled in there.</p>
        <h3 class="mt-8 font-display text-2xl font-medium text-ink">Basic requirements</h3>
        <ul class="mt-3 border-b border-rule text-base text-ink">
            @foreach ([
                'Valid CNIC or B-Form number',
                'Valid personal email address',
                'Valid personal mobile number',
                'Passport size photograph with blue background',
                'Scanned copy of original educational documents',
                'Applicant’s handwriting sample and signatures',
            ] as $requirement)
                <li class="border-t border-rule py-2.5">{{ $requirement }}</li>
            @endforeach
        </ul>
        <h3 class="mt-8 font-display text-2xl font-medium text-ink">Waiting for your Intermediate result?</h3>
        <p class="mt-2 text-base leading-relaxed text-prose">You may apply with your Intermediate Part-I result card and the roll number slip or date sheet for your Part-II examinations.</p>
        <p class="mt-6"><a href="https://www.vu.edu.pk/Admissions/AdmissionProcedure" target="_blank" rel="noopener" class="text-link text-base">VU’s official admission procedure</a></p>
    </div>
    <div class="lg:col-span-5">
        <h2 id="dates" class="font-display text-2xl font-medium text-ink">Important dates</h2>
        <div class="mt-4">@include('partials.important-dates')</div>
        <h2 class="mt-10 font-display text-2xl font-medium text-ink">Who can join?</h2>
        <p class="mt-3 text-base leading-relaxed text-prose">VU suits working professionals, self-motivated students, military personnel, stay-at-home parents, people with disabilities, HR managers looking for new opportunities for employees, and alumni of any university who have started a career and cannot go back to a traditional campus.</p>
        <ul class="mt-4 list-disc space-y-1.5 pl-5 text-base text-prose">
            @foreach (['Federal Government university', 'World-class course contents', 'Contact with tutors online (MDB, MS Teams, Google Meet)', 'Affordable fee with up to 5 installments', 'Merit and need-based scholarships', 'No age limit for admission', 'Flexibility in making a personalized datesheet'] as $benefit)
                <li>{{ $benefit }}</li>
            @endforeach
        </ul>
    </div>
</section>

<section id="programs" class="border-y border-rule bg-paper">
    <div class="shell py-12 lg:py-20">
        <h2 class="heading-section">Programs offered</h2>
        <p class="mt-4 max-w-[65ch] text-[17px] leading-relaxed text-prose">Listed from the campus brochure. Confirm availability and eligibility with the admission office before you apply.</p>
        <div class="mt-10">
            @foreach ($admissions['levels'] as $level)
                <div class="grid gap-4 border-t border-rule py-7 lg:grid-cols-12">
                    <div class="lg:col-span-3">
                        <h3 class="font-display text-2xl font-medium text-ink">{{ $level['name'] }}</h3>
                        @if ($level['url'])
                            <p class="mt-1"><a href="{{ $level['url'] }}" target="_blank" rel="noopener" class="text-link">Details on vu.edu.pk</a></p>
                        @endif
                    </div>
                    <ul class="gap-x-10 text-base text-ink sm:columns-2 lg:col-span-9 lg:columns-3">
                        @foreach ($level['programs'] as $program)
                            <li class="break-inside-avoid py-1">{{ $program }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <div class="grid gap-4 border-y border-rule py-7 lg:grid-cols-12">
                <h3 class="font-display text-2xl font-medium text-ink lg:col-span-3">Other routes</h3>
                <dl class="grid gap-x-10 gap-y-4 text-base sm:grid-cols-2 lg:col-span-9">
                    @foreach ($admissions['routes'] as $route => $note)
                        <div><dt class="font-semibold text-ink">{{ $route }}</dt><dd class="text-prose">{{ $note }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </div>
        <h3 class="mt-10 font-display text-2xl font-medium text-ink">Faculty posters</h3>
        <ul class="mt-4 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($faculties as $faculty)
                <li>
                    <a href="{{ asset($faculty['poster']) }}" target="_blank" class="group block text-base font-medium text-ink">
                        <x-photo :path="$faculty['poster']" alt="" :widths="[400]" sizes="240px" class="mb-2 aspect-[3/4] w-full border border-rule object-cover object-top" />
                        <span class="group-hover:text-vu group-hover:underline">{{ $faculty['name'] }} poster</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section id="short-courses" class="shell py-12 lg:py-20">
    <h2 class="heading-section">CCI short courses</h2>
    <dl class="mt-8 grid gap-x-16 md:grid-cols-2">
        @foreach ($admissions['short_courses'] as $course => $duration)
            <div class="flex justify-between gap-4 border-t border-rule py-3 text-base"><dt class="font-medium text-ink">{{ $course }}</dt><dd class="text-prose">{{ $duration }}</dd></div>
        @endforeach
    </dl>
    <p class="mt-5"><a href="{{ route('home') }}#programs" class="text-link text-base">Professional courses with full outlines</a></p>
</section>

<section id="checklist" class="border-t border-rule bg-paper">
    <div class="shell grid gap-12 py-12 lg:grid-cols-2 lg:gap-16 lg:py-20">
        <div>
            <h2 class="heading-section">Document checklist</h2>
            <ol class="mt-6 list-decimal space-y-3 pl-6 text-base leading-relaxed text-ink">
                <li>Two passport size pictures with blue background, attested on the back</li>
                <li>Original CNIC, NICOP or B-Form of the candidate, as applicable</li>
                <li>Original Matriculation / O-Level marksheet and equivalence certificate</li>
                <li>Original Intermediate / A-Level marksheet and equivalence certificate</li>
                <li>Original Bachelor / ADP DMC, result card, marksheet or transcript (consolidated, semester-wise or all parts), as applicable</li>
                <li>Original BS / Master’s DMC, result card, marksheet or transcript (consolidated, semester-wise or all parts), as applicable</li>
                <li>Two sets of attested and clear photocopies of all documents</li>
            </ol>
            <h3 class="mt-8 font-display text-2xl font-medium text-ink">Before you come</h3>
            <ul class="mt-3 list-disc space-y-3 pl-5 text-base leading-relaxed text-prose">
                <li>Bring your mobile, with a personal email ID and mobile number for form processing and official communication.</li>
                <li>Bring the originals (items 1 to 6) to fill in the online form. The processing fee, handwriting sample, pictures and hard copies (item 7) are compulsory.</li>
                <li>The admission office accepts or rejects applications on the basis of the data and documents provided.</li>
                <li>Once your form is verified, download the fee voucher from the admission portal and pay through Telenor EasyPaisa or a panel bank named on the voucher.</li>
                <li>Applicants to merit-based programs pay the admission fee after the merit list is announced.</li>
                <li>Admission through general course exemption or the BS entry route is processed after the Equivalence Committee’s decision.</li>
                <li>The University may ask for any other document, certificate or degree if required.</li>
            </ul>
            <p class="mt-6"><a href="{{ asset('images/admissions/check list-both-P.webp') }}" target="_blank" class="text-link text-base">Open the printable checklist</a></p>
        </div>
        <div>
            <h2 class="heading-section">Transferring credits</h2>
            <p class="mt-6 text-base leading-relaxed text-prose">Applicants for course exemption or transfer must meet the eligibility criteria of the degree program, and provide these online and as hard copies:</p>
            <ol class="mt-4 list-decimal space-y-3 pl-6 text-base leading-relaxed text-ink">
                <li>Original NOC / migration certificate from the previous university (non-VU students)</li>
                <li>Original incomplete or partial transcript issued by the Controller of Examinations (VU students may submit attested photocopies)</li>
                <li>Attested syllabus with detailed course contents, verified by the university (non-VU students)</li>
                <li>Course Exemption Proforma in hard copy, filled in at the time of admission (all students)</li>
            </ol>
            <ul class="mt-6 list-disc space-y-3 pl-5 text-base leading-relaxed text-prose">
                <li>Only courses passed in the last five years are considered.</li>
                <li>You need at least a B grade, with 75% content similarity in the respective course.</li>
                <li>Transferred credits cannot exceed half (50%) of the credits required to complete the degree.</li>
            </ul>
            <p class="mt-6"><a href="https://www.vu.edu.pk/Admissions/TransferStudents" target="_blank" rel="noopener" class="text-link text-base">Read VU’s credit transfer policy</a></p>
        </div>
    </div>
</section>

<section class="shell py-12 lg:py-20">
    <h2 class="heading-section mb-8">Admission offices</h2>
    @include('partials.campus-contacts')
</section>
@endsection
