<!DOCTYPE html>
<html>
<head>
    <title>Editar Libro</title>
</head>
<body>

<h1>Editar Libro</h1>

<a href="{{ route('libros.index') }}">Volver</a>

<form action="{{ route('libros.update', $libro->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Titulo:</label><br>
    <input type="text" name="titulo" value="{{ $libro->titulo }}"><br>

    <label>Autor:</label><br>
    <input type="text" name="autor" value="{{ $libro->autor }}"><br>

    <label>Editorial:</label><br>
    <input type="text" name="editorial" value="{{ $libro->editorial }}"><br>

    <label>Año:</label><br>
    <input type="text" name="año" value="{{ $libro->anio }}"><br><br>

    <button type="submit">Actualizar</button>
</form>

</body>
</html>