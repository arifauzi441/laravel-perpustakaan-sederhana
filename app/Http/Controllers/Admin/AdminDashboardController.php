<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;

class AdminDashboardController extends Controller
{
    
    public function index()
    {
        return view('admin.dashboard', [
            'totalBooks' => Book::count(),
            'totalMembers' => User::where('role', 'member')->count(),
            'activeMembers' => User::where('role', 'member')->where('status', 'active')->count(),
            'suspendedMembers' => User::where('status', 'suspended')->count(),
            'totalBorrowings' => Borrowing::count(),
            'borrowedBooks' => Borrowing::where('status', 'borrowed')->count(),
        ]);
    }
}
