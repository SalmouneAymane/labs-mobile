# Teaching Guide: Laravel Basics in the Music Genres App

Use this guide to introduce students to the Laravel features used in this project. Students should have basic PHP, HTML, and database knowledge. No prior Laravel experience is needed.

The lesson follows one small feature from the browser to the database: viewing and adding a music genre.

## Learning goals

By the end, students should be able to:

- Explain what a Laravel route does.
- Describe how a controller passes data to a Blade view.
- Recognize common Blade syntax and safely display a value.
- Explain what an Eloquent model represents and how it reads or writes a database row.
- Describe how a migration defines a database table.
- Trace a form submission from the browser through Laravel into MySQL.

## Before class

Students need PHP, Composer, and MySQL installed. From the `laravel-app` directory, make sure the `.env` file has working MySQL settings, then run:

```bash
php artisan config:clear
php artisan migrate
php artisan serve
```

Open <http://127.0.0.1:8000/genres>. Keep a terminal open during the lesson to inspect routes and migrations.

## Lesson sequence

### 1. Start with the page and ask where its data comes from

Open the Genres page and ask students to identify the parts that must be dynamic: the genre count, the table rows, and the empty-state message.

Explain that Laravel receives a request, matches a route, runs PHP code, and returns a response. The response may be HTML rendered from a Blade template or JSON from an API route.

### 2. Show the browser route

Open `routes/web.php`:

```php
Route::redirect('/', '/genres');
Route::resource('genres', GenreController::class)
    ->except(['create', 'edit', 'show']);
```

Explain:

- A route connects an HTTP method and URL to an action.
- `Route::resource` creates the standard routes for a resource.
- The app omits separate create/edit/show pages because one Blade page handles listing and the add/edit forms.
- The API routes have their own names beginning with `api.` so they cannot conflict with browser route names.

Ask students to run:

```bash
php artisan route:list --path=genres
```

Have them find the `GET /genres` and `POST /genres` rows. Ask which controller method handles each request.

### 3. Follow the list request into the controller

Open `app/Http/Controllers/GenreController.php` and find `index()`:

```php
return view('genres.index', [
    'genres' => $this->genres->paginate(),
]);
```

Explain that `view()` renders the Blade file at `resources/views/genres/index.blade.php`. The second argument is data passed to that view. The controller receives `GenreService` through its constructor; Laravel's service container creates and supplies the object automatically.

Ask students to trace the `genres` value farther down the page into the DAO and model.

### 4. Read the Blade template

In `resources/views/genres/index.blade.php`, point out:

```blade
@extends('layouts.app')
@section('content')
    {{ $genre->name }}
@endsection
```

Explain:

- Blade files are HTML templates with Laravel directives.
- `@extends` uses a shared layout; `@section` fills a section in that layout.
- `{{ ... }}` prints an escaped value. Escaping helps keep user-entered text from being treated as HTML.
- `@foreach` repeats markup for a collection; `@forelse` also gives an empty-state branch.
- `@if` conditionally displays messages or errors.

Have students find the `@forelse` and `@empty` directives and predict what they see when the table has no genres.

### 5. Explain a safe form submission

Find the add form in the Blade file:

```blade
<form method="POST" action="{{ route('genres.store') }}">
    @csrf
    <input name="name" type="text" required>
</form>
```

Explain that `route('genres.store')` generates the URL from the named browser route. `@csrf` adds a security token Laravel checks on form submissions. The input's `name="name"` becomes the `name` field in the request.

HTML forms do not natively send `PUT` or `DELETE`. Show `@method('PUT')` and `@method('DELETE')` in the edit and delete forms; Laravel reads these hidden method overrides.

### 6. Trace create and validation

In `GenreController::store()`, find:

```php
$data = $request->validate([
    'name' => ['required', 'string', 'max:100', 'unique:genres,name'],
]);

$this->genres->create($data);
```

Explain that validation runs before database code. If it fails, Laravel redirects back to the form and makes the errors available to Blade. If it succeeds, only validated data is passed to the service.

Ask students what should happen if the name is blank, longer than 100 characters, or already in the table. Let them try each case in the browser.

### 7. Introduce Eloquent ORM

Open `app/Models/Genre.php`:

```php
class Genre extends Model
{
    protected $fillable = ['name'];
}
```

Explain:

- An ORM (object-relational mapper) lets PHP work with database rows as objects.
- Eloquent is Laravel's ORM.
- By convention, the `Genre` model uses the `genres` table and the `id` primary key.
- `$fillable` says which fields may be assigned through `create()` or `update()`. This protects against unexpected fields being mass-assigned.

Then show the Eloquent calls in `app/DAO/GenreDAO.php`:

```php
Genre::query()->orderBy('name')->paginate(10);
Genre::query()->create($data);
$genre->update($data);
$genre->delete();
```

Explain that Eloquent builds and runs the SQL for these operations. Students can use the page and MySQL Workbench together to see the records change.

### 8. Show the migration

Open `database/migrations/*create_genres_table.php`:

```php
Schema::create('genres', function (Blueprint $table) {
    $table->id();
    $table->string('name', 100)->unique();
    $table->timestamps();
});
```

Explain that a migration is a version-controlled description of a database change. `php artisan migrate` applies migrations. `timestamps()` adds `created_at` and `updated_at`, which Eloquent maintains automatically.

Ask students to identify which database rule ensures genre names are unique. Compare the database unique index with the controller's validation rule: validation gives a helpful message; the index also protects the database itself.

### 9. Compare the JSON API

Open `routes/api.php` and `app/Http/Controllers/Api/GenreController.php`. The API uses the same service and database model as the Blade page, but returns JSON instead of a Blade view.

Example request:

```http
GET /api/genres
Accept: application/json
```

Example create body:

```json
{
  "name": "Jazz"
}
```

Discuss why two different interfaces can share the same data and business flow.

## Student exercises

Start with these small changes and ask students to predict the result before editing:

1. Change the page heading in `genres/index.blade.php` and refresh the browser.
2. Change the page size passed to `GenreDAO::paginate()` and observe the list.
3. Add a validation rule such as `min:2`; try a one-character name.
4. Add a new nullable `description` column using a new migration, then display it in Blade.
5. Add a search box that filters genres by name. Follow the request from route/controller to service and DAO.
6. Submit an invalid API request and compare its JSON validation response with the browser form's error display.

## Wrap-up questions

- Which file decides what happens for `GET /genres`?
- Where does the Blade view get its `genres` variable?
- What does the Eloquent model represent?
- What is the difference between a migration and a model?
- Why does the controller validate before asking the service to create a genre?
- What changes between the browser controller and API controller, and what stays shared?

## Main idea to remember

Laravel provides conventions and tools for common web tasks. In this app, routes select the action, controllers handle HTTP input and output, Blade renders HTML, Eloquent maps models to MySQL rows, and migrations describe the database structure. The service and DAO are extra layers retained from the original project to make the data flow visible and teachable.
