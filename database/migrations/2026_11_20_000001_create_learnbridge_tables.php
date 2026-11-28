<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | Core tables for LearnBridge.
 | Kept in one file so the whole schema can be read top to bottom
 | (makes it easier to explain during the viva too).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20)->index();
            $table->string('email')->nullable();
            $table->text('background')->nullable();
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('thumbnail')->nullable();
            $table->string('short_description', 300);
            $table->longText('description')->nullable();
            $table->string('duration', 60)->nullable();      // e.g. "3 Months"
            $table->unsignedSmallInteger('classes_count')->nullable();
            $table->string('schedule')->nullable();           // e.g. "Sat, Mon, Wed - 8pm"
            $table->unsignedInteger('fee')->nullable();       // BDT, null = free / ask
            $table->string('instructor_name');
            $table->string('mode', 20)->default('live');      // live | recorded | hybrid
            $table->string('status', 20)->default('draft');   // draft | published | unpublished
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('student_name');
            $table->string('guardian_name')->nullable();
            $table->string('phone', 20);
            $table->string('age_or_class', 60)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('new_lead');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('course_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete(); // filled after publishing
            $table->string('title');
            $table->longText('description');
            $table->string('duration', 60);
            $table->unsignedSmallInteger('classes_count');
            $table->unsignedInteger('fee')->nullable();
            $table->string('teaching_method', 20);            // live | recorded | hybrid
            $table->string('thumbnail')->nullable();
            $table->text('additional_info')->nullable();
            $table->string('status', 30)->default('pending_review');
            $table->timestamps();
        });

        Schema::create('promotion_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('teacher_name');
            $table->string('phone', 20);
            $table->string('objective')->nullable();
            $table->string('budget', 60)->nullable();
            $table->string('target_audience')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('new_request');
            $table->timestamps();
        });

        // One notes table for every kind of lead (enrollment, submission, promotion, teacher)
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->morphs('notable');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->date('follow_up_on')->nullable();
            $table->timestamps();
        });

        Schema::create('practice_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('language', 10)->default('bn');   // bn | en | mixed
            $table->string('badge', 10)->nullable();         // short glyph shown on the card, e.g. "অ" or "Aa"
            $table->string('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('practice_sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('language', 10)->default('bn');
            $table->string('content_type', 20)->default('letter'); // letter | word | sentence | number | stroke
            $table->text('practice_text');     // one item per line
            $table->text('tracing_text')->nullable(); // optional, falls back to practice_text
            $table->string('instructions')->nullable();
            $table->string('age_group', 30)->nullable();   // e.g. "4-6 years"
            $table->string('class_level', 30)->nullable(); // e.g. "Play", "Class 1"
            $table->string('difficulty', 10)->default('easy');
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedInteger('practice_count')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();   // "Guardian of a Class 2 student"
            $table->text('body');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'contact_messages', 'testimonials', 'practice_sheets', 'practice_categories',
                  'notes', 'promotion_requests', 'course_submissions', 'enrollments', 'courses',
                  'teachers', 'categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
