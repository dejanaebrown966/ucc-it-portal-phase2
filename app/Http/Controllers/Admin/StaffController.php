<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StaffRequest;
use App\Models\Staff;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    // Show all staff members
    public function index()
    {
        $staff = Staff::orderBy('name')->get();

        return view('admin.staff', compact('staff'));
    }

    // Add a new staff member
    public function store(StaffRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('staff', 'public');
        }

        Staff::create($data);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member added successfully.');
    }

    // Show the edit form
    public function edit(Staff $staff)
    {
        return view('admin.edit-staff', compact('staff'));
    }

    // Update a staff member
    public function update(StaffRequest $request, Staff $staff)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $oldPhoto = $staff->photo;

            $data['photo'] = $request->file('photo')->store('staff', 'public');

            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $staff->update($data);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    // Delete a staff member
    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}
