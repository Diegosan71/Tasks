<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">

                <h2 class="mb-4">Edit Task</h2>

                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Task title</label>
                        <input type="text" name="title" class="form-control" value="{{ $task->title }}">
                    </div>

                    <div class="form-check mb-3">

    <!-- Necesario para que envíe "0" cuando no está marcado -->
    <input type="hidden" name="completed" value="0">

    <input type="checkbox" name="completed" value="1"
           class="form-check-input" id="completed"
           {{ $task->completed ? 'checked' : '' }}>
    <label for="completed" class="form-check-label">Completed</label>
</div>

                    <button type="submit" class="btn btn-success">Save</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
                </form>

            </div>
        </div>
    </div>

</body>
</html>
