<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
   protected $table = 'books';

   protected $fillable = [
      'title', 'description', 'price', 'stock', 'cover_photo', 'genre_id', 'author_id'
      ] ;

   public function genres()
   {
      return $this->belongsTo(Genre::class, 'genre_id');
   }

   public function authors()
   {
      return $this->belongsTo(Author::class, 'author_id');
   }

}
