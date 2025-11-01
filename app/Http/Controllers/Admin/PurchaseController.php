<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\User;

class PurchaseController extends Controller
{
    /**
     * List all purchases with optional search / filters.
     */
    public function index(Request $request)
    {
        $q = $request->query('q');
        $status = $request->query('status');

        $query = Purchase::with('user','course')->latest();

        if ($q) {
            $query->where(function($qB) use ($q) {
                $qB->where('order_no', 'like', "%{$q}%")
                   ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $purchases = $query->paginate(20)->withQueryString();

        return view('admin.purchases.index', compact('purchases', 'q', 'status'));
    }

    /**
     * Show purchase details.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load('user', 'course.category');
        return view('admin.purchases.show', compact('purchase'));
    }

    /**
     * Purchases for a specific student.
     */
    public function studentPurchases(User $student)
    {
        $purchases = $student->purchases()->with('course.category')->latest()->paginate(20);
        return view('admin.students.purchases', compact('student','purchases'));
    }
}