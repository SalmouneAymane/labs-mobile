# Eloquent and changing database-backed features

Eloquent is Laravel's object-relational mapper (ORM). It lets PHP work with database rows through model objects instead of writing SQL for every operation.

## The `Genre` model

Open `laravel-app/app/Models/Genre.php`:

```php
class Genre extends Model
{
    protected $fillable = ['name'];
}
```

By convention, the `Genre` model reads from the `genres` table and uses `id` as its primary key. `$fillable` lists fields that can be set in bulk by calls such as `create($data)` and `update($data)`. Keep this list limited to fields users are allowed to change.

## Eloquent calls in this app

The database queries live in `laravel-app/app/DAO/GenreDAO.php`:

```php
Genre::query()->orderBy('name')->paginate(10); // list, ordered and paginated
Genre::query()->orderBy('name')->get();        // get all matching rows
Genre::query()->findOrFail($id);               // find one row or return 404
Genre::query()->create($data);                  // insert a row
$genre->update($data);                          // update a row
$genre->delete();                               // delete a row
```

The DAO keeps database queries in one place. `GenreService` delegates to it, and the controller calls the service. When changing how this feature reads or writes genres, follow that path instead of putting a database query in the Blade template.

## Change an existing field

For example, to change the maximum length of `name`, update all the relevant rules together:

1. Change the `name` column definition in a **new migration** (or create a migration that safely modifies the existing column).
2. Change the validation limit in both `store()` and `update()` in `GenreController`.
3. Change the HTML `maxlength` attributes in `resources/views/genres/index.blade.php`.
4. Update any displayed help text and documentation.

Changing only the model or Blade input does not alter the database column. Migrations are Laravel's versioned instructions for changing database structure. The current table is created by `laravel-app/database/migrations/2026_12_02_000000_create_genres_table.php`.

## Add a field

Suppose each genre should have a short description. A complete change usually needs all these parts:

1. Create a migration that adds a `description` column. Make it nullable or give it a default if existing rows need to remain valid.
2. Add `description` to `$fillable` in `Genre.php`.
3. Validate `description` in the controller's create and update actions.
4. Add an input with `name="description"` to the Blade forms.
5. Update the DAO only if the query behavior needs to change; ordinary `create` and `update` calls already accept validated fields.
6. Display the field in Blade using escaped output such as `{{ $genre->description }}`.
7. Apply the migration from the `laravel-app` directory with `php artisan migrate` after confirming the app's `.env` points to the intended database.

Do not edit an already-applied migration to change a shared database. Add a new migration so Laravel can record and apply the next change consistently.

## Useful distinctions

- **Model:** represents one kind of record and its Eloquent behavior.
- **Migration:** describes database structure changes, such as creating a table or adding a column.
- **DAO:** groups this app's Eloquent queries.
- **Service:** coordinates the feature's data operations for the controllers.
- **Validation:** checks incoming values before the app tries to save them.
