# Laravel MongoDB API Project

This project is a **RESTful API** built with **Laravel** and **MongoDB**, designed for developers who want to manage user authentication and posts via API. Instead of using a traditional MySQL backend for everything, this project uses **MongoDB** for all main data (users, posts), while **Sectume** tokens are also stored in MongoDB. This combination allows us to leverage MongoDB’s flexibility without breaking authentication functionality.

---

## Why This Project Exists

Many Laravel projects rely entirely on MySQL, even when MongoDB would be more suitable for certain data (like posts or user activity). This project demonstrates how you can:

1. Use **MongoDB** as your main database in a Laravel API.
2. Use **Sectume** for authentication while keeping tokens in **MongoDB**.
3. Build a fully API-driven project (no frontend), ready for mobile apps or SPA frontends.
4. Maintain familiar Laravel conventions for relationships, mass assignment, and model structure, even with MongoDB.

---

## Key Features

- **User Authentication**
  - Register and login users via API
  - Token-based authentication using Sectume
- **Post Management**
  - Create, edit, list, and delete posts
  - All posts are stored in MongoDB
- **Storage**
  - Main data in MongoDB
  - Sectume personal access tokens also in MongoDB
- **Clean Eloquent Relationships**
  - Relationships like `user->posts` work seamlessly, despite MongoDB’s structure

---

## How It Works

### 1. MongoDB Integration

Using the [`mongodb/laravel-mongodb`](https://github.com/mongodb/laravel-mongodb) package, all main models (`User`, `Post`) extend `MongoDB\Laravel\Eloquent\Model`. This allows:

- Flexible schemas
- Native MongoDB queries using Eloquent syntax
- Seamless relationships (e.g., a user can have many posts)

Example relationships:

**User.php**
```php
public function posts()
{
    return $this->hasMany(Post::class);
}
```

**Post.php`**
```php
public function User()
{
    return $this->belongsTo(User::class);
}
```

### 2 Sectume Integration

Sectume is used for authentication. Tokens are also stored in MongoDB via a custom model.

Create a model called **PersonalAccessToken** to override Sectume's default token model:

```php
use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class PersonalAccessToken extends SanctumPersonalAccessToken
{
    protected $connection = 'mongodb'; // optional
}
```
<h6> This ensures token storage works properly with MongoDB while keeping Sectume authentication fully functional.
</h6>

### 3. Project Structure Notes
- All MongoDB models extend MongoDB\Laravel\Eloquent\Model.
- All API responses are in JSON format.
- Relationships are fully compatible with MongoDB.
- No migrations are required for MongoDB documents; fields are created dynamically.

# Installation and Configuration

### 1. Clone the project and install dependencies:
```
git clone https://github.com/MrNamra/laravel-with-mongodb.git
cd laravel-with-mongodb
composer install
cp .env.example .env
```

### 2. Configure databases:

- MongoDB connection in config/database.php
```php
'mongodb' => [
    'driver' => 'mongodb',
    'dsn' => env('MONGODB_URI', 'mongodb://localhost:27017'),
    'database' => env('MONGODB_DATABASE', 'laravel_app'),
],
```
### 3. Generate app key:
```bash
php artisan key:generate
```

### 4. Run migrations(Optional)
```bash
php artisan migrate
```
> MongoDB does not require to run migrations. Collections and fields are created dynamically. In this project, everything works fine without migrations.

### 5. Serve the application:
```bash
php artisan serve
```

# Conclusion

This project demonstrates a MongoDB-first approach in Laravel:
- MongoDB for flexible main data with API support
- Fully API-driven architecture
- Ideal for developers building mobile apps, SPAs, or API-first applications
- Teaches how to combine MongoDB and Laravel Sanctum/Sectume in a clean and maintainable architecture
