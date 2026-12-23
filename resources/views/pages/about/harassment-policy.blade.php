@extends('layouts.app')

@section('title', 'Protection Against Harassment Policy - CCI VU Sialkot')

@section('hero')
    <x-page-hero title="Protection against harassment of women at the workplace" lead="You will be heard and protected irrespective of any discrimination, including gender." />
@endsection

@section('content')
    <x-section-nav group="about" />

    <section class="border-b border-rule bg-paper">
        <div class="shell grid gap-x-10 gap-y-8 py-12 lg:grid-cols-12 lg:py-16">
            <h2 class="font-display text-[clamp(1.75rem,1.4rem+1.6vw,2.75rem)] leading-tight font-medium tracking-[-0.035em] text-ink lg:col-span-4">Who to contact</h2>
            <div class="grid gap-8 md:grid-cols-3 lg:col-span-8">
                @foreach ([
                    ['Railway Road Campus', $about->text('focal_railway_name'), $about->text('focal_railway_phone'), $about->text('focal_railway_email')],
                    ['Shahabpura Campus', $about->text('focal_shahabpura_name'), $about->text('focal_shahabpura_phone'), $about->text('focal_shahabpura_email')],
                    ['Virtual University', 'Harassment protection', null, 'harassment.protection@vu.edu.pk'],
                ] as [$place, $person, $phone, $email])
                    <div class="border-t-2 border-ink pt-4 text-base">
                        <h3 class="text-prose">{{ $place }}{{ $phone ? ' focal person' : '' }}</h3>
                        <p class="mt-1 font-display text-xl font-medium tracking-[-0.02em] text-ink">{{ $person }}</p>
                        @if ($phone)
                            <p class="mt-1"><a href="tel:{{ preg_replace('/[^\d+]/', '', Str::before($phone, '-')) }}" class="inline-flex min-h-11 items-center font-medium text-ink transition-colors hover:text-vu hover:underline">{{ $phone }}</a></p>
                        @endif
                        <p><a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center font-medium wrap-anywhere text-vu hover:underline">{{ $email }}</a></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <article class="shell section-space">
        <div class="max-w-[68ch] space-y-5 text-lg leading-[1.7] text-prose lg:ml-[33.333%] [&_h2]:pt-8 [&_h2]:font-display [&_h2]:text-[clamp(1.625rem,1.4rem+1vw,2.25rem)] [&_h2]:leading-tight [&_h2]:font-medium [&_h2]:tracking-[-0.03em] [&_h2]:text-ink [&_ol]:list-decimal [&_ol]:space-y-3 [&_ol]:pl-6 [&_strong]:font-semibold [&_strong]:text-ink">
            <p>In accordance with the “Protection against Harassment of Women at the Workplace Act, 2010 (Amendment, 2022),” Virtual University has established an inquiry committee consisting of three members, including:</p>
            <ol>
                <li>Convener Inquiry Committee</li>
                <li>Member Inquiry Committee</li>
                <li>Member/Secretary Inquiry Committee</li>
            </ol>
            <p>Virtual University aims to create a safe working environment that is free of harassment, abuse, and intimidation to fulfill their right to work with dignity. It will also enable higher productivity and a better quality of life at work. This Act builds on the principles of equal opportunity for men and women and their right to earn a livelihood without fear of discrimination as stipulated in the Constitution. The Act, its amendment and the related policy are:</p>
            <ol>
                <li>The Protection Against Harassment Act 2010</li>
                <li>The Protection Against Harassment of Women at the Workplace (Amendment) Act, 2022</li>
                <li>The Higher Education Commission Policy on Protection Against Sexual Harassment in Higher Education Institutions</li>
            </ol>
            <p>As responsible citizens, staff and students, we must be aware of our rights.</p>

            <h2>Definition of harassment</h2>
            <p>All are advised to read the Act’s definition of “Harassment” before launching any complaint. The inquiry committee follows the definition of “Harassment” given in the Act, including but not limited to:</p>
            <blockquote class="space-y-4 border-l-4 border-gold pl-5 font-medium text-ink">
                <p>“Any unwelcome sexual advance, request for sexual favors, stalking or cyberstalking or other verbal, visual or written communication or physical conduct of a sexual nature or sexually demeaning attitudes, including any gesture or expression conveying derogatory connotation causing interference with work performance or creating an intimidating, hostile or offensive work environment, or the attempt to punish the complainant for refusal to comply to such a request or is made a condition for employment;</p>
                <p>or</p>
                <p>Discrimination on basis of gender, which may or may not be sexual in nature, but which may embody a discriminatory and prejudicial mindset or notion, resulting in discriminatory behavior on basis of gender against the complainant;”</p>
            </blockquote>
            <p>The above is unacceptable behavior in the organization and at the workplace, including any interaction or situation that is linked to official work or official activity outside the office.</p>

            <h2>Explanation</h2>
            <p>There are three significant manifestations of harassment in the work environment:</p>
            <ol>
                <li><strong>Abuse of authority.</strong> A demand by a person in authority, such as a supervisor, for sexual favors for the complainant to keep or obtain certain job benefits, be it a wage increase, a promotion, a training opportunity, a transfer, or the job itself.</li>
                <li><strong>Creating a hostile environment.</strong> Any unwelcome sexual advance, request for sexual favors, or other verbal or physical conduct of a sexual nature, which interferes with an individual’s work performance or creates an intimidating, hostile, abusive, or offensive work environment; or any discrimination based on the gender which may or may not be sexual in nature, but which may embody a discriminatory and prejudicial mindset or notion resulting in discriminatory behavior on basis of gender. The typical “hostile environment” claim, in general, requires finding a pattern of offensive conduct, however, in cases where the harassment is particularly severe, such as in cases involving physical contact, a single offensive incident will constitute a violation.</li>
                <li><strong>Retaliation.</strong> The refusal to grant a sexual favor can result in retaliation, which may include limiting the employee’s options for future promotions or training, distorting the evaluation reports, generating gossip against the employee, or other ways of limiting access to his/her rights. Such behavior is also a part of the harassment.</li>
            </ol>
            <p><strong>The above are unacceptable behaviors at the Virtual University of Pakistan.</strong></p>

            <h2>Procedure for filing a complaint</h2>
            <p>Before lodging a complaint, the complainant shall make himself/herself understand the definition and explanation of harassment (as illustrated above) and only then should file a complaint.</p>

            <h2>Contents of the complaint</h2>
            <ol>
                <li>The complaint may contain:
                    <ol class="mt-3 list-[lower-alpha]!">
                        <li>Comprehensive statement of all facts, with all necessary details relating to an incident of harassment at the workplace;</li>
                        <li>All documents, evidence, or other supporting material, in whatever form it may be, such as audio, video, or documentary or in any other form;</li>
                        <li>Names of witnesses; and</li>
                        <li>Any other material, detail, evidence, or person, which will be relied upon or have any relation with the incident.</li>
                    </ol>
                </li>
                <li>The complainant shall undertake that information contained in his/her complaint is true and correct to the best of his/her knowledge and beliefs.</li>
                <li>The complaint shall be duly signed by the complainant or if he or she cannot sign shall fix the thumb impression.</li>
            </ol>
            <p>Feel free to inbox us at <a href="mailto:harassment.protection@vu.edu.pk" class="text-link wrap-anywhere text-vu">harassment.protection@vu.edu.pk</a> if you face any issue that falls under the domain of harassment, as explained in the Protection against Harassment of Women at the Workplace Act, 2010, and Protection against Harassment of Women at the Workplace (Amendments) Act, 2022.</p>
            <p><strong>Please remember, do not misuse this platform. We protect everyone’s rights and dignity.</strong></p>

            <div class="flex flex-wrap items-center gap-x-8 gap-y-4 pt-8 text-base text-vu">
                <a href="{{ asset('images/harassment-of-women/harassment-women.pdf') }}" target="_blank" class="btn bg-ink text-white hover:bg-vu">Open the policy PDF <x-arrow /></a>
                <span>Original poster: <a href="{{ asset('images/harassment-of-women/harassment-women-01.webp') }}" target="_blank" class="text-link">page 1</a>, <a href="{{ asset('images/harassment-of-women/harassment-women-02.webp') }}" target="_blank" class="text-link">page 2</a></span>
            </div>
        </div>
    </article>

    @include('partials.page-notices')
@endsection
