# Laravel Interview Preparation Guide

## 🎯 Common Interview Questions & Answers

### 1. What is Laravel? Explain its architecture.

**Answer:**
Laravel is a PHP web application framework built on the MVC (Model-View-Controller) architecture. It provides:
- **Model**: Database layer (Eloquent ORM)
- **View**: Presentation layer (Blade templates)
- **Controller**: Business logic layer

Key features:
- Elegant syntax and developer-friendly
- Built-in security features (CSRF, SQL injection prevention)
- Powerful routing system
- Eloquent ORM for database
- Artisan CLI for commands

---

### 2. What is Routing? Explain different route types.

**Answer:**
Routing determines which controller method handles a specific URL.

```php
Route::get('/path', function() {});        // GET request
Route::post('/path', function() {});       // POST request
Route::put('/path', function() {});        // UPDATE request
Route::delete('/path', function() {});     // DELETE request
Route::patch('/path', function() {});      // PATCH request
Route::resource('tasks', TaskController);  // RESTful routing
```

---

### 3. What are Controllers? Explain their role.

**Answer:**
Controllers contain business logic and handle requests from routes.

```php
class TaskController extends Controller {
    public function index() {              // Get all tasks
        return view('tasks', ['tasks' => Task::all()]);
    }
    
    public function store(Request $request) {  // Create task
        Task::create($request->validated());
        return redirect()->route('tasks.index');
    }
}
```

---

### 4. What is Blade? Mention key Blade directives.

**Answer:**
Blade is Laravel's templating engine for rendering views.

Key directives:
```blade
{{ $variable }}                     {{-- Echo variable --}}
{!! $html !!}                       {{-- Echo without escaping --}}
{{ $var ?? 'default' }}             {{-- Null coalescing --}}

@if (condition)  @else  @endif      {{-- Conditionals --}}
@unless (condition)  @endunless     {{-- Negative condition --}}

@foreach ($items as $item)          {{-- Loops --}}
@forelse ($items as $item)
@endforeach

@csrf                               {{-- CSRF token --}}
@method('PUT')                      {{-- Spoof HTTP method --}}

@include('partial')                 {{-- Include file --}}
@component('card')  @endcomponent   {{-- Component --}}
```

---

### 5. Explain RESTful Routing with example.

**Answer:**
RESTful routing follows HTTP conventions for CRUD operations:

| HTTP Method | Route | Controller Method | Action |
|-------------|-------|-------------------|--------|
| GET | /tasks | index() | Show all |
| GET | /tasks/create | create() | Show form |
| POST | /tasks | store() | Create |
| GET | /tasks/{id} | show() | View single |
| GET | /tasks/{id}/edit | edit() | Show edit form |
| PUT/PATCH | /tasks/{id} | update() | Update |
| DELETE | /tasks/{id} | destroy() | Delete |

```php
Route::resource('tasks', TaskController);  // Generates all 7 routes
```

---

### 6. What is Middleware? Provide examples.

**Answer:**
Middleware acts as a filter/layer between request and response.

```php
// Built-in middleware
- auth          // Check if user is authenticated
- guest         // Check if user is NOT authenticated
- throttle      // Rate limiting
- CORS          // Cross-origin requests
- csrf          // CSRF protection

// Apply middleware to routes
Route::get('/dashboard', function() {})->middleware('auth');
Route::middleware('auth')->group(function() {
    Route::get('/tasks', 'TaskController@index');
});
```

---

### 7. What is Eloquent ORM?

**Answer:**
Eloquent is Laravel's ORM that provides elegant database interaction.

```php
// Model definition
class Task extends Model {
    protected $fillable = ['title', 'description'];
}

// Query examples
Task::all();                        // Get all tasks
Task::find(1);                      // Get task by ID
Task::where('status', 'active')->get();  // With where clause
Task::create(['title' => 'Task 1']);     // Create new
$task->update(['title' => 'Updated']);   // Update
$task->delete();                    // Delete
```

---

### 8. Explain Request Validation.

**Answer:**
Validation ensures user input meets requirements.

```php
public function store(Request $request) {
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'email'       => 'required|email|unique:users',
        'age'         => 'required|integer|min:18|max:100',
        'password'    => 'required|confirmed|min:8',
    ]);
    
    // If validation fails, automatically redirects back with errors
    User::create($validated);
}
```

Common validation rules:
```
required, nullable, string, email, unique, min, max, 
confirmed, date, regex, in, exists, file, image
```

---

### 9. What are Service Containers & Dependency Injection?

**Answer:**
Service Container manages object creation and dependency injection.

```php
// Register service
app()->bind('mail', function() {
    return new MailService();
});

// Resolve service
$mail = app('mail');

// Automatic injection
public function __construct(MailService $mail) {
    $this->mail = $mail;  // Automatically injected
}
```

---

### 10. Explain Authentication in Laravel.

**Answer:**
Laravel provides built-in authentication.

```php
// Check if user is authenticated
if (Auth::check()) {
    $user = Auth::user();  // Get current user
}

// Authenticate user
Auth::attempt(['email' => $email, 'password' => $password]);

// Logout
Auth::logout();

// Middleware protection
Route::middleware('auth')->group(function() {
    // Only authenticated users
});
```

---

### 11. What are Events & Listeners?

**Answer:**
Events allow decoupled communication between components.

```php
// Dispatch event
event(new UserRegistered($user));

// Listen to event
class UserRegistered {
    public function __construct(public User $user) {}
}

// Listener
class SendWelcomeEmail implements ShouldQueue {
    public function handle(UserRegistered $event) {
        Mail::to($event->user->email)->send(new WelcomeMail());
    }
}
```

---

### 12. What is Artisan?

**Answer:**
Artisan is Laravel's CLI for common tasks.

```bash
php artisan serve                  # Start development server
php artisan make:controller TaskController   # Create controller
php artisan make:model Task                  # Create model
php artisan make:migration create_tasks      # Create migration
php artisan migrate               # Run migrations
php artisan tinker                # Interactive shell
php artisan route:list            # View all routes
php artisan cache:clear           # Clear cache
```

---

## 🔍 Quick Comparison Questions

### Laravel vs Other Frameworks

| Feature | Laravel | Symfony | CodeIgniter |
|---------|---------|---------|-------------|
| Learning Curve | Easy | Moderate | Easy |
| Performance | Good | Very Good | Excellent |
| Community | Largest | Large | Small |
| Package Ecosystem | Largest (Composer) | Large | Small |
| Built-in Features | Many | Minimal | Minimal |

---

## 💼 Practical Coding Questions

### Q: Create a simple Controller with CRUD

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show all products
    public function index() {
        return view('products.index', [
            'products' => Product::all()
        ]);
    }
    
    // Create form
    public function create() {
        return view('products.create');
    }
    
    // Store in database
    public function store(Request $request) {
        $validated = $request->validate([
            'name'  => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);
        
        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Product created!');
    }
    
    // Show single product
    public function show(Product $product) {
        return view('products.show', compact('product'));
    }
    
    // Edit form
    public function edit(Product $product) {
        return view('products.edit', compact('product'));
    }
    
    // Update
    public function update(Request $request, Product $product) {
        $validated = $request->validate([
            'name'  => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);
        
        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Product updated!');
    }
    
    // Delete
    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }
}
```

---

## 📊 Project File Structure Explanation

```
laravel-app/
│
├── app/                          # Application code
│   ├── Http/
│   │   ├── Controllers/          # Controllers (business logic)
│   │   ├── Middleware/           # Middleware (filters)
│   │   └── Requests/             # Form request validation
│   ├── Models/                   # Eloquent models (database)
│   └── Services/                 # Service classes
│
├── routes/
│   ├── web.php                   # Web routes
│   └── api.php                   # API routes
│
├── resources/
│   ├── views/                    # Blade templates (HTML)
│   └── css/                      # Stylesheets
│
├── database/
│   ├── migrations/               # Database structure
│   └── seeders/                  # Sample data
│
├── storage/                      # Logs, uploads
├── tests/                        # Test files
└── config/                       # Configuration files
```

---

## 🎓 Key Takeaways for Interview

1. **Know MVC Pattern** - Model, View, Controller separation
2. **Routing** - How URLs map to controllers
3. **Blade Templates** - Key directives and syntax
4. **Eloquent** - Database interaction
5. **Middleware** - Request/Response filtering
6. **Validation** - Input validation rules
7. **Authentication** - User login/logout
8. **Artisan** - CLI commands
9. **Service Container** - Dependency injection
10. **Best Practices** - Use resource routing, migrations, etc.

---

## 🔗 Resources

- [Official Laravel Docs](https://laravel.com/docs)
- [Laracasts Video Tutorials](https://laracasts.com)
- [Laravel Best Practices](https://github.com/alexeymezenin/laravel-best-practices)
- [Laravel Design Patterns](https://laravel-design-patterns.com)

---

**Good luck! Remember to practice building projects to reinforce these concepts.** 🚀
