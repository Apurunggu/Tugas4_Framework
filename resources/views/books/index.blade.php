<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <ul>
        @foreach ($books as $book)
            <li>{{ $book->title }} ({{ $book->year }}) - Penulis: {{ $book->author->name }}</li>
        @endforeach
    </ul>
</body>
</html>
