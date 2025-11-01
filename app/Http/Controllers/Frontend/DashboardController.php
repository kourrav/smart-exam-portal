<?php
// app/Http/Controllers/Frontend/DashboardController.php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'purchased_courses' => $user->purchases()->count(),
            'upcoming_exams'    => $user->examRegistrations()
                                        ->whereHas('examDate', fn($q) => $q->where('date', '>', now()))
                                        ->count(),
            'completed_exams'   => $user->examRegistrations()
                                        ->whereHas('examDate', fn($q) => $q->where('date', '<=', now()))
                                        ->count(),
            'total_spent'       => $user->purchases()->sum('amount'),
        ];

        $recentPurchases = $user->purchases()->with('course')->latest()->take(5)->get();
        $recentExams = $user->examRegistrations()->with('examDate.course')->latest()->take(5)->get();

        return view('frontend.dashboard', compact('user', 'stats', 'recentPurchases', 'recentExams'));
    }

}