<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ResumeController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    public function index(Request $request)
    {
        Log::info("attempt message is here", $request->user()->id);
        $resumes = Resume::where('user_id', $request->user()->id)->get();
        return response()->json($resumes);
    }

public function store(Request $request)
{
    // Log everything the frontend sent
    Log::info('Attempting to store resume.', ['data' => $request->all()]);

    try {
        // Validate both the user_id and other fields
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id', // frontend must send user_id
            'title' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'linkedin' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'experience' => 'nullable|array',
            'education' => 'nullable|array',
            'experience.*.description' => 'nullable|array',
            'experience.*.description.*' => 'nullable|string',
            'experience.*.company' => 'required_with:experience|string|max:255',
            'experience.*.position' => 'required_with:experience|string|max:255',
            'experience.*.city' => 'nullable|string',
            'experience.*.state' => 'nullable|string',
            'experience.*.startDate' => 'required_with:experience|date',
            'experience.*.endDate' => 'nullable|date|after_or_equal:experience.*.startDate',
            'education.*.institution' => 'required_with:education|string|max:255',
            'education.*.degree' => 'required_with:education|string|max:255',
            'education.*.field' => 'nullable|string',
            'education.*.city' => 'nullable|string',
            'education.*.state' => 'nullable|string',
            'education.*.startDate' => 'required_with:education|date',
            'education.*.endDate' => 'required_with:education|date|after_or_equal:education.*.startDate',
            'skills' => 'nullable|array',
            'projects' => 'nullable|array',
            'certifications' => 'nullable|array',
            'ai_enhanced' => 'boolean',
        ]);

        // Use user_id from the validated data
        $userId = $validated['user_id'];

        // Log which user is saving the resume
        Log::info('User ID received from frontend.', ['user_id' => $userId]);

        // Create the resume record
        $resume = Resume::create([
            'id' => Str::uuid(),
            'user_id' => $userId,
            ...$validated,
        ]);

        Log::info('Resume stored successfully.', [
            'resume_id' => $resume->id,
            'user_id' => $userId
        ]);

        return response()->json($resume, 201);

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::warning('Resume validation failed.', [
            'errors' => $e->errors()
        ]);
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        Log::error('Failed to store resume.', [
            'exception' => $e->getMessage(),
        ]);
        return response()->json([
            'message' => 'An unexpected error occurred while saving the resume.'
        ], 500);
    }
}


    public function show($id)
    {
        // This method is intended to get all resumes for a specific user.
        // The $id parameter is the user's ID.
        Log::info("Fetching resumes for user ID.", ['user_id' => $id]);
    
        // It's better to use `get()` to retrieve a collection of resumes.
        $resumes = Resume::where("user_id", $id)->get();
        Log::info("Resumes found for user.", ['count' => $resumes->count()]);
    
        return response()->json($resumes);
    }

    public function update(Request $request, $id)
    {
        $resume = Resume::findOrFail($id);
        // $this->authorize('update', $resume); // Authorization check removed as requested.
    
        Log::info('Attempting to update resume.', ['id' => $id, 'data' => $request->all()]);
    
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'full_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email',
            'phone' => 'nullable|string|max:50',
            'linkedin' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'experience' => 'nullable|array',
            'experience.*.description' => 'nullable|array',
            'experience.*.description.*' => 'nullable|string',
            'experience.*.company' => 'required_with:experience|string|max:255',
            'experience.*.position' => 'required_with:experience|string|max:255',
            'experience.*.city' => 'nullable|string',
            'experience.*.state' => 'nullable|string',
            'experience.*.startDate' => 'required_with:experience|date',
            'experience.*.endDate' => 'nullable|date|after_or_equal:experience.*.startDate',
            'education' => 'nullable|array',
            'education.*.institution' => 'required_with:education|string|max:255',
            'education.*.degree' => 'required_with:education|string|max:255',
            'education.*.field' => 'nullable|string',
            'education.*.city' => 'nullable|string',
            'education.*.state' => 'nullable|string',
            'education.*.startDate' => 'required_with:education|date',
            'education.*.endDate' => 'required_with:education|date|after_or_equal:education.*.startDate',
            'skills' => 'nullable|array',
            'projects' => 'nullable|array',
            'certifications' => 'nullable|array',
            'ai_enhanced' => 'sometimes|boolean',
        ]);
    
        $resume->update($validated);
        Log::info('Resume updated successfully.', ['id' => $resume->id]);
        return response()->json($resume);
    }

    public function destroy(Request $request, $id)
    {
        $resume = Resume::findOrFail($id);

        // Manual check to ensure the authenticated user owns the resume.
        // if ($request->user()->id !== $resume->user_id) {
        //     return response()->json(['message' => 'Unauthorized'], 403);
        // }

        $resume->delete();

        return response()->json(['message' => 'Resume deleted successfully']);
    }
}
