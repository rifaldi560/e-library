<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanController extends Controller
{
    /**
     * Borrow a book - Proses Peminjaman dengan Custom Return Date
     *
     * Workflow: Validasi Input → Validasi Sistem → Insert Loan → Update Stock → Response
     */
    public function borrow(Request $request, Book $book)
    {
        // 1. VALIDASI INPUT FORM
        $request->validate([
            'return_date' => 'required|date|after:today|before_or_equal:' . now()->addDays(30)->format('Y-m-d'),
        ]);

        $returnDate = Carbon::parse($request->return_date);

        // 2. VALIDASI SISTEM (Logika Bisnis)
        // Kondisi Kritis: Buku harus tersedia
        if ($book->available_copies <= 0) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        // Validasi batas pinjaman (opsional - maksimal 3 buku per user)
        $user = Auth::user();
        /** @var \App\Models\User $user */
        $activeLoansCount = $user->loans()->active()->count();
        if ($activeLoansCount >= 3) {
            return back()->with('error', 'Anda telah mencapai batas maksimal peminjaman (3 buku).');
        }

        // 3. KONFORMASI DAN PENCATATAN PEMINJAMAN
        // Menggunakan Database Transaction untuk atomicity
        DB::transaction(function () use ($book, $returnDate) {
            // A. PENYISIPAN CATATAN PEMINJAMAN (INSERT)
            // Operasi Eloquent: Loan::create([...])
            Loan::create([
                'user_id' => Auth::id(),           // ID pengguna yang meminjam
                'book_id' => $book->id,              // ID buku yang dipinjam
                'borrow_date' => now(),              // Tanggal peminjaman (hari ini)
                'due_date' => $returnDate,           // Tanggal jatuh tempo (dipilih user)
            ]);

            // B. PEMBARUAN KETERSEDIAAN BUKU (UPDATE)
            // Operasi Eloquent: Book::find()->decrement()
            $book->decrement('available_copies');   // Kurangi stok tersedia
        });

        // 4. RESPONSE SUKSES
        $daysUntilDue = now()->diffInDays($returnDate, false); // false = tidak absolute
        return back()->with('success', 'Buku berhasil dipinjam! Harus dikembalikan pada: ' . $returnDate->format('d M Y') . ' (' . $daysUntilDue . ' hari lagi)');
    }

    /**
     * Return a book.
     */
    public function return(Loan $loan)
    {
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($loan->return_date) {
            return back()->with('error', 'Book already returned.');
        }

        DB::transaction(function () use ($loan) {
            $loan->update(['return_date' => now()]);
            $loan->book->increment('available_copies');
        });

        return back()->with('success', 'Book returned successfully!');
    }

    /**
     * Admin index for loans.
     */
    public function adminIndex(Request $request)
    {
        $loans = Loan::with('user', 'book')
            ->when($request->status === 'active', fn($q) => $q->active())
            ->when($request->status === 'returned', fn($q) => $q->whereNotNull('return_date'))
            ->when($request->user, fn($q) => $q->where('user_id', $request->user))
            ->when($request->book, fn($q) => $q->where('book_id', $request->book))
            ->paginate(20);

        return view('admin.loans.index', compact('loans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
