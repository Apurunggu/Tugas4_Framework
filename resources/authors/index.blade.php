<!DOCTYPE html>
<html>
<head>
    <title>Data Authors</title>
</head>
<body>
    <h1>Daftar Penulis</h1>
    <ul>
        @foreach ($authors as $author)
            <li>{{ $author->name }} - {{ $author->nationality }}</li>
        @endforeach
    </ul>
</body>
</html>
