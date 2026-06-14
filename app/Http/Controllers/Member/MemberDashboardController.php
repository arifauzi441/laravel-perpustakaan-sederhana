<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        return view('member.dashboard', [
            'totalBooks' => Book::count(), // ✔ TAMBAHAN INI
            'totalBorrowed' => Borrowing::where('user_id', $userId)->count(),
            'currentlyBorrowed' => Borrowing::where('user_id', $userId)
                ->where('status', 'borrowed')
                ->count(),
            'returnedBooks' => Borrowing::where('user_id', $userId)
                ->where('status', 'returned')
                ->count(),
        ]);
    }
}