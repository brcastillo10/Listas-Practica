<!DOCTYPE html>
<html>
<head>
    <title>Lista de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="container mt-5">

    <h1 class="mb-4">Lista de Tareas</h1>

    <!-- Formulario nueva tarea -->
    <form action="{{ route('tareas.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-2">
            <input type="text" name="titulo" class="form-control" placeholder="Título" required>
        </div>
        <div class="mb-2">
            <textarea name="descripcion" class="form-control" placeholder="Descripción"></textarea>
        </div>
        <button class="btn btn-primary">Agregar Tarea</button>
    </form>

    <!-- Listado de tareas -->
<ul class="list-group">
    @foreach($tareas as $tarea)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $tarea->titulo }}</strong>
                <p class="mb-0">{{ $tarea->descripcion }}</p>
            </div>

            <div class="d-flex gap-2">
                <!-- Botón completar -->
                <form action="{{ route('tareas.completar', $tarea) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class=" btn btn-sm {{ $tarea->completada ? 'btn-warning' : 'btn-success' }}">
                        {{ $tarea->completada ? 'Marcar Incompleta' : 'Marcar Completa' }}
                    </button>
                </form>

                <!-- Botón editar -->
                <a href="{{ route('tareas.edit', $tarea) }}" class="btn btn-sm btn-primary">Editar</a>

                <!-- Botón eliminar -->
                <form action="{{ route('tareas.destroy', $tarea) }}" method="POST" class="delete-tarea">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </div>
        </li>
    @endforeach
</ul>

@if(session('swal'))
    <script>
        Swal.fire(@json(session('swal')));
    </script>
@endif

</body>
</html>
    <script>
        forms = document.querySelectorAll('.delete-tarea');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                title: "¿Estas seguro?",
                text: "No podras revertir la acción!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si eliminar!",
                cancelButtonText: "Cancelar"
                }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
                });
            });
        });

    </script> 
