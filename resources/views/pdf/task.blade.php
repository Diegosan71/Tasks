<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tarea {{ $task->id }}</title>
</head>
<body>
    <h1>Tarea #{{ $task->id }}</h1>

    <p><strong>Título:</strong> {{ $task->title }}</p>
    <p><strong>Completada:</strong> {{ $task->completed ? 'Sí' : 'No' }}</p>
    <p><strong>Creada:</strong> {{ $task->created_at }}</p>
    <p><strong>Actualizada:</strong> {{ $task->updated_at }}</p>
</body>
</html>
