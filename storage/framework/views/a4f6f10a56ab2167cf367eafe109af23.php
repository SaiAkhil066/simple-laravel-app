<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks - Laravel App</title>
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
            max-width: 900px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        h1 {
            color: #333;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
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
        .tasks-grid {
            display: grid;
            gap: 20px;
        }
        .task-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .task-card:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }
        .task-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .task-description {
            color: #666;
            margin-bottom: 15px;
        }
        .task-actions {
            display: flex;
            gap: 10px;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Your Tasks</h1>
            <div>
                <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary">+ Create Task</a>
                <a href="/" class="btn btn-secondary">Home</a>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(count($tasks) > 0): ?>
            <div class="tasks-grid">
                <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="task-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <div class="task-title"><?php echo e($task->title); ?></div>
                            <span style="padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; <?php if($task->completed): ?> background: #d4edda; color: #155724; <?php else: ?> background: #fff3cd; color: #856404; <?php endif; ?>">
                                <?php echo e($task->completed ? '✓ Completed' : '⏱ Pending'); ?>

                            </span>
                        </div>
                        <div class="task-description"><?php echo e($task->description); ?></div>
                        <div class="task-actions">
                            <a href="<?php echo e(route('tasks.show', $task->id)); ?>" class="btn btn-primary">View</a>
                            <a href="<?php echo e(route('tasks.edit', $task->id)); ?>" class="btn btn-secondary">Edit</a>
                            <form method="POST" action="<?php echo e(route('tasks.destroy', $task->id)); ?>" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No tasks yet. <a href="<?php echo e(route('tasks.create')); ?>" style="color: #667eea; text-decoration: none;">Create one now!</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php /**PATH D:\AI Projects\simple-laravel-app\resources\views/tasks/index.blade.php ENDPATH**/ ?>