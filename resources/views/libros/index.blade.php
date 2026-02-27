<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros</title>
</head>
<body>
    
    <h1>Lista de libros</h1>

    <a href="{{ route('libros.create') }}">Agregar Libro</a>

    @if(session('success'))
        <p style= "color:green">{{ session ('success') }}</p>
    @endif

    <table border= "1">
        <tr>
            <th>ID</th>
            <th>Titulo</th>
            <th>Autor</th>
            <th>Editorial</th>
            <th>Año</th>
            <th>Acciones</th>
        </tr>

        @foreach($libros as $libro)
        <tr>
            <td>{{ $libro-> id }}</td>
            <td>{{ $libro-> titulo }}</td>
            <td>{{ $libro-> autor }}</td>
            <td>{{ $libro-> editorial }}</td>
            <td>{{ $libro-> año }}</td>
            <td>
                <a href="{{ route('libros.edit', $libro->id) }}">Editar</a>

                <form action="{{ route('libros.destroy', $libro->id) }}" method= "POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>