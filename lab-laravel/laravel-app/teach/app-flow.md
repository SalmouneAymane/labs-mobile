# How the app works

The app is a small Laravel catalog for music genres. Its main page lists genres and lets a user add, rename, or delete one. The browser page is rendered with Blade, and the genre records are stored in MySQL.

## Follow a page request

When a browser opens `/genres`, Laravel follows this path:

1. `routes/web.php` matches `GET /genres` to `GenreController::index()`.
2. `app/Http/Controllers/GenreController.php` asks `GenreService` for a page of genres.
3. `app/Services/GenreService.php` passes the request to `GenreDAO`.
4. `app/DAO/GenreDAO.php` uses the Eloquent `Genre` model to query the database.
5. The controller returns the `genres.index` view and passes it the result as `$genres`.
6. `resources/views/genres/index.blade.php` turns that data into HTML. It uses `layouts.app` for the shared page layout.

Laravel's service container creates the controller's `GenreService` dependency and the service's `GenreDAO` dependency. This is why their constructors can ask for those classes without manually creating them in the route.

## Follow the Add form

When someone adds a genre, the browser sends a `POST` request to the named route `genres.store`:

1. The form in `resources/views/genres/index.blade.php` posts the field named `name`. `@csrf` adds Laravel's form security token.
2. `routes/web.php` maps that request to `GenreController::store()`.
3. The controller validates the input: it must be present, text, no longer than 100 characters, and unique in the `genres` table.
4. The controller passes only validated data to `GenreService`, which passes it to `GenreDAO`.
5. The DAO calls `Genre::query()->create($data)`. Eloquent inserts the row.
6. The controller redirects to the list and sets a success message. Blade displays that message on the next page.

The edit and delete forms follow the same general route-controller-service-DAO-model path. They use `@method('PUT')` and `@method('DELETE')` because regular HTML forms only send GET or POST.

## Where to look

- Browser routes: `laravel-app/routes/web.php`
- Browser controller: `laravel-app/app/Http/Controllers/GenreController.php`
- Service layer: `laravel-app/app/Services/GenreService.php`
- Database access: `laravel-app/app/DAO/GenreDAO.php`
- Eloquent model: `laravel-app/app/Models/Genre.php`
- Table migration: `laravel-app/database/migrations/2026_12_02_000000_create_genres_table.php`
- Page template: `laravel-app/resources/views/genres/index.blade.php`
- Shared layout: `laravel-app/resources/views/layouts/app.blade.php`

The API has its own routes and controller under `routes/api.php` and `app/Http/Controllers/Api/`. It returns JSON but shares the service and database access layers with the browser app.
