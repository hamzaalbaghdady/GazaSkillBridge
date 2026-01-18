<?php

namespace App\Services;

use App\Models\Education;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EducationService
{
    public function create(array $data, $request)
    {
        $user = $request->user();

        // Prepare file paths first
        if ($request->hasFile('certificate')) {
            try {
                $data['certificate_url'] = $this->handleFileUpload(
                    $request->file('certificate'),
                    $user,
                    'certificate'
                );
                Log::info('Certificate upload path:', ['path' => $data['certificate_url']]);
            } catch (\Exception $e) {
                Log::error('Certificate upload failed:', ['error' => $e->getMessage()]);
            }
        }

        if ($request->hasFile('script')) {
            try {
                $data['script_url'] = $this->handleFileUpload(
                    $request->file('script'),
                    $user,
                    'script'
                );
                Log::info('Script upload path:', ['path' => $data['script_url']]);
            } catch (\Exception $e) {
                Log::error('Script upload failed:', ['error' => $e->getMessage()]);
            }
        }


        // Create with all data including file paths
        $education = $user->profile->educations()->create($data);

        return $education;
    }

    public function update(array $data, $request, $education)
    {
        $user = $request->user();

        // Remove any file objects from data array (safety check)
        unset($data['certificate'], $data['script']);

        // Handle certificate file upload
        if ($request->hasFile('certificate')) {
            try {
                // 1. DELETE OLD FILE FIRST
                if ($education->certificate_url && Storage::disk('public')->exists($education->certificate_url)) {
                    Storage::disk('public')->delete($education->certificate_url);
                    Log::info('Old certificate deleted:', ['path' => $education->certificate_url]);
                }

                // 2. Upload new file
                $data['certificate_url'] = $this->handleFileUpload(
                    $request->file('certificate'),
                    $user,
                    'certificate'
                );
                Log::info('New certificate uploaded:', ['path' => $data['certificate_url']]);
            } catch (\Exception $e) {
                Log::error('Certificate upload failed:', ['error' => $e->getMessage()]);
                // Don't include in data if upload failed
                unset($data['certificate_url']);
            }
        }

        // Handle script file upload
        if ($request->hasFile('script')) {
            try {
                // 1. DELETE OLD FILE FIRST
                if ($education->script_url && Storage::disk('public')->exists($education->script_url)) {
                    Storage::disk('public')->delete($education->script_url);
                    Log::info('Old script deleted:', ['path' => $education->script_url]);
                }

                // 2. Upload new file
                $data['script_url'] = $this->handleFileUpload(
                    $request->file('script'),
                    $user,
                    'script'
                );
                Log::info('New script uploaded:', ['path' => $data['script_url']]);
            } catch (\Exception $e) {
                Log::error('Script upload failed:', ['error' => $e->getMessage()]);
                // Don't include in data if upload failed
                unset($data['script_url']);
            }
        }

        Log::info('Updating education with data:', $data);
        $education->update($data);

        return $education->fresh();
    }

    public function delete($education)
    {
        Log::info('Deleting education files:', [
                'certificate_url' => $education->certificate_url,
                'script_url' => $education->script_url,
                'storage_default' => config('filesystems.default'),
            ]);

        if ($education->certificate_url) {
            // Check if file exists first
            $exists = Storage::disk('public')->exists($education->certificate_url);
            Log::info('Certificate file exists?', ['exists' => $exists, 'path' => $education->certificate_url]);

            if ($exists) {
                Storage::disk('public')->delete($education->certificate_url);
                Log::info('Certificate file deleted');
            }
        }

        if ($education->script_url) {
            $exists = Storage::disk('public')->exists($education->script_url);
            Log::info('Script file exists?', ['exists' => $exists, 'path' => $education->script_url]);

            if ($exists) {
                Storage::disk('public')->delete($education->script_url);
                Log::info('Script file deleted');
            }
        }

        $education->delete();
    }
    public function handleFileUpload($file, $user, $type)
    {
        // Debug the file object
        Log::info("handleFileUpload called:", [
            'type' => $type,
            'file_valid' => $file->isValid(),
            'file_path' => $file->getPathname(),
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'file_error' => $file->getError(),
        ]);

        if (!$file->isValid()) {
            throw new \Exception("File upload failed with error code: " . $file->getError());
        }

        $filename = Str::slug($user->first_name . '_' . $user->last_name)
            . "_{$type}_" . now()->timestamp . '_' . uniqid()
            . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs("education", $filename, 'public');

        // Verify the file was actually stored
        $fullPath = Storage::disk('public')->path($path);
        Log::info('File stored:', [
            'path' => $path,
            'full_path' => $fullPath,
            'file_exists' => Storage::disk('public')->exists($path),
        ]);

        return $path;
    }

}
