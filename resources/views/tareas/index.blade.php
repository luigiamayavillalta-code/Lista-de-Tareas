<!DOCTYPE html>
<html>
<head>
    <title>Lista de Tareas</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .completada { text-decoration: line-through; color: #888; }
        .form-group { margin: 10px 0; }
        input[type="text"] { padding: 8px; width: 300px; }
        button { padding: 8px 15px; background: #007bff; color: white; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f8f9fa; }
        .success { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>📝 Mi Lista de Tareas</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('tareas.store') }}">
        @csrf
        <div class="form-group">
            <input type="text" name="descripcion" placeholder="Ej: Estudiar Laravel" required>
            <button type="submit">Agregar Tarea</button>
        </div>
    </form>

    <h2>Tareas registradas ({{ $tareas->count() }})</h2>

    @if($tareas->isEmpty())
        <p>No tienes tareas aún. ¡Agrega una!</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Tarea</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tareas as $tarea)
                    <tr>
                        <td class="{{ $tarea->completada ? 'completada' : '' }}">
                            {{ $tarea->descripcion }}
                        </td>
                        <td>
                            @if($tarea->completada)
                                ✅ Completada
                            @else
                                ⏳ Pendiente
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>