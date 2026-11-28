<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseSubmission;
use App\Models\Enrollment;
use App\Models\PromotionRequest;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Demo data so the project can be shown right after `php artisan migrate --seed`.
 * Admin login:  admin@learnbridge.com  /  admin123
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard(); // allow setting created_at for realistic demo dates

        $admin = User::create([
            'name' => 'Nayem Rahman',
            'email' => 'admin@learnbridge.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Sadia Islam',
            'email' => 'staff@learnbridge.com',
            'password' => 'staff123',
            'role' => 'staff',
        ]);

        Setting::put([
            'hero_title' => 'Bridging the Gap Between Learning and Success',
            'hero_text' => 'Discover online learning opportunities, develop new skills, and learn from dedicated instructors—all through Learn Bridge.',
            'about_text' => 'LearnBridge started with a simple idea: good teachers and eager students should be able to find each other easily. We list courses from qualified teachers, help families choose the right one over the phone, and give young learners a free place to practise handwriting.',
            'handwriting_text' => 'Children can practise Bangla and English handwriting right on the screen — with a finger on a phone, a stylus on a tablet, or a mouse on a computer. No account, no app to install.',
            'teach_text' => 'Teachers, tutors and skilled professionals can submit their courses. Our team reviews every submission, publishes it, and can help you promote it to the right students.',
            'contact_phone' => '+880 1711-234567',
            'contact_email' => 'hello@learnbridge.com.bd',
            'contact_address' => 'House 12, Road 3, Shantinagar, Dhaka-1217',
            'facebook_url' => 'https://facebook.com/learnbridgebd',
            'office_hours' => 'Sat – Thu, 10:00 AM – 8:00 PM',
        ]);

        $cats = collect(['Academic', 'Language', 'Technology', 'Skills', 'Handwriting', 'Religious', 'Arts'])
            ->mapWithKeys(fn ($n) => [$n => Category::create(['name' => $n, 'slug' => Str::slug($n)])]);

        // ---- Teachers who came through the submission form ----
        $t1 = Teacher::create(['name' => 'Arif Hossain', 'phone' => '01712345678', 'email' => 'arif.dev@gmail.com',
            'background' => 'Full-stack developer with 6 years of experience. Has trained more than 300 students in web development at a Dhaka IT institute.']);
        $t2 = Teacher::create(['name' => 'Hafez Abdullah Al Mamun', 'phone' => '01819876543',
            'background' => 'Hafez and Qari, teaching Quran recitation with Tajweed for 10 years.']);
        $t3 = Teacher::create(['name' => 'Nusrat Jahan', 'phone' => '01911223344', 'email' => 'nusrat.designs@gmail.com',
            'background' => 'Freelance graphic designer on Fiverr, Level 2 seller.']);
        $t4 = Teacher::create(['name' => 'Kamrul Islam', 'phone' => '01555667788', 'email' => 'kamrul.chem@yahoo.com',
            'background' => 'Lecturer of Chemistry at a private college in Mirpur.']);
        $t5 = Teacher::create(['name' => 'Rumana Afroz', 'phone' => '01622113355',
            'background' => 'Primary school teacher, 8 years. Loves teaching phonics.']);

        $courses = [
            ['Spoken English for Beginners', 'Language', null, 'spoken-english', 'Farhana Akter', 'live', '3 Months', 24, 2500, 'Sat, Mon, Wed · 8:00 PM', true,
                'Start speaking English with confidence. Daily-life conversation, pronunciation and simple grammar in small live batches.'],
            ['Class 6–8 Math Foundation', 'Academic', null, 'math-foundation', 'Md. Rakibul Hasan', 'hybrid', '4 Months', 32, 3000, 'Sun, Tue · 5:00 PM', true,
                'Build a strong base in fractions, algebra and geometry following the national curriculum, with weekly practice tests.'],
            ['SSC Physics Complete Preparation', 'Academic', null, 'ssc-physics', 'Tanvir Ahmed', 'live', '6 Months', 48, 4500, 'Fri · 10:00 AM', true,
                'Chapter-wise concepts, creative questions (CQ) and MCQ practice for SSC candidates. Board question solving every week.'],
            ['Beautiful Handwriting for Kids', 'Handwriting', null, 'bangla-handwriting', 'Sharmin Sultana', 'live', '2 Months', 16, 1500, 'Sat, Thu · 4:00 PM', true,
                'A guided course for ages 4–9 that pairs live classes with the LearnBridge digital practice sheets. Bangla and English letters, words and sentences.'],
            ['Basic Computer & Microsoft Office', 'Skills', null, 'computer-office', 'Imran Kabir', 'recorded', '6 Weeks', 18, 1800, null, false,
                'Learn computer basics, typing, Word, Excel and PowerPoint at your own pace with recorded lessons and assignments.'],
            ['IELTS Preparation (Band 7+)', 'Language', null, 'ielts', 'Shahriar Kabir', 'live', '2 Months', 20, 7000, 'Mon, Wed, Fri · 9:00 PM', false,
                'All four modules with mock tests and personal feedback on writing and speaking.'],
            ['Drawing & Art for Kids', 'Arts', null, 'drawing-kids', 'Tania Rahman', 'live', '2 Months', 12, 1200, null, false,
                'Fun drawing classes for children. (Draft – not visible yet.)', 'draft'],
            ['Primary English Grammar', 'Academic', null, 'english-grammar', 'Rumana Afroz', 'recorded', '1 Month', 10, 800, null, false,
                'Parts of speech, tense and sentences for Class 3–5.', 'unpublished'],
        ];

        $made = [];
        foreach ($courses as $c) {
            $made[$c[0]] = $this->course($cats, ...$c);
        }

        // ---- Teacher submissions in different stages ----
        $web = $this->submission($t1, $cats['Technology'], 'Web Development with HTML, CSS & JavaScript',
            "Learn to build real websites from scratch.\n\nWhat you will learn:\n• HTML5 page structure\n• CSS layouts with Flexbox and Grid\n• JavaScript basics and DOM\n• Building and hosting a portfolio site\n\nEvery class has a small project. Suitable for beginners.",
            '4 Months', 36, 6000, 'hybrid', 'web-development', 'published', 20);
        $quran = $this->submission($t2, $cats['Religious'], 'Quran Recitation with Tajweed',
            "Correct Makhraj, Tajweed rules and fluent recitation. Separate batches for children and adults. Female teacher available for sisters.",
            '3 Months', 36, 2000, 'live', 'quran-tajweed', 'published', 15);
        $canva = $this->submission($t3, $cats['Skills'], 'Graphic Design with Canva',
            "Design social media posts, posters and thumbnails using Canva. Learn colour, typography and layout basics, then start selling designs.",
            '1 Month', 10, 1200, 'recorded', 'canva-design', 'published', 9);
        $this->submission($t4, $cats['Academic'], 'HSC Chemistry 1st Paper',
            "Full syllabus of HSC Chemistry 1st paper with board question analysis and weekly exams. Classes on Zoom with recorded backup.",
            '5 Months', 40, 4000, 'live', null, 'pending_review', 1);
        $this->submission($t5, $cats['Language'], 'Phonics for Little Learners',
            "Jolly-phonics style lessons for ages 4–6. Letter sounds, blending and first reading words with songs and games.",
            '2 Months', 16, 1500, 'live', null, 'under_discussion', 3);
        $this->submission($t4, $cats['Academic'], 'Organic Chemistry Crash Course',
            "Short revision course before admission tests covering reactions and mechanisms.",
            '3 Weeks', 9, 1500, 'live', null, 'contacted', 2);

        // publish the approved ones into real courses
        foreach ([$web, $quran, $canva] as $sub) {
            $course = Course::create([
                'category_id' => $sub->category_id, 'teacher_id' => $sub->teacher_id, 'title' => $sub->title,
                'slug' => Course::uniqueSlug($sub->title), 'thumbnail' => $sub->thumbnail,
                'short_description' => Str::limit(strtok($sub->description, "\n"), 180),
                'description' => $sub->description, 'duration' => $sub->duration, 'classes_count' => $sub->classes_count,
                'fee' => $sub->fee, 'instructor_name' => $sub->teacher->name, 'mode' => $sub->teaching_method,
                'status' => 'published', 'is_featured' => $sub->title !== 'Graphic Design with Canva',
                'created_at' => $sub->created_at->copy()->addDays(2),
            ]);
            $sub->update(['course_id' => $course->id]);
            $made[$course->title] = $course;
        }

        // ---- Enrollment requests over the last two weeks ----
        $names = [
            ['Tasnim Ahmed', 'Rezaul Ahmed', 'Class 7'], ['Rafi Hasan', null, '22 years'], ['Mim Akter', 'Shirin Akter', 'Class 4'],
            ['Sakib Al Hasan', 'Abdul Hasan', 'Class 10'], ['Nabila Chowdhury', null, 'HSC candidate'], ['Ayaan Rahman', 'Mizanur Rahman', '6 years'],
            ['Fahim Shahriar', null, 'University 2nd year'], ['Jannatul Ferdous', 'Rokeya Begum', 'Class 6'], ['Tanjim Islam', null, '19 years'],
            ['Arpita Das', 'Sumon Das', 'Class 9'], ['Mahir Faisal', 'Faisal Ahmed', '8 years'], ['Sumaiya Khan', null, 'Job holder'],
            ['Ridwan Kabir', 'Humayun Kabir', 'Class 8'], ['Lamia Haque', 'Enamul Haque', 'Class 3'], ['Shuvo Paul', null, '25 years'],
            ['Nafisa Tabassum', 'Golam Mostafa', 'Class 10'], ['Ishrak Hossain', null, 'Class 11'], ['Raisa Binte Alam', 'Shahidul Alam', '5 years'],
        ];
        $statuses = ['new_lead', 'new_lead', 'new_lead', 'contacted', 'interested', 'confirmed', 'enrolled', 'enrolled', 'cancelled'];
        $map = [
            0 => 'Class 6–8 Math Foundation', 1 => 'Spoken English for Beginners', 2 => 'Beautiful Handwriting for Kids',
            3 => 'SSC Physics Complete Preparation', 4 => 'IELTS Preparation (Band 7+)', 5 => 'Beautiful Handwriting for Kids',
            6 => 'Web Development with HTML, CSS & JavaScript', 7 => 'Class 6–8 Math Foundation', 8 => 'Graphic Design with Canva',
            9 => 'SSC Physics Complete Preparation', 10 => 'Quran Recitation with Tajweed', 11 => 'Spoken English for Beginners',
            12 => 'Class 6–8 Math Foundation', 13 => 'Beautiful Handwriting for Kids', 14 => 'Web Development with HTML, CSS & JavaScript',
            15 => 'SSC Physics Complete Preparation', 16 => 'Basic Computer & Microsoft Office', 17 => 'Quran Recitation with Tajweed',
        ];
        $messages = [null, 'Is there any weekend batch?', 'My daughter is very weak in handwriting.', null, 'Please call after 7pm.',
            null, 'I am a complete beginner, is that ok?', null, null, 'What is the class time?', null, 'Can I pay in two parts?'];

        foreach ($names as $i => [$student, $guardian, $age]) {
            $when = now()->subDays(13 - (int) floor($i * 13 / count($names)))->setTime(rand(9, 22), rand(0, 59));
            $status = $i >= 14 ? 'new_lead' : $statuses[$i % count($statuses)];
            $e = Enrollment::create([
                'course_id' => $made[$map[$i]]->id,
                'student_name' => $student, 'guardian_name' => $guardian,
                'phone' => '01' . [7, 8, 9, 5, 6, 3][$i % 6] . str_pad((string) rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'age_or_class' => $age, 'message' => $messages[$i % count($messages)],
                'status' => $status, 'ip_address' => '103.4.' . rand(1, 250) . '.' . rand(1, 250),
                'created_at' => $when, 'updated_at' => $when,
            ]);
            if (in_array($status, ['contacted', 'interested', 'confirmed'])) {
                $e->notes()->create(['user_id' => $admin->id, 'body' => [
                    'contacted' => 'Called once, guardian asked to call back in the evening.',
                    'interested' => 'Interested. Wants to see class schedule first — sent on WhatsApp.',
                    'confirmed' => 'Confirmed admission. Payment via bKash expected tomorrow.',
                ][$status], 'follow_up_on' => now()->addDays(rand(0, 2))->toDateString()]);
            }
        }

        // ---- Promotion requests ----
        $p1 = PromotionRequest::create(['course_id' => $made['Web Development with HTML, CSS & JavaScript']->id, 'teacher_name' => 'Arif Hossain',
            'phone' => '01712345678', 'objective' => 'Launch a new batch', 'budget' => '8,000 – 10,000 BDT',
            'target_audience' => 'University students and fresh graduates in Dhaka', 'message' => 'New batch starts on the 15th. Need at least 20 students.',
            'status' => 'in_discussion', 'created_at' => now()->subDays(5)]);
        $p1->notes()->create(['user_id' => $admin->id, 'body' => 'Shared 2 Facebook ad packages. Teacher will decide by Sunday.', 'follow_up_on' => now()->addDay()->toDateString()]);
        PromotionRequest::create(['course_id' => $made['Graphic Design with Canva']->id, 'teacher_name' => 'Nusrat Jahan',
            'phone' => '01911223344', 'objective' => 'Get more enrollments', 'budget' => '3,000 BDT',
            'target_audience' => 'Housewives and students who want to freelance', 'status' => 'new_request', 'created_at' => now()->subHours(6)]);
        PromotionRequest::create(['course_id' => $made['Quran Recitation with Tajweed']->id, 'teacher_name' => 'Hafez Abdullah Al Mamun',
            'phone' => '01819876543', 'objective' => 'Fill remaining seats', 'budget' => '5,000 BDT', 'status' => 'completed',
            'message' => 'Ramadan batch', 'created_at' => now()->subDays(12)]);

        Testimonial::insert([
            ['name' => 'Shirin Akter', 'role' => 'Guardian, Class 4 student', 'body' => 'My daughter practises on the handwriting page every evening on my phone. The stars make her want to do one more letter. Her Bangla writing has really improved.', 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rafi Hasan', 'role' => 'Spoken English student', 'body' => 'I filled the form at night and they called me the next morning. The batch is small, so the teacher actually listens to everyone.', 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Arif Hossain', 'role' => 'Instructor, Web Development', 'body' => 'Submitting my course was simple. The team suggested a few changes to the description and published it within two days.', 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        ContactMessage::create(['name' => 'Habibur Rahman', 'phone' => '01700112233', 'message' => 'Do you have any offline branch in Mirpur?']);
        ContactMessage::create(['name' => 'Farzana Yasmin', 'phone' => '01822334455', 'email' => 'farzana@example.com', 'message' => 'Can the handwriting practice be used by a whole class in school?', 'is_read' => true]);

        $this->call(PracticeSheetSeeder::class);
    }

    private function course($cats, $title, $cat, $teacher, $thumb, $instructor, $mode, $duration, $classes, $fee, $schedule, $featured, $short, $status = 'published'): Course
    {
        $long = $short . "\n\nWho is this course for?\nStudents and learners who want a guided, step-by-step program with a real teacher.\n\nWhat you get:\n• Live or recorded classes as mentioned above\n• Class notes and practice materials\n• Regular feedback from the instructor\n• Support from the LearnBridge team";

        return Course::create([
            'category_id' => $cats[$cat]->id,
            'title' => $title,
            'slug' => Course::uniqueSlug($title),
            'thumbnail' => 'uploads/courses/' . $thumb . '.jpg',
            'short_description' => $short,
            'description' => $long,
            'duration' => $duration,
            'classes_count' => $classes,
            'schedule' => $schedule,
            'fee' => $fee,
            'instructor_name' => $instructor,
            'mode' => $mode,
            'status' => $status,
            'is_featured' => $featured,
            'created_at' => now()->subDays(rand(20, 60)),
        ]);
    }

    private function submission($teacher, $cat, $title, $desc, $duration, $classes, $fee, $method, $thumb, $status, $daysAgo): CourseSubmission
    {
        return CourseSubmission::create([
            'teacher_id' => $teacher->id,
            'category_id' => $cat->id,
            'title' => $title,
            'description' => $desc,
            'duration' => $duration,
            'classes_count' => $classes,
            'fee' => $fee,
            'teaching_method' => $method,
            'thumbnail' => $thumb ? 'uploads/courses/' . $thumb . '.jpg' : null,
            'status' => $status,
            'created_at' => now()->subDays($daysAgo),
        ]);
    }
}
