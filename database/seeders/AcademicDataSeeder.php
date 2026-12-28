<?php

namespace Database\Seeders;

use App\Models\Achiever;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\FacultyMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AcademicDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Courses
        $coursesRaw = ltrim((string) @file_get_contents(storage_path('app/courses.json')), "\xEF\xBB\xBF");
        $coursesData = json_decode($coursesRaw, true) ?? [];
        $cOrder = 1;
        foreach ($coursesData as $slug => $cData) {
            $overview = '';
            $modules = [];
            $curMod = 'Curriculum Modules';
            foreach ($cData['lines'] ?? [] as $line) {
                if (! $overview && strlen($line) > 60) {
                    $overview = $line;
                }
                if (strlen($line) < 45 && ! str_contains($line, '.') && ! str_contains($line, ',')) {
                    $curMod = $line;
                    $modules[$curMod] ??= [];
                } else {
                    $modules[$curMod][] = $line;
                }
            }
            $course = Course::updateOrCreate(['slug' => $slug], [
                'title' => $cData['title'],
                'image_path' => $cData['image'] ?? null,
                'overview' => $overview,
                'sort_order' => $cOrder++,
                'is_active' => true,
            ]);
            $course->modules()->delete();
            $mOrder = 1;
            foreach ($modules as $mTitle => $topics) {
                if (! empty($topics)) {
                    CourseModule::create([
                        'course_id' => $course->id,
                        'title' => $mTitle,
                        'topics' => $topics,
                        'sort_order' => $mOrder++,
                    ]);
                }
            }
        }

        // 2. Achievers
        Achiever::truncate();
        $achRaw = ltrim((string) @file_get_contents(storage_path('app/achievers.json')), "\xEF\xBB\xBF");
        $achData = json_decode($achRaw, true) ?? [];
        foreach (['gold_medalists' => 'gold_medalist', 'position_holders' => 'position_holder'] as $key => $type) {
            $latestFirst = collect($achData[$key] ?? [])->sortByDesc(fn (array $item): int => (int) ($item['details'][3] ?? $item['group'] ?? 0))->values();
            foreach ($latestFirst as $idx => $item) {
                $details = $item['details'] ?? [];
                Achiever::create([
                    'type' => $type,
                    'name' => $details[0] ?? 'Student',
                    'convocation_group' => $details[3] ?? $item['group'] ?? 'Convocation',
                    'degree' => $details[1] ?? null,
                    'cgpa' => trim(Str::after($details[2] ?? '', 'CGPA:')) ?: null,
                    'image_path' => $item['image'] ?? null,
                    'photo_focus' => (int) (config('portal.photo_focus')[$item['image'] ?? ''] ?? 50),
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // 3. Faculty
        FacultyMember::truncate();
        $faculty = [
            ['Sohail Amir Khan', 'CEO', 'BE (Aerospace) QA & QC', '', 'info@cci.edu.pk', 'Both'],
            ['Muhammad Shahid Munir', 'IT Administrator', 'PGD', 'Networks, Graphics, Advertising', 'shahid@cci.edu.pk', 'Both'],
            ['Memoona Ilyas', 'Academic Incharge', 'MSBA, BSCS', 'Management, Computer Science', 'memoona@cci.edu.pk', 'Railway Road'],
            ['Yasar Imran', 'Associate Incharge (Railway Road)', 'MBA', 'Administration & Academics', 'yasar@cci.edu.pk', 'Railway Road'],
            ['Fatima Jawad', 'Associate Incharge (Shahabpura)', 'MBA', 'Administration & Academics', 'fatima@cci.edu.pk', 'Shahabpura'],
            ['Sadaf Fatima', 'Accounts Officer', 'Graduation', 'Accounts', 'sfatima@cci.edu.pk', 'Both'],
            ['Muhammad Umar Alamgir', 'Associate Network Admin', '', 'Networks & Hardware', 'umar@cci.edu.pk', 'Shahabpura'],
            ['Muhammad Umair Afzal', 'Associate Network Admin', '', 'Networks & Softwares, Graphics', 'umair@cci.edu.pk', 'Railway Road'],
            ['Aneeq Ahmed', 'Lab Administrator', 'BBIT', 'Networks & Softwares', 'aneeq@cci.edu.pk', 'Both'],
            ['Arslan Ahmed', 'Information Officer', 'BA', 'Marketing', 'arslan@cci.edu.pk', 'Both'],
        ];
        foreach ($faculty as $i => [$name, $desig, $qual, $dept, $email, $campus]) {
            FacultyMember::create([
                'name' => $name,
                'designation' => $desig,
                'qualification' => $qual ?: null,
                'department' => $dept ?: null,
                'email' => $email,
                'campus' => $campus,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
