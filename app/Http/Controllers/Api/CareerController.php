<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Career_Apply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;


class CareerController extends Controller
{
    public function index()
    {
        try {
            // Check if careers table exists
            if (!Schema::hasTable('careers')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Careers table not found. Please run database migrations.',
                    'data' => [],
                ], 200);
            }

            $careers = Career::all();

            return response()->json([
                'success' => true,
                'data' => $careers,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching careers: ' . $e->getMessage(), [
                'exception' => get_class($e),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch careers',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'data' => [],
            ], 500);
        }
    }
    public function apply(Request $request)
    {
        try {
            $apply_data = $request->validate([
                'name' => 'required',
                'email' => 'required',
                'CV' => 'required|mimes:pdf|max:10000',
                'cover_letter' => 'required|mimes:pdf,doc,docx|max:10000',
                'career_id' => 'required',
            ]);

            // Get user ID if authenticated, otherwise use null
            $user_id = $request->user() ? $request->user()->id : null;

            // Store CV file
            $cv = $apply_data['CV'];
            $cv_name = $cv->getClientOriginalName();
            $cv_path = $request->file('CV')->storeAs('jobs_applied', $cv_name, 'public');

            // Store cover letter file
            $cover_letter = $apply_data['cover_letter'];
            $cover_letter_name = $cover_letter->getClientOriginalName();
            $cover_letter_path = $request->file('cover_letter')->storeAs('jobs_applied', $cover_letter_name, 'public');

            if ($cv_path && $cover_letter_path) {
                Career_Apply::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'career_id' => $request->career_id,
                    'user_id' => $user_id,
                    'CV' => $cv_path,
                    'cover_text' => $cover_letter_path,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Thank you for applying to us, we will get back to you as soon as possible',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload files. Please try again.',
            ], 500);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error submitting job application: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit application. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
