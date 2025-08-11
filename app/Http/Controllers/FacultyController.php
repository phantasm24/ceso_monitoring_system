<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\FacultyUser;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class FacultyController extends Controller
{
    public function faculty()
    {
        $faculties = Faculty::with('user')
            ->orderBy('college')
            ->orderBy('department')
            ->orderBy('last_name')
            ->get();

        return view('admin_faculty', compact('faculties'));
    }

    public function fetchFaculty($id)
    {
        $faculty = Faculty::with('user')->findOrFail($id);
        return response()->json($faculty);
    }

    public function updateFaculty(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:faculties,id',
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'faculty_id' => 'required|string',
            'phone_number' => 'required|string',
            'department' => 'required|string',
            'college' => 'required|string',
            'age' => 'required|numeric',
            'sex' => 'required|string|in:Male,Female',
            'service_years' => 'required|numeric',
            'academic_rank' => 'required|string',
            'email' => 'required|email'
        ]);

        $faculty = Faculty::findOrFail($request->id);
        $faculty->update($request->only([
            'first_name',
            'middle_name',
            'last_name',
            'faculty_id',
            'phone_number',
            'department',
            'college',
            'age',
            'sex',
            'service_years',
            'academic_rank'
        ]));

        if ($faculty->user) {
            $faculty->user->update([
                'email' => $request->email
            ]);
        }

        return response()->json([
            'message' => 'Faculty updated successfully',
            'faculty' => [
                'id' => $faculty->id,
                'last_name' => $faculty->last_name,
                'first_name' => $faculty->first_name,
                'middle_name' => $faculty->middle_name ?? 'N/A',
                'faculty_id' => $faculty->faculty_id,
                'phone_number' => $faculty->phone_number,
                'email' => $faculty->user?->email ?? 'No Email',
                'college' => $faculty->college,
                'department' => $faculty->department,
                'age' => $faculty->age,
                'sex' => $faculty->sex,
                'service_years' => $faculty->service_years,
                'academic_rank' => $faculty->academic_rank,
            ]
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'admin_password' => 'required'
        ]);

        if ($request->admin_password !== 'admin123') {
            return response()->json(['success' => false, 'message' => 'Incorrect admin password.']);
        }

        $faculty = Faculty::with('user')->findOrFail($request->faculty_id);

        if (!$faculty->user) {
            return response()->json(['success' => false, 'message' => 'Faculty user account not found.']);
        }

        $newPassword = strtolower($faculty->last_name) . '#123';

        $faculty->user->update([
            'password' => Hash::make($newPassword),
            'first_login' => true
        ]);

        return response()->json(['success' => true, 'message' => 'Password has been reset successfully.']);
    }

    public function deleteFaculty(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'admin_password' => 'required'
        ]);

        if ($request->admin_password !== 'admin123') {
            return response()->json(['success' => false, 'message' => 'Incorrect admin password.']);
        }

        $faculty = Faculty::with(['user', 'documents'])->findOrFail($request->faculty_id);

        foreach ($faculty->documents as $document) {
            if ($document->submission_type === 'individual') {
                $document->delete();
            } elseif ($document->submission_type === 'group') {
                $remainingFaculties = $document->faculties()->where('faculty_id', '!=', $faculty->id)->count();

                if ($remainingFaculties === 0) {
                    $document->delete();
                } else {
                    $document->faculty_id = null;
                    $document->save();
                }
            }
        }

        if ($faculty->user) {
            $faculty->user->delete();
        }

        $faculty->delete();

        return response()->json(['success' => true, 'message' => 'Faculty and related data deleted successfully.']);
    }

    public function facultyDashboard()
    {
        $userId = auth()->id(); 

        $facultyUser = FacultyUser::where('id', $userId)->first();

        if (!$facultyUser) {
            return redirect()->back()->with('error', 'Faculty not found.');
        }

        $faculty = $facultyUser->faculty;

        $activeTab = request()->query('tab', 'individual');

        $individualDocs = Document::where('faculty_id', $faculty->id)
            ->where('submission_type', 'individual')
            ->orderBy('updated_at', 'desc')
            ->orderByRaw("CASE 
                WHEN status = 'resubmitted' THEN 1
                WHEN status = 'pending' THEN 2
                WHEN status = 'rejected' THEN 3
                ELSE 4
            END")
            ->paginate(10, ['*'], 'individual_page')
            ->appends(['tab' => 'individual']);

        $groupDocs = Document::where('submission_type', 'group')
            ->where(function ($query) use ($faculty) {
                $query->where('documents.faculty_id', $faculty->id)
                    ->orWhereHas('faculties', function ($subQuery) use ($faculty) {
                        $subQuery->where('document_faculty.faculty_id', $faculty->id);
                    });
            })
            ->orderBy('updated_at', 'desc')
            ->orderByRaw("CASE 
                WHEN status = 'resubmitted' THEN 1
                WHEN status = 'pending' THEN 2
                WHEN status = 'rejected' THEN 3
                ELSE 4
            END")
            ->paginate(10, ['*'], 'group_page')
            ->appends(['tab' => 'department']);

        return view('faculty_dashboard', [
            'individualDocs' => $individualDocs,
            'groupDocs' => $groupDocs,
            'activeTab' => $activeTab
        ]);
    }

    public function filterFaculty(Request $request)
    {
        $college = $request->input('college');

        $faculties = ($college === "ALL") 
            ? Faculty::with('user')
                ->orderBy('college')
                ->orderBy('department')
                ->orderBy('last_name')
                ->get()
            : Faculty::with('user')
                ->where('college', $college)
                ->orderBy('department')
                ->orderBy('last_name')
                ->get();

        $faculties->transform(function ($faculty) {
            return [
                'id' => $faculty->id,
                'last_name' => $faculty->last_name,
                'first_name' => $faculty->first_name,
                'middle_name' => $faculty->middle_name,
                'faculty_id' => $faculty->faculty_id,
                'phone_number' => $faculty->phone_number,
                'college' => $faculty->college,
                'department' => $faculty->department,
                'age' => $faculty->age,
                'sex' => $faculty->sex,
                'service_years' => $faculty->service_years,
                'academic_rank' => $faculty->academic_rank,
                'user' => ['email' => optional($faculty->user)->email]
            ];
        });

        return response()->json(['faculties' => $faculties]);
    }

    public function createFaculty(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'faculty_id' => 'required|string|unique:faculties,faculty_id',
            'phone_number' => 'required|string',
            'department' => 'required|string',
            'college' => 'required|string',
            'email' => 'required|email|unique:faculty_users,email',
            'age' => 'required|numeric|min:18|max:100',
            'sex' => 'required|string|in:Male,Female',
            'service_years' => 'required|numeric|min:0|max:60',
            'academic_rank' => 'required|string|max:255',
        ]);

        try {
            \DB::beginTransaction();

            $faculty = Faculty::create([
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'faculty_id' => $request->faculty_id,
                'phone_number' => $request->phone_number,
                'department' => $request->department,
                'college' => $request->college,
                'age' => $request->age,
                'sex' => $request->sex,
                'service_years' => $request->service_years,
                'academic_rank' => $request->academic_rank,
            ]);

            FacultyUser::create([
                'faculty_id' => $faculty->id,
                'username' => $request->faculty_id,
                'email' => $request->email,
                'password' => Hash::make(strtolower($request->last_name) . "#123"),
                'first_login' => true,
            ]);

            \DB::commit();

            return response()->json(['message' => 'Faculty account created successfully.', 'faculty' => $faculty]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error("Faculty Registration Error: " . $e->getMessage());
            return response()->json(['message' => 'Error creating faculty user', 'error' => $e->getMessage()], 500);
        }
    }

    public function getProfile()
    {
        $facultyUser = Auth::user();

        if (!$facultyUser) {
            return response()->json(['error' => 'User not found'], 404);
        }

        if (!$facultyUser->faculty) {
            return response()->json(['error' => 'Faculty data not found'], 404);
        }

        \Log::info('Profile Data Retrieved', [
            'user' => $facultyUser,
            'faculty' => $facultyUser->faculty
        ]);

        return response()->json([
            'last_name' => $facultyUser->faculty->last_name ?? 'N/A',
            'first_name' => $facultyUser->faculty->first_name ?? 'N/A',
            'middle_name' => $facultyUser->faculty->middle_name ?? 'N/A',
            'faculty_id' => $facultyUser->faculty->faculty_id ?? 'N/A',
            'phone_number' => $facultyUser->faculty->phone_number ?? 'N/A',
            'college' => $facultyUser->faculty->college ?? 'N/A',
            'department' => $facultyUser->faculty->department ?? 'N/A',
            'age' => $facultyUser->faculty->age ?? 'N/A',
            'sex' => $facultyUser->faculty->sex ?? 'N/A',
            'service_years' => $facultyUser->faculty->service_years ?? 'N/A',
            'academic_rank' => $facultyUser->faculty->academic_rank ?? 'N/A',
            'age' => $facultyUser->faculty->age ?? 'N/A',
            'username' => $facultyUser->username ?? 'N/A'
        ]);
    }

    public function updateProfile(Request $request)
    {
        $facultyUser = Auth::guard('web')->user();

        if (!$facultyUser) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        $faculty = $facultyUser->faculty;

        if (!$faculty) {
            return response()->json(['error' => 'Faculty data not found'], 404);
        }

        $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'phone_number' => 'required|string|max:255',
            'college' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'age' => 'required|string|max:255',
            'sex' => 'required|string|max:255',
            'service_years' => 'required|string|max:255',
            'academic_rank' => 'required|string|max:255',
        ]);

        try {
            $faculty->update([
                'last_name' => $request->last_name,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'college' => $request->college,
                'department' => $request->department,
                'phone_number' => $request->phone_number,
                'age' => $request->age,
                'sex' => $request->sex,
                'service_years' => $request->service_years,
                'academic_rank' => $request->academic_rank,
            ]);

            return response()->json([
                'success' => true,
                'updated' => [
                    'full_name' => trim($faculty->first_name . ' ' . ($faculty->middle_name ?? '') . ' ' . $faculty->last_name),
                    'faculty_id' => $faculty->faculty_id,
                    'phone_number' => $faculty->phone_number,
                    'email' => $facultyUser->email,
                    'college' => $faculty->college,
                    'department' => $faculty->department,
                    'age' => $faculty->age,
                    'sex' => $faculty->sex,
                    'service_years' => $faculty->service_years,
                    'academic_rank' => $faculty->academic_rank,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function search(Request $request)
    {
        $term = $request->get('term');

        $faculties = Faculty::where(function($query) use ($term) {
            $query->where('first_name', 'LIKE', "%{$term}%")
                ->orWhere('last_name', 'LIKE', "%{$term}%");
        })
        ->limit(10)
        ->get()
        ->map(function ($faculty) {
            return [
                'id' => $faculty->faculty_id,
                'name' => $faculty->first_name . ' ' . $faculty->last_name,
            ];
        });

        return response()->json($faculties);
    }

    public function updateAccount(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:faculty_users,email',
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = FacultyUser::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'Old password is incorrect.'], 403);
        }

        $user->password = Hash::make($request->new_password);
        $user->first_login = false;
        $user->save();

        return response()->json(['message' => 'Account password updated successfully.']);
    }

    public function getDepartmentFaculty(Request $request)
    {
        $user = auth()->user();

        $department = $user->faculty->department;

        $faculties = Faculty::where('department', $department)
                            ->where('id', '!=', $user->faculty->id)
                            ->get()
                            ->map(function ($faculty) {
                                return [
                                    'id' => $faculty->faculty_id,
                                    'name' => $faculty->first_name . ' ' . $faculty->last_name,
                                ];
                            });

        return response()->json($faculties);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        $facultyUser = auth()->user();

        $facultyUser->password = Hash::make($request->new_password);
        $facultyUser->first_login = false;
        $facultyUser->save();

        return redirect()->route('faculty.dashboard')->with('success', 'Password changed successfully.');
    }

}
