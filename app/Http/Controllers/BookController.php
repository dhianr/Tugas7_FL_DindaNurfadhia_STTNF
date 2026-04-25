<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator as FacadesValidator;

class BookController extends Controller
{
    public function index() {
        $books = Book::all();
    
        if ($books->isEmpty()) {
            return response()->json([
                "success" => true,
                "message"=> "Resource data not found!"
            ], 200);
        }
        return response()->json([
            "success" => true,
            "message"=> "Get All Resources",
            "data" => $books
        ]);
    }

    public function store(Request $request) {
        // 1. validator
        $validator = FacadesValidator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock'=> 'required|integer',
            'cover_photo'=> 'required|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id'=> 'required|exists:genres,id',
            'author_id'=> 'required|exists:authors,id',
        ]);

        // 2. cek validator eror
        if ( $validator->fails() ) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. upload image
        $image = $request->file('cover_photo');
        $image->store('books', 'public');

        // 4. insert data
        $book = Book::create([
            'title' => $request->title,
            'description'=> $request->description,
            'price'=> $request->price,
            'stock' => $request->stock,
            'cover_photo'=> $image->hashName(),
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
        ]);

        // 5. response
        return response()->json([
            'success' => true,
            'message'=> 'Resource added successfully!',
            'data'=> $book
        ], 201);
    }

    public function show(string $id) {
        $book = Book::find($id);

        if(! $book) {
            return response()->json([
                'success'=> false,
                'message'=> 'Resource not Found'
            ], 404);
        }

        return response()->json([
            'success'=> true,
            'message'=> 'Get Detail Resource',
            'data'=> $book
        ], 200);
    }

    public function update(Request $request, string $id) {
        // 1. mencari data
        $book = Book::find($id);

        if(! $book) {
            return response()->json([
                'success' => false,
                'message'=> 'Resource Not Found'
            ], 400);
        }
        // 2. validator
        $validator = FacadesValidator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock'=> 'required|integer',
            'cover_photo'=> 'required|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id'=> 'required|exists:genres,id',
            'author_id'=> 'required|exists:authors,id',
        ]);

        if ( $validator->fails() ) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }
        // 3. siapkan data update
        $data = [
            'title' => $request->title,
            'description'=> $request->description,
            'price'=> $request->price,
            'stock' => $request->stock,
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
        ];
        // 4. handle image
        if ( $request->hasFile('cover_photo') ) {
            $image = $request->file('cover_photo');
            $image->store('books', 'public');

            if($book->cover_photo){
                Storage::disk('public')->delete('books' . $book->cover_photo);
            }

            $data['cover_photo'] = $image->hashName();
        }
        // 5. update data baru ke database
        $book->update($data);

        return response()->json([
            'success' => true,
            'message'=> 'Resource Updated successfully!',
            'data'=> $book
        ], 200);
    }
    

    public function destroy(string $id) {
        $book = Book::find($id);

         if(! $book) {
            return response()->json([
                'success'=> false,
                'message'=> 'Resource not Found'
            ], 404);
        }

        if($book->cover_photo) {
            Storage::disk('public')->delete('books/' . $book->cover_photo);
        }

        $book->delete();

        return response()->json([
            'success'=> true,
            'message'=> 'Delete Resource Successfully!'
        ]);

    }

}
