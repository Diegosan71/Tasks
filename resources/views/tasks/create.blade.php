<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">

                <h2 class="mb-4">Create Task</h2>

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Task title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter task title">
                    </div>

                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
                </form>

            </div>
        </div>
    </div>

</body>
</html>
