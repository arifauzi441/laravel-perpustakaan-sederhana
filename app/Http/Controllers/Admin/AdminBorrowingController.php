<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing;

class AdminBorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'book'])->get();

        return view('admin.borrowing', compact('borrowings'));
    }

    public function approve($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        $borrowing->update([
            'status' => 'borrowed'
        ]);

        $borrowing->book->decrement('stock');

        return back();
    }

    public function reject($id)
    {
        Borrowing::findOrFail($id)->update([
            'status' => 'rejected'
        ]);

        return back();
    }

    public function returnBook($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        $borrowing->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        $borrowing->book->increment('stock');

        return back();
    }
}