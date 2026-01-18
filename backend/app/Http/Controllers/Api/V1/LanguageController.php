<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Enums\Role;
use App\Models\Language;
use App\Traits\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    use Response;

    public function __construct()
    {
        $this->authorizeResource(Language::class, 'language');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
        ]);
        $language = Language::create($validated);

        return $this->created();
    }

    public function update(Request $request, Language $language)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|max:100',
        ]);
        $language->update($validated);

        return $this->updated();
    }

    public function destroy(Request $request, Language $language)
    {
        $language->delete();
        return $this->deleted();
    }

    public function show(Language $language)
    {
        return response()->json($language);
    }

    public function index()
    {
        $languages = Language::all();
        return response()->json($languages);

    }
    public function attach(Request $request, language $language)
    {
        $validated = $request->validate([
            'language_id' => 'required|exists:languages,id',
            'proficiency' => 'nullable|string',
        ]);

        // Check if user is a jobSeeker
        if(Auth::user()->role !== Role::JobSeeker) {
            abort(403, 'Unauthorized Role!');
        }
        $this->authorize('attach', $language);

        $jobSeeker = Auth::user();
        $jobSeeker->profile->languages()->syncWithoutDetaching([
            $validated['language_id'] => [
                'proficiency' => $validated['proficiency'] ?? 'beginner'
            ]
        ]);

        return $this->created('Language Attached Successfully.');
    }

    public function detach($language_id, language $language)
    {
        // Check if user is a jobSeeker
        if(Auth::user()->role !== Role::JobSeeker) {
            abort(403, 'Unauthorized Role!');
        }

        $jobSeeker = Auth::user();

        // Check if jobSeeker has this language
        if (!$jobSeeker->profile->languages()->where('languages.id', $language_id)->exists()) {
            abort(404, 'Language not attached to profile.');
        }
        $this->authorize('detach', $language);

        $jobSeeker->profile->languages()->detach($language_id);
        return $this->deleted('Language Detached Successfully');
    }

    public function updateProficiency(Request $request, $language_id, language $language)
    {
        $validated = $request->validate([
            'proficiency' => 'nullable|string',
        ]);

        // Check if user is a jobSeeker
        if(Auth::user()->role !== Role::JobSeeker) {
            abort(403, 'Unauthorized Role!');
        }
        $jobSeeker = Auth::user();

        // Check if jobSeeker has this language
        if (!$jobSeeker->profile->languages()->where('languages.id', $language_id)->exists()) {
            abort(404, 'Language not attached to profile.');
        }

        $this->authorize('updateProficiency', $language);

        $jobSeeker->profile->languages()->updateExistingPivot($language_id, ['proficiency' => $validated['proficiency']]);

        return $this->updated();
    }
}
