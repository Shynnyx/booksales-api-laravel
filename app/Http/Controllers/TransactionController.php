<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    // Admin: melihat semua transaksi
    public function index()
    {
        $transactions = Transaction::with(['customer', 'book'])->get();

        return response()->json([
            'message' => 'Daftar transaksi berhasil diambil',
            'data' => $transactions
        ], 200);
    }

    // Customer: membuat transaksi
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'total_amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaction = Transaction::create([
            'order_number' => 'TRX-' . strtoupper(Str::random(10)),
            'customer_id' => $request->user()->id,
            'book_id' => $request->book_id,
            'total_amount' => $request->total_amount,
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil dibuat',
            'data' => $transaction
        ], 201);
    }

    // Customer: melihat detail transaksi miliknya
    public function show(string $id)
    {
        $transaction = Transaction::with(['customer', 'book'])
            ->where('customer_id', request()->user()->id)
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail transaksi berhasil diambil',
            'data' => $transaction
        ], 200);
    }

    // Customer: memperbarui transaksi miliknya
    public function update(Request $request, string $id)
    {
        $transaction = Transaction::where('customer_id', $request->user()->id)
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'book_id' => 'sometimes|required|exists:books,id',
            'total_amount' => 'sometimes|required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $transaction->update($validator->validated());

        return response()->json([
            'message' => 'Transaksi berhasil diperbarui',
            'data' => $transaction
        ], 200);
    }

    // Admin: menghapus transaksi
    public function destroy(string $id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return response()->json([
            'message' => 'Transaksi berhasil dihapus'
        ], 200);
    }
}
