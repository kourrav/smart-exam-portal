<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::role(['super-admin', 'manager'])->count(),
            'active_users' => User::role(['super-admin', 'manager'])->where('is_active', true)->count(),
            'inactive_users' => User::role(['super-admin', 'manager'])->where('is_active', false)->count(),
    
            'total_students' => User::role('student')->count(),
            'active_students' => User::role('student')->where('is_active', true)->count(),
            'inactive_students' => User::role('student')->where('is_active', false)->count(),
        ];
    
        // Recent users with roles super-admin or manager
        $recent_users = User::role(['super-admin', 'manager'])->latest()->take(5)->get();
    
        // Recent students with role student
        $recent_students = User::role('student')->latest()->take(5)->get();
    
        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_students'));
    }
    
}