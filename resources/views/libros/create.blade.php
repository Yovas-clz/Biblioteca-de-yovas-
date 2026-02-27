<!DOCTYPE html>
<html>
<head>
    <title>Agregar Libro</title>
</head>
<body>

<h1>Agregar Libro</h1>

<a href="{{ route('libros.index') }}">Volver</a>

@if ($errors->any())
    <div style="color:red">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('libros.store') }}" method="POST">
    @csrf

    <label>Titulo:</label><br>
    <input type="text" name="titulo"><br>

    <label>Autor:</label><br>
    <input type="text" name="autor"><br>

    <label>Editorial:</label><br>
    <input type="text" name="editorial"><br>

    <label>Año:</label><br>
    <input type="text" name="año"><br><br>

    <button type="submit">Guardar</button>
</form>

</body>
</html>