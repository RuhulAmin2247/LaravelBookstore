@extends('layout')
@section('page-content')

<h1>Hello Laravel</h1>

<a class="btn btn-secondary" href="{{ route('books.index') }}">Back to Books</a>
<p>Showing book with id {{$book->id}}</p>
<!-- {{$book}} -->

<table class="table table-striped table-bordered">
    <tr>
      <th>ID</th>
      <th>{{ $book->id }}</th>
    </tr>
    <tr>
      <th>Title</th>
      <th>{{ $book->title }}</th>
    </tr>
    <tr>
      <th>Author</th>
      <th>{{ $book->author }}</th>
    </tr>
    <tr>
      <th>Price</th>
      <th>{{ $book->price }}</th>
    </tr>
    <tr>
      <th>Stock</th>
      <th>{{ $book->stock }}</th>
    </tr>
</table>


@endsection