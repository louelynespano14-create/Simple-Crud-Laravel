<h1>Edit Book</h1>
<form action="{{ route('books.update', $book->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ $book->title }}" required><br><br>
    <input type="text" name="author" value="{{ $book->author }}" required><br><br>
    <textarea name="description">{{ $book->description }}</textarea><br><br>
    <button type="submit">Update</button>
</form>
<br>
<a href="{{ route('books.index') }}">Back to List</a>
 
