<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Enums\Role;
use App\Models\Skill;
use App\Traits\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{
    use Response;

    public function __construct()
    {
        $this->authorizeResource(Skill::class, 'skill');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
        ]);
        $skill = Skill::create($validated);

        return $this->created();
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|max:100',
        ]);
        $skill->update($validated);

        return $this->updated();
    }

    public function destroy(Request $request, Skill $skill)
    {
        $skill->delete();
        return $this->deleted();
    }

    public function show(Skill $skill)
    {
        return response()->json($skill);
    }

    public function index()
    {
        $skills = Skill::all();
        return response()->json($skills);

    }
    public function attach(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'skill_id' => 'required|exists:skills,id',
            'proficiency' => 'nullable|string',
        ]);

        // Check if user is a jobSeeker
        if(Auth::user()->role !== Role::JobSeeker) {
            abort(403, 'Unauthorized Role!');
        }
        $this->authorize('attach', $skill);

        $jobSeeker = Auth::user();
        $jobSeeker->profile->skills()->syncWithoutDetaching([
            $validated['skill_id'] => [
                'proficiency' => $validated['proficiency'] ?? 'beginner'
            ]
        ]);

        return $this->created('Skill Attached Successfully.');
    }

    public function detach($skill_id, Skill $skill)
    {
        // Check if user is a jobSeeker
        if(Auth::user()->role !== Role::JobSeeker) {
            abort(403, 'Unauthorized Role!');
        }

        $jobSeeker = Auth::user();

        // Check if jobSeeker has this skill
        if (!$jobSeeker->profile->skills()->where('skills.id', $skill_id)->exists()) {
            abort(404, 'Skill not attached to profile.');
        }
        $this->authorize('detach', $skill);

        $jobSeeker->profile->skills()->detach($skill_id);
        return $this->deleted('Skill Detached Successfully');
    }

    public function updateProficiency(Request $request, $skill_id, Skill $skill)
    {
        $validated = $request->validate([
            'proficiency' => 'nullable|string',
        ]);

        // Check if user is a jobSeeker
        if(Auth::user()->role !== Role::JobSeeker) {
            abort(403, 'Unauthorized Role!');
        }
        $jobSeeker = Auth::user();

        // Check if jobSeeker has this skill
        if (!$jobSeeker->profile->skills()->where('skills.id', $skill_id)->exists()) {
            abort(404, 'Skill not attached to profile.');
        }

        $this->authorize('updateProficiency', $skill);

        $jobSeeker->profile->skills()->updateExistingPivot($skill_id, ['proficiency' => $validated['proficiency']]);

        return $this->updated();
    }
}
