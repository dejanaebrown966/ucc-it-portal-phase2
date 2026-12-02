<?php

namespace App\Http\Controllers;

use App\Models\Staff;

class StaffDirectoryController extends Controller
{
    public function index()
    {
        $staff = Staff::orderBy('id')->get();

        return view('staff.index', compact('staff'));
    }
}
