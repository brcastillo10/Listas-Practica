<!DOCTYPE html>
<html>
<head>
    <title>Lista de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="container mt-5">

    <h1 class="mb-4">Editar tarea</h1>

    <!-- Formulario nueva tarea -->
    <form action="{{ route('tareas.update', $tarea) }}" method="POST" class="mb-4">
        @csrf
        @method('PUt')
        <div class="mb-2">
            <input type="text" name="titulo" class="form-control" placeholder="Título" value="{{ $tarea->titulo }}" required>
        </div>
        <div class="mb-2">
            <textarea name="descripcion" class="form-control" placeholder="Descripción">{{ $tarea->descripcion }}</textarea>
        </div>
        <button class="btn btn-primary">Modificar Tarea</button>
        <a href="{{ route('tareas.index') }}" class="btn btn-secondary">Volver</a>
    </form>

</body>
@if(session('swal'))
    <script>
        Swal.fire(@json(session('swal')));
    </script>
@endif
</html>
