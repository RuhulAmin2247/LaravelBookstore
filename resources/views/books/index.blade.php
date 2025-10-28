
@extends('layout')
@section('page-content')

<p class="text-end"> 
  <a class="btn btn-primary" href="{{ route('books.create') }}"> Add Book</a>

</p>

    
  <table class="table table striped table-bordered">
      
   
<tr>
      <th>ID</th>
      <th>Title</th>
      <th>Author</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Action</th>
</tr>

    @foreach($books as $book)
    <tr>
      <td>{{ $book->id }} </td>
      <td>{{ $book->title }} </td>
      <td>{{ $book->author }} </td>
      <td>{{ $book->price }}</td>
      <td>{{ $book->stock }}</td>
     <td>
        <a class="btn btn-info" href="{{ route('books.show', $book->id) }}">Details</a>
        <form method="post" action="{{ route('books.destroy', $book->id) }}" style="display: inline;">
          @csrf
          @method('DELETE')
          <input type="submit" class="btn btn-danger" value="Delete" onclick="return confirm('Are you sure?')">
          <a class="btn btn-secondary" href="#">Edit</a>  
        </form>
      </td>
    </tr>
    @endforeach
  </table>

 
{{$books->links()}}

 @endsection

 
      



