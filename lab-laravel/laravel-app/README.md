# First Laravel project: Music Genres

This small app helps you learn how a Laravel application is put together. It manages one kind of data: music genres. You can list, add, rename, and delete genres in a browser. The same data is also available as JSON through an API.

The browser page uses Blade templates. The database is MySQL, and Laravel's Eloquent ORM reads and writes the rows.

## 1. What happens when you use the app?

For example, when you add the genre `Jazz` in the browser:

1. The browser sends the form to the `POST /genres` route.
2. The route calls a method on `GenreController`.
3. The controller validates the submitted name.
4. `GenreService` passes the requested operation to `GenreDAO`.
5. `GenreDAO` uses the Eloquent `Genre` model to insert a row into MySQL.
6. Laravel redirects back to the genre list and displays a success message.

The flow through the app is:

```text
Browser form or API request
          |
       Route
          |
     Controller  -- validates input and chooses the response
          |
      Service    -- coordinates the genre operation
          |
        DAO      -- contains the data access queries
          |
 Eloquent model  -- maps PHP objects to database rows
          |
        MySQL
```

The DAO and service layers continue the structure of the original prototype. Laravel does not require those two layers for a small CRUD app; they are included here so students can see how the pieces pass work between layers.

## 2. Find the important files

| File | What it does |
| --- | --- |
| `routes/web.php` | Maps browser URLs to the browser controller. |
| `routes/api.php` | Maps `/api/genres` URLs to the JSON controller. |
| `app/Http/Controllers/GenreController.php` | Handles browser requests, validates forms, and returns redirects or Blade pages. |
| `app/Http/Controllers/Api/GenreController.php` | Handles API requests and returns JSON. |
| `app/Services/GenreService.php` | Coordinates operations between controllers and the DAO. |
| `app/DAO/GenreDAO.php` | Reads and changes genre records using Eloquent. |
| `app/Models/Genre.php` | The Eloquent model for a genre row. |
| `resources/views/genres/index.blade.php` | The genre management page. |
| `resources/views/layouts/app.blade.php` | Shared page layout and styling. |
| `database/migrations/*create_genres_table.php` | Describes the `genres` table in PHP. |
| `../database/schema.sql` | A standalone MySQL version of the genres schema. |

## 3. Set up the app

You need PHP, Composer, and a running MySQL server. Run the following commands from this `laravel-app` directory.

### Install PHP packages

For a fresh checkout, install the packages listed in `composer.lock`:

```bash
composer install
```

Create your local environment file if it does not exist:

```bash
cp .env.example .env
```

On Windows PowerShell, use:

```powershell
Copy-Item .env.example .env
```

Generate the app's local encryption key:

```bash
php artisan key:generate
```

### Create and connect the MySQL database

Create a database named `music_management_laravel` in MySQL Workbench, or run this in the MySQL command line:

```sql
CREATE DATABASE music_management_laravel
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Open `.env` and set the credentials for your own MySQL installation:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=music_management_laravel
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

Laravel reads `.env` to learn where the database is and which credentials to use. Keep your real password in `.env`; do not put it in source code.

After changing `.env`, clear cached settings and check Laravel can log in:

```bash
php artisan config:clear
php artisan migrate:status
```

If Laravel reports `Access denied`, the MySQL username or password in `.env` does not match a MySQL account. Update those values and run `php artisan config:clear` again. If it reports `Unknown database`, create `music_management_laravel` in MySQL first. `php artisan migrate:status` should list the migrations when the connection works.

### Create the tables and run the app

Laravel migrations turn the schema described in PHP into database tables. Run:

```bash
php artisan config:clear
php artisan migrate
php artisan serve
```

Open <http://127.0.0.1:8000/genres> in your browser.

The migration creates `genres` with an auto-incrementing `id`, a unique `name`, and `created_at` / `updated_at` timestamps. Laravel also runs its starter migrations for sessions and other framework data.

`../database/schema.sql` can create the database and `genres` table without migrations. The included migration checks whether `genres` already exists, so you can import that script first and then run `php artisan migrate`. For a first Laravel lesson, creating the database and letting `php artisan migrate` create the tables is the recommended path.

## 4. How Laravel connects routes to code

In `routes/web.php`, this line registers the browser CRUD routes:

```php
Route::resource('genres', GenreController::class)
    ->except(['create', 'edit', 'show']);
```

Laravel's resource route helper creates common routes for listing, creating, updating, and deleting a resource. The app uses one page for both adding and editing, so it does not need separate create, edit, or show pages.

The `Route::apiResource` line in `routes/api.php` creates the JSON CRUD routes. Laravel adds the `/api` prefix automatically.

You can see the routes Laravel registered with:

```bash
php artisan route:list --path=genres
```

## 5. How the model and ORM work

`app/Models/Genre.php` extends Laravel's `Model` class. Eloquent infers that `Genre` uses the `genres` table and that `id` is its primary key. This convention means the model does not need to write SQL for everyday operations.

For example, the DAO calls:

```php
Genre::query()->orderBy('name')->get();
Genre::query()->create(['name' => 'Jazz']);
```

Eloquent converts these calls to database queries and turns returned rows into `Genre` objects. In the model, `$fillable = ['name']` allows `name` to be set safely through `create()` and `update()`.

## 6. How the Blade page works

`resources/views/genres/index.blade.php` receives a paginated list from the browser controller. Blade uses `{{ ... }}` to display escaped values, which helps prevent submitted text from being interpreted as HTML.

The add form sends a `POST` request. Each row has an edit form and a delete form. HTML forms only support `GET` and `POST`, so Laravel's `@method('PUT')` and `@method('DELETE')` directives tell Laravel which operation the form represents. `@csrf` adds a token that Laravel checks before accepting a form submission.

The controller uses `$request->validate(...)` to require a name, limit it to 100 characters, and prevent duplicate genre names. If validation fails, Laravel redirects back and Blade displays the errors. If it succeeds, the controller redirects to the list with a flash message.

## 7. Try the JSON API

The API shares the same service, DAO, model, and MySQL table as the browser page. It sends JSON responses instead of rendering Blade.

| Method | URL | Purpose |
| --- | --- | --- |
| `GET` | `/api/genres` | List all genres. |
| `POST` | `/api/genres` | Create a genre. |
| `GET` | `/api/genres/1` | Read genre 1. |
| `PUT` or `PATCH` | `/api/genres/1` | Rename genre 1. |
| `DELETE` | `/api/genres/1` | Delete genre 1. |

Send JSON with a `name`, for example:

```json
{
  "name": "Jazz"
}
```

Laravel validates API input too. Invalid API data receives a JSON validation response; a missing genre returns a not-found response.

## 8. Useful commands while learning

```bash
php artisan route:list                 # Show registered routes
php artisan make:model Example         # Generate an Eloquent model
php artisan make:migration create_examples_table
php artisan migrate                    # Apply new migrations
php artisan migrate:rollback           # Undo the most recent migration batch
php artisan config:clear               # Reload configuration from .env
```

When changing the table structure, update the migration and run `php artisan migrate`. When changing how data is fetched or saved, follow the request flow from the controller to the service, DAO, and model.
