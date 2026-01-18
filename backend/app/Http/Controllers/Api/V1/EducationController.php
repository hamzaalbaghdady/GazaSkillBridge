<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreEducationRequest;
use App\Http\Requests\Api\V1\UpdateEducationRequest;
use App\Models\Education;
use App\Services\EducationService;
use App\Traits\Response;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
{
    use Response;

    public function __construct()
    {
        $this->authorizeResource(Education::class, 'education');
    }
    public function store(StoreEducationRequest $request, EducationService $service)
    {
        $education = $service->create($request->validated(), $request);
        return $this->created('Education Created Successfully', $education);
    }
    public function update(UpdateEducationRequest $request, Education $education, EducationService $service)
    {
        $education = $service->update($request->validated(), $request, $education);
        return $this->updated('Education Updated Successfully', $education);
    }
    public function destroy(Education $education, EducationService $service)
    {
        try {

            $service->delete($education);
            return $this->deleted();

        } catch(Exception $ex) {
            Log::error('Education deletion failed', [
                'error' => $ex->getMessage(),
                'education_id' => $education->id,
                'trace' => $ex->getTraceAsString()
            ]);
            return $this->failed('Something went wrong while deleting education record.', 500);
        }
    }
    public function index(Request $request)
    {
        $educations = $request->user()->profile->educations;
        return $educations;
    }
    public function show(Education $education)
    {
        return response()->json($education);
    }
}
