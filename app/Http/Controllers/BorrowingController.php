<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class BorrowingController extends Controller
{

    public function indexAdmin()
    {
        $borrowings = Borrowing::with(['user', 'book'])->get();
        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function returnBook($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status == 'returned') {
            return back();
        }

        $borrowing->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        // tambah stok lagi
        $borrowing->book->increment('stock');

        return back();
    }

    public function borrow($book_id)
    {
        $book = Book::findOrFail($book_id);

        // cek stok
        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku habis');
        }

        // simpan peminjaman
        Borrowing::create([
            'user_id' => Auth::id(),
            'book_id' => $book_id,
            'borrow_date' => now(),
            'status' => 'pending'
        ]);

        // kurangi stok
        $book->decrement('stock');

        return redirect()->back()->with('success', 'Buku berhasil dipinjam');
    }

    public function myBorrowings()
    {
        $borrowings = Borrowing::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('member.borrowings', compact('borrowings'));
    }
}
