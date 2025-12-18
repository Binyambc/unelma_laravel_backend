<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Career_Apply;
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
}
