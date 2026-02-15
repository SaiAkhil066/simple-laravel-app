<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Task App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 50px;
            max-width: 600px;
            text-align: center;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .info {
            background: #f0f4ff;
            padding: 20px;
            border-radius: 5px;
            margin-top: 30px;
            text-align: left;
        }
        .info h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .info ul {
            list-style: none;
            color: #555;
        }
        .info li {
            padding: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Welcome to Laravel!</h1>
        <p>This is a simple task management application built with Laravel to help you learn the basics.</p>

        <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-primary">View All Tasks</a>
        <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary">Create New Task</a>

        <div class="info">
            <h3>📚 What You'll Learn:</h3>
            <ul>
                <li>✅ <strong>Routing:</strong> How URLs map to controllers</li>
                <li>✅ <strong>Controllers:</strong> Business logic of your app</li>
                <li>✅ <strong>Views:</strong> Display data to users (Blade templates)</li>
                <li>✅ <strong>CRUD:</strong> Create, Read, Update, Delete operations</li>
                <li>✅ <strong>Forms:</strong> Handling user input</li>
            </ul>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\AI Projects\simple-laravel-app\resources\views/welcome.blade.php ENDPATH**/ ?>