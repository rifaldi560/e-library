<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        /** @var \App\Models\User $user */

        if ($user->isAdmin()) {
            // Admin Dashboard - Sistem Overview
            $totalBooks = \App\Models\Book::count();
            $totalUsers = \App\Models\User::where('is_admin', false)->count();
            $activeLoans = \App\Models\Loan::active()->count();
            $overdueLoans = \App\Models\Loan::overdue()->count();
            $totalLoans = \App\Models\Loan::count();
            $recentLoans = \App\Models\Loan::with('user', 'book')->latest()->limit(5)->get();
            $lowStockBooks = \App\Models\Book::where('available_copies', '<=', 2)->get();

            return view('admin.dashboard', compact(
                'totalBooks', 'totalUsers', 'activeLoans', 'overdueLoans',
                'totalLoans', 'recentLoans', 'lowStockBooks'
            ));
        }

        // User Dashboard - Personal Library Activity
        $currentLoans = $user->loans()->active()->with('book')->get();
        $loanHistory = $user->loans()->whereNotNull('return_date')->with('book')->latest()->limit(10)->get();
        $overdueLoans = $user->loans()->overdue()->with('book')->get();
        $totalBorrowedBooks = $user->loans()->count();
        $favoriteCategory = $user->loans()->with('book.category')->get()
            ->pluck('book.category.name')
            ->countBy()
            ->sortDesc()
            ->keys()
            ->first();

        return view('dashboard', compact(
            'currentLoans', 'loanHistory', 'overdueLoans',
            'totalBorrowedBooks', 'favoriteCategory'
        ));
    }
}
