<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReplyToJobApplication;
use App\Models\Career_Apply;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Request;

class CareerApplyController extends Controller
{
    public function applied()
    {
        $applied_peoples = Career_Apply::latest()->paginate(20);
        // return $applied_peoples;

        return view('admin/careers/application', compact('applied_peoples'));
    }

    public function delete(Career_Apply $applied_people)
    {
        $applied_people->delete();

        return redirect()
            ->route('admin.careers.applied')
            ->with('success', 'Application deleted successfully');
    }

    public function read(Career_Apply $applied_people)
    {
        $applied_people->update(['is_read' => true]);
        return back()->with('success', '✅ application Marked as read successfully');
    }
    public function reply(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'reply' => ['required', 'string'],
        ]);

        Mail::to($validated['email'])->send(new ReplyToJobApplication($validated['reply']));

        return back()->with('success', 'Reply sent successfully');
    }
}
