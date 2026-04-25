<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class GenreController extends Controller
{
    public function index(){
        $genres = Genre::all();  

        if ($genres->isEmpty()) {
            return response()->json([
                "success" => true,
                "message"=> "Resource data not found!"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message"=> "Get All Resources",
            "data" => $genres
        ], 200);
    }

    public function store(Request $request){
        // 1. validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
        ]);
        
        // 2. cek validator eror
        if ( $validator->fails() ) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 4. insert data
        $genre = Genre::create([
            'name' => $request->name,
            'description'=> $request->description,
        ]);

        // 5. response
        return response()->json([
            'success' => true,
            'message'=> 'Resource added successfully!',
            'data'=> $genre
        ], 201);
    }

    public function show(string $id) {
        $genre = Genre::find($id);

        if(! $genre) {
            return response()->json([
                'success'=> false,
                'message'=> 'Resource not Found'
            ], 404);
        }

        return response()->json([
            'success'=> true,
            'message'=> 'Get Detail Resource',
            'data'=> $genre
        ], 200);
    }

    public function update(Request $request, string $id) {
        // 1. mencari data
        $genre = Genre::find($id);

        if(! $genre) {
            return response()->json([
                'success' => false,
                'message'=> 'Resource Not Found'
            ], 400);
        }
        // 2. validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
        ]);

        if ( $validator->fails() ) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }
        // 3. siapkan data update
        $data = [
            'name' => $request->name,
            'description'=> $request->description,
        ];
       
        // 6. update data baru ke database
        $genre->update($data);

        return response()->json([
            'success' => true,
            'message'=> 'Resource Updated successfully!',
            'data'=> $genre
        ], 200);
    }

    public function destroy(string $id) {
        $genre = Genre::find($id);

         if(! $genre) {
            return response()->json([
                'success'=> false,
                'message'=> 'Resource not Found'
            ], 404);
        }

        $genre->delete();

        return response()->json([
            'success'=> true,
            'message'=> 'Delete Resource Successfully!'
        ]);

    }
}
