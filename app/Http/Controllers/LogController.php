<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\FacultyUser;

class LogController extends Controller
{
    public function landing()
    {
        return response()
            ->view('landing')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        $users = [
            'ceso_admin' => [
                'password' => 'admin123',
                'dashboard' => 'admin.dashboard',
                'role' => 'admin'
            ],
            'ceso_cascoords' => [
                'password' => 'cas123',
                'dashboard' => 'coords.dashboard',
                'role' => 'CAS'
            ],
            'ceso_cmecoords' => [
                'password' => 'cme123',
                'dashboard' => 'coords.dashboard',
                'role' => 'CME'
            ],
            'ceso_coecoords' => [
                'password' => 'coe123',
                'dashboard' => 'coords.dashboard',
                'role' => 'COE'
            ],
            'ceso_gradcoords' => [
                'password' => 'grad123',
                'dashboard' => 'coords.dashboard',
                'role' => 'Graduate School'
            ],
        ];

        if (isset($users[$credentials['username']]) && $credentials['password'] === $users[$credentials['username']]['password']) {
            Session::put('user', $credentials['username']);
            Session::put('role', $users[$credentials['username']]['role']);
            Session::save();

            return redirect()->route($users[$credentials['username']]['dashboard'])->with('success', 'Login successful!');
        }

        $facultyUser = FacultyUser::where('username', $credentials['username'])->with('faculty')->first();

        if ($facultyUser && Hash::check($credentials['password'], $facultyUser->password)) {
            Auth::guard('web')->login($facultyUser);

            if ($facultyUser->faculty) {
                $faculty = $facultyUser->faculty;

                Session::put('user', trim($faculty->first_name . ' ' . ($faculty->middle_name ?? '') . ' ' . $faculty->last_name));
                Session::put('faculty_id', $faculty->faculty_id);
                Session::put('phone_number', $faculty->phone_number);
                Session::put('email', $facultyUser->email);
                Session::put('college', $faculty->college);
                Session::put('department', $faculty->department);
                Session::put('age', $faculty->age);
                Session::put('sex', $faculty->sex);
                Session::put('service_years', $faculty->service_years);
                Session::put('academic_rank', $faculty->academic_rank);
            }

            Session::save();

            return redirect()->route('faculty.dashboard')->with('success', 'Login successful!');
        }

        return back()->with('error', 'Incorrect username or password. Please try again.');
    }

    public function dashboard()
    {
        if (!Session::has('user')) {
            return redirect('/')->with('error', 'You must log in first.');
        }
        return view('admin_dashboard');
    }

    public function forms()
    {
        if (!Session::has('user')) {
            return redirect('/')->with('error', 'You must log in first.');
        }
        return view('faculty_forms');
    }

    public function reports()
    {
        if (!Session::has('user')) {
            return redirect('/')->with('error', 'You must log in first.');
        }
        return view('admin_reports');
    }

    public function coordsReports()
    {
        if (!Session::has('user')) {
            return redirect('/')->with('error', 'You must log in first.');
        }

        $role = Session::get('role');

        return view('coords_reports', compact('role'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully.');
    }
}
