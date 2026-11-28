<?php

namespace Database\Seeders;

use App\Models\PracticeCategory;
use App\Models\PracticeSheet;
use Illuminate\Database\Seeder;

/**
 * Handwriting content. Bangla letters, kar-chinha words and juktakhor words
 * are taken from the LearnBridge printed handwriting book, so the digital
 * sheets and the printed book match.
 */
class PracticeSheetSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Basic Writing', 'basic-writing', 'en', '〰', 'Straight lines, curves and loops to warm up small hands before letters.', [
                ['Straight Lines', 'stroke', "|\n—\n/\n\\", 'Draw each line from top to bottom or left to right without lifting your pencil.', '3-5 years', 'Play', 'easy'],
                ['Curves & Circles', 'stroke', "O\nC\nU\n∩", 'Go round slowly. Start at the top for circles.', '3-5 years', 'Play', 'easy'],
                ['Zigzag & Waves', 'stroke', "VVV\nWW\n~~~\nZZ", 'Keep the pencil on the paper and move like a wave.', '4-6 years', 'Nursery', 'medium'],
            ]],
            ['বাংলা বর্ণমালা (Bangla Alphabet)', 'bangla-alphabet', 'bn', 'অ', 'স্বরবর্ণ ও ব্যঞ্জনবর্ণ ধাপে ধাপে লেখা শিখি।', [
                ['স্বরবর্ণ (অ – ঔ)', 'letter', "অ\nআ\nই\nঈ\nউ\nঊ\nঋ\nএ\nঐ\nও\nঔ", 'মাত্রা রেখার নিচে অক্ষর লেখো। প্রথম ঘরের অক্ষরটি দেখে বাকিগুলো ট্রেস করো।', '4-6 years', 'Play', 'easy'],
                ['ব্যঞ্জনবর্ণ ১ (ক – ঞ)', 'letter', "ক\nখ\nগ\nঘ\nঙ\nচ\nছ\nজ\nঝ\nঞ", 'আগে মাত্রা টানো, তারপর অক্ষরের বাকি অংশ লেখো।', '4-6 years', 'Nursery', 'easy'],
                ['ব্যঞ্জনবর্ণ ২ (ট – ন)', 'letter', "ট\nঠ\nড\nঢ\nণ\nত\nথ\nদ\nধ\nন", 'অক্ষরগুলো সমান আকারে লেখার চেষ্টা করো।', '5-7 years', 'Nursery', 'easy'],
                ['ব্যঞ্জনবর্ণ ৩ (প – হ)', 'letter', "প\nফ\nব\nভ\nম\nয\nর\nল\nশ\nষ\nস\nহ", 'ধীরে ধীরে, সুন্দর করে লেখো।', '5-7 years', 'KG', 'medium'],
                ['ব্যঞ্জনবর্ণ ৪ (ড় – ঁ)', 'letter', "ড়\nঢ়\nয়\nৎ\nং\nঃ\nঁ", 'ছোট চিহ্নগুলোর জায়গা খেয়াল করো।', '5-7 years', 'KG', 'medium'],
            ]],
            ['বাংলা সংখ্যা (Bangla Numbers)', 'bangla-numbers', 'bn', '১', 'বাংলা অঙ্ক ০ থেকে ২০ পর্যন্ত লেখা।', [
                ['বাংলা অঙ্ক (০ – ৯)', 'number', "০\n১\n২\n৩\n৪\n৫\n৬\n৭\n৮\n৯", 'প্রতিটি সংখ্যা উপরের দিক থেকে শুরু করো।', '4-6 years', 'Play', 'easy'],
                ['বাংলা সংখ্যা (১০ – ২০)', 'number', "১০\n১১\n১২\n১৩\n১৪\n১৫\n১৬\n১৭\n১৮\n১৯\n২০", 'দুই অঙ্কের সংখ্যা পাশাপাশি সমান করে লেখো।', '5-7 years', 'KG', 'medium'],
            ]],
            ['বাংলা শব্দ (Bangla Words)', 'bangla-words', 'bn', 'কা', 'কারচিহ্ন, যুক্তবর্ণ, মাস, দিন ও ফুলের নাম দিয়ে শব্দ লেখা।', [
                ['আ-কার ও ই-কার', 'word', "খাতা\nপাতা\nছাতা\nতিন\nরবি\nশিশির", 'কারচিহ্ন কোথায় বসে খেয়াল করো।', '6-8 years', 'Class 1', 'easy'],
                ['উ-কার, এ-কার ও ও-কার', 'word', "খুকু\nমধু\nপুকুর\nমেঘ\nলেখক\nচোখ\nনৌকা", 'শব্দটি একবারে, মাত্রা টেনে লেখো।', '6-8 years', 'Class 1', 'medium'],
                ['যুক্তবর্ণের শব্দ', 'word', "ক্ষমা\nস্কুল\nগল্প\nশব্দ\nঅঙ্ক\nকষ্ট\nউচ্চ\nসম্মান", 'যুক্তবর্ণ দুই অক্ষর মিলে তৈরি — ধীরে লেখো।', '7-9 years', 'Class 2', 'hard'],
                ['বাংলা বারো মাস', 'word', "বৈশাখ\nজ্যৈষ্ঠ\nআষাঢ়\nশ্রাবণ\nভাদ্র\nআশ্বিন\nকার্তিক\nঅগ্রহায়ণ\nপৌষ\nমাঘ\nফাল্গুন\nচৈত্র", 'মাসের নামগুলো ক্রমানুসারে লেখো।', '7-9 years', 'Class 2', 'medium'],
                ['সাত দিন ও ফুলের নাম', 'word', "শনিবার\nরবিবার\nসোমবার\nমঙ্গলবার\nবুধবার\nবৃহস্পতিবার\nশুক্রবার\nশাপলা\nগোলাপ\nশিউলি", 'বড় শব্দগুলো দুই ভাগে ভেবে লেখো।', '7-9 years', 'Class 2', 'medium'],
            ]],
            ['বাংলা বাক্য (Bangla Sentences)', 'bangla-sentences', 'bn', 'বা', 'ছোট ছোট বাক্য সুন্দর করে লেখা।', [
                ['সহজ বাক্য', 'sentence', "আমাদের দেশের নাম বাংলাদেশ।\nসদা সত্য কথা বলা উচিত।\nআমি রোজ বই পড়ি।", 'শব্দের মাঝে সমান ফাঁকা রাখো।', '7-9 years', 'Class 2', 'medium'],
                ['প্রবাদ ও উক্তি', 'sentence', "বিদ্যা সকল ধনের মধ্যে শ্রেষ্ঠ ধন।\nপরিশ্রম সৌভাগ্যের প্রসূতি।\nশিক্ষা মানুষকে আলোকিত করে।", 'প্রথমে কপি মোডে চেষ্টা করো, তারপর ফ্রি রাইটিং।', '9-11 years', 'Class 4', 'hard'],
            ]],
            ['English Alphabet', 'english-alphabet', 'en', 'Aa', 'Capital and small letters on a four-line notebook.', [
                ['Capital Letters A – M', 'letter', "A\nB\nC\nD\nE\nF\nG\nH\nI\nJ\nK\nL\nM", 'Capital letters touch the top red line and sit on the third line.', '4-6 years', 'Play', 'easy'],
                ['Capital Letters N – Z', 'letter', "N\nO\nP\nQ\nR\nS\nT\nU\nV\nW\nX\nY\nZ", 'Keep every letter the same height.', '4-6 years', 'Play', 'easy'],
                ['Small Letters a – m', 'letter', "a\nb\nc\nd\ne\nf\ng\nh\ni\nj\nk\nl\nm", 'Small letters live between the two blue lines. Tall ones go up, g and j go down.', '5-7 years', 'Nursery', 'easy'],
                ['Small Letters n – z', 'letter', "n\no\np\nq\nr\ns\nt\nu\nv\nw\nx\ny\nz", 'p, q and y have tails that go below the line.', '5-7 years', 'Nursery', 'medium'],
                ['Capital & Small Pairs', 'letter', "Aa\nBb\nCc\nDd\nEe\nGg\nHh\nRr", 'Write the capital and small letter side by side.', '5-7 years', 'KG', 'medium'],
            ]],
            ['English Numbers', 'english-numbers', 'en', '123', 'Digits and number names.', [
                ['Digits 0 – 9', 'number', "0\n1\n2\n3\n4\n5\n6\n7\n8\n9", 'Start every digit from the top.', '4-6 years', 'Play', 'easy'],
                ['Number Names', 'word', "one\ntwo\nthree\nfour\nfive\nsix\nseven\neight\nnine\nten", 'Spell each number name carefully.', '6-8 years', 'Class 1', 'medium'],
            ]],
            ['English Words', 'english-words', 'en', 'W', 'Everyday words, months and days.', [
                ['My First Words', 'word', "apple\nball\ncat\ndog\negg\nfish\ngoat\nhat", 'Leave a little space between letters.', '5-7 years', 'KG', 'easy'],
                ['Days of the Week', 'word', "Saturday\nSunday\nMonday\nTuesday\nWednesday\nThursday\nFriday", 'Days always start with a capital letter.', '7-9 years', 'Class 2', 'medium'],
                ['Months of the Year', 'word', "January\nFebruary\nMarch\nApril\nMay\nJune\nJuly\nAugust\nSeptember\nOctober\nNovember\nDecember", 'Watch the spelling of February and Wednesday!', '7-9 years', 'Class 3', 'medium'],
            ]],
            ['English Sentences', 'english-sentences', 'en', 'Ss', 'Short sentences for neat, joined-up practice.', [
                ['Simple Sentences', 'sentence', "I love my country.\nThe sun is hot.\nWe go to school.", 'Start with a capital letter and end with a full stop.', '7-9 years', 'Class 2', 'medium'],
                ['Pangram Practice', 'sentence', "The quick brown fox jumps over the lazy dog.\nPractice makes a man perfect.\nEducation is the key to success.", 'This sentence has every letter of the alphabet!', '10-12 years', 'Class 5', 'hard'],
            ]],
            ['Copywriting Practice', 'copywriting', 'en', '✎', 'Copy beautiful lines to build speed and neatness (best in Copy mode).', [
                ['Good Habits', 'sentence', "Knowledge is power.\nHonesty is the best policy.\nTime and tide wait for none.", 'Read the line, then copy it without looking again.', '10-12 years', 'Class 5', 'hard'],
                ['সুন্দর লেখার অভ্যাস', 'sentence', "হাতের লেখা সুন্দর করা একটি সাধনা।\nঅনুশীলনই সাফল্যের চাবিকাঠি।", 'একটি লাইন পড়ে মনে রেখে লেখো।', '10-12 years', 'Class 5', 'hard'],
            ]],
        ];

        $order = 0;
        foreach ($data as [$name, $slug, $lang, $badge, $desc, $sheets]) {
            $cat = PracticeCategory::create([
                'name' => $name, 'slug' => $slug, 'language' => $lang, 'badge' => $badge,
                'description' => $desc, 'sort_order' => $order++,
            ]);

            foreach ($sheets as $i => [$title, $type, $text, $instructions, $age, $class, $difficulty]) {
                PracticeSheet::create([
                    'practice_category_id' => $cat->id,
                    'title' => $title,
                    'slug' => $slug . '-' . ($i + 1),
                    'language' => preg_match('/[\x{0980}-\x{09FF}]/u', $text) ? 'bn' : 'en',
                    'content_type' => $type,
                    'practice_text' => $text,
                    'instructions' => $instructions,
                    'age_group' => $age,
                    'class_level' => $class,
                    'difficulty' => $difficulty,
                    'is_published' => true,
                    'sort_order' => $i,
                    'practice_count' => rand(12, 240),
                ]);
            }
        }
    }
}
