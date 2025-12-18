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

        // return $request->user();
        $apply_data = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'CV' => 'required|mimes:pdf|max:10000',
            'cover_letter' => 'required',
            'career_id' => 'required',
        ]);
        $cv = $apply_data['CV'];
        $cv_name = $cv->getClientOriginalname();
        $path = $request->file('CV')->storeAs('jobs_applied', $cv_name, 'public');
        if ($path) {
            Career_Apply::create(
                [
                    'name' => $request->name,
                    'email' => $request->email,
                    "career_id" => $request->career_id,
                    // "career_id" => $request->user()->id,
                    'user_id' => $request->user()->id,
                    // 'user_id' => $request->user()->id,
                    "CV" => $path,
                    'cover_text' => $request->cover_letter,
                ]
            );
            return response()->json([
                'success' => true,
                'message' => 'Thank you for applying to use, we will get back to you as soon as possible',
            ]);
        }
    }
}
