<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($task['title']); ?> - Laravel App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        .task-card {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .task-title {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
        }
        .task-section {
            margin-bottom: 20px;
        }
        .section-label {
            color: #999;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .section-content {
            color: #555;
            font-size: 16px;
            line-height: 1.6;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            margin-right: 10px;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="task-card">
            <h1 class="task-title"><?php echo e($task->title); ?></h1>

            <div class="task-section">
                <div class="section-label">Description</div>
                <div class="section-content"><?php echo e($task->description); ?></div>
            </div>

            <div class="task-section">
                <div class="section-label">Status</div>
                <div class="section-content">
                    <?php echo e($task->completed ? '✅ Completed' : '⏳ Pending'); ?>

                </div>
            </div>

            <div style="margin-top: 30px;">
                <a href="<?php echo e(route('tasks.edit', $task->id)); ?>" class="btn btn-primary">Edit</a>
                <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-secondary">Back to Tasks</a>
                <form method="POST" action="<?php echo e(route('tasks.destroy', $task->id)); ?>" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\AI Projects\simple-laravel-app\resources\views/tasks/show.blade.php ENDPATH**/ ?>