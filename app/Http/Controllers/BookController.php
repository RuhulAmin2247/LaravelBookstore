<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {

        $books = Book::paginate(25);
        return view('books.index')
        ->with('books',$books);
    }
    public function show($id)
    {
        $book = Book::find($id);
        return view('books.show')->with('book', $book);
    }

    

    public function store(Request $request)
    {

    $rules = [
        'title' => 'required|max:255',
        'author' => 'required|max:255',
        'isbn' => 'required|size:13|unique:books,isbn',
        'stock' => 'required|numeric|integer|min:0',
        'price' => 'required|numeric|min:0',
    ];

    $messages = [
        'Stock.gte' => 'The stock must be greater then or equal 0.',
    
    ];

    
     $request->validate($rules, $messages);

      $book = Book::create($request ->all());
       return redirect()->route('books.show',$book->id);
    }

    public function create(){
        return view('books.create');
    }

    public function destroy(Request $request, $id)
    {
        $book = Book::find($id);
        

        $book->delete();
        return redirect()->route('books.index');
    }
}
