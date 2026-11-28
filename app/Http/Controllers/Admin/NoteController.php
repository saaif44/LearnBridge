<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseSubmission;
use App\Models\Enrollment;
use App\Models\Note;
use App\Models\PromotionRequest;
use App\Models\Teacher;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /** Only these models can receive notes - stops someone posting a random class name. */
    private const TYPES = [
        'enrollment' => Enrollment::class,
        'submission' => CourseSubmission::class,
        'promotion' => PromotionRequest::class,
        'teacher' => Teacher::class,
    ];

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:' . implode(',', array_keys(self::TYPES))],
            'id' => ['required', 'integer'],
            'body' => ['required', 'string', 'max:2000'],
            'follow_up_on' => ['nullable', 'date'],
        ]);

        $model = (self::TYPES[$data['type']])::findOrFail($data['id']);
        $model->notes()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'follow_up_on' => $data['follow_up_on'] ?? null,
        ]);

        return back()->with('success', 'Note added.');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return back()->with('success', 'Note removed.');
    }

    public function followUps()
    {
        $notes = Note::with(['notable', 'user'])->whereNotNull('follow_up_on')
            ->orderBy('follow_up_on')->paginate(25);

        return view('admin.followups', compact('notes'));
    }
}
