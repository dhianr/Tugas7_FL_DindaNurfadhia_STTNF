<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user', 'book')->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                "success" => true,
                "message"=> "Resource data not found!"
            ], 200);
        }
        return response()->json([
            "success" => true,
            "message"=> "Get All Resources",
            "data" => $transactions
        ]);
    }

    public function store(Request $request) {
        // 1.validator
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "success" => false,
                "message"=> "Validation Error",
                "data" => $validator->errors()
            ], 422);
        }

        // 2. generate order number > unique | ORD-0003
        $uniqueCode = "ORD-" . strtoupper(uniqid());

        // 3. User yang sedang login > pakai Auth, cek login
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                "success" => false,
                "message"=> "Unauthorized"
            ], 401);
        }

        // 4. mencari data buku berdasarkan request
        $book = Book::find($request->book_id);
        
        // 5. cek stok buku
        if ($book->stock < $request->quantity) {
            return response()->json([
                "success" => false,
                "message"=> "Insufficient stock"
            ], 400);
        }

        // 6. hitung total harga > price *qty
        $totalAmount = $book->price * $request->quantity;

        // 7. kurangi stok buku
        $book->stock -= $request->quantity;
        $book->save();

        // 8. simpan transaksi
        $transactions = Transaction::create([
            'order_number' => $uniqueCode,
            'customer_id' => $user->id,
            'book_id' => $request->book_id,
            'total_amount' => $totalAmount
        ]);

        return response()->json([
            "success" => true,
            "message"=> "Transaction created successfully",
            "data" => $transactions
        ], 201);
    }


    // show data
    public function show(string $id) {
        $transaction = Transaction::with('user', 'book')->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Resource Not Found'
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Get Detail Resource",
            "data" => $transaction
        ], 200);
    }

    // update data
    public function update(Request $request, string $id) {
    // 1. cari transaksi
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Resource Not Found'
            ], 404);
        }

        // 2. validator
        $validator = Validator::make($request->all(), [
            'book_id' => 'sometimes|required|exists:books,id',
            'quantity' => 'sometimes|required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "success" => false,
                "message" => "Validation Error",
                "data" => $validator->errors()
            ], 422);
        }

        // 3. cek user login
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "Unauthorized"
            ], 401);
        }

        DB::beginTransaction();

        try {
            // 4. jika update quantity
            if ($request->has('quantity')) {
                $oldQuantity = $transaction->quantity;
                $newQuantity = $request->quantity;
                $difference = $newQuantity - $oldQuantity;

                $book = Book::find($transaction->book_id);

                if ($difference > 0) {
                    // nambah quantity
                    if ($book->stock < $difference) {
                        DB::rollBack();
                        return response()->json([
                            "success" => false,
                            "message" => "Insufficient stock"
                        ], 400);
                    }
                    $book->stock -= $difference;
                } else {
                    // ngurangin quantity
                    $book->stock += abs($difference);
                }

                $book->save();

                $totalAmount = $book->price * $newQuantity;
                $transaction->update([
                    'quantity' => $newQuantity,
                    'total_amount' => $totalAmount
                ]);
            }

            // 5. jika ganti buku
            if ($request->has('book_id') && $request->book_id != $transaction->book_id) {
                // kembalikan stok buku lama
                $oldBook = Book::find($transaction->book_id);
                $oldBook->stock += $transaction->quantity;
                $oldBook->save();

                // cek stok buku baru
                $newBook = Book::find($request->book_id);
                $newQuantity = $request->has('quantity') ? $request->quantity : $transaction->quantity;

                if ($newBook->stock < $newQuantity) {
                    DB::rollBack();
                    return response()->json([
                        "success" => false,
                        "message" => "Insufficient stock for new book"
                    ], 400);
                }

                $newBook->stock -= $newQuantity;
                $newBook->save();

                $totalAmount = $newBook->price * $newQuantity;
                $transaction->update([
                    'book_id' => $request->book_id,
                    'quantity' => $newQuantity,
                    'total_amount' => $totalAmount
                ]);
            }

            DB::commit();
            $transaction->load('user', 'book');

            return response()->json([
                "success" => true,
                "message" => "Resource updated successfully",
                "data" => $transaction
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                "success" => false,
                "message" => "Failed to update transaction: " . $e->getMessage()
            ], 500);
        }
    }

    // delete data
    public function destroy(string $id) {
    // 1. cari transaksi
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Resource Not Found'
            ], 404);
        }

        // 2. cek user login
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "Unauthorized"
            ], 401);
        }

        DB::beginTransaction();

        try {
            // 3. kembalikan stok buku
            $book = Book::find($transaction->book_id);
            $book->stock += $transaction->quantity;
            $book->save();

            // 4. hapus transaksi
            $transaction->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Resource deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                "success" => false,
                "message" => "Failed to delete transaction: " . $e->getMessage()
            ], 500);
        }
    }
}