# Blade pages and how to change them

Blade is Laravel's HTML templating system. A Blade file contains normal HTML plus directives such as `@if` and expressions such as `{{ $genre->name }}`. Blade files are stored in `laravel-app/resources/views/` and usually end in `.blade.php`.

## The two page files

- `genres/index.blade.php` contains the content for the Genres page: its heading, forms, messages, and table.
- `layouts/app.blade.php` contains the shared HTML shell, navigation, header, and CSS styles.

The page starts with `@extends('layouts.app')` to use the layout. It sets a page title with `@section('title', 'Manage genres')` and puts its main content inside `@section('content') ... @endsection`. The layout provides matching `@yield('title')` and `@yield('content')` locations.

## Display data and repeat markup

The controller passes a paginated collection as `$genres`. Blade can print information from it:

```blade
{{ $genre->name }}
```

Double braces escape the value before displaying it. Keep using them for user-entered content; avoid `{!! ... !!}` unless the content is trusted and has been safely handled.

The list uses `@forelse` to repeat a row for each genre and show an empty message if there are no rows:

```blade
@forelse ($genres as $genre)
    <tr><td>{{ $genre->name }}</td></tr>
@empty
    <tr><td>No genres yet.</td></tr>
@endforelse
```

Other common syntax already in the page:

- `@if (...) ... @endif` shows something conditionally, such as success or validation messages.
- `{{ route('genres.store') }}` asks Laravel to generate a URL for a named route.
- `{{ old('name') }}` restores a submitted value after validation fails.
- `{{ $genres->links() }}` renders pagination links.
- `@csrf` adds a token to a form so Laravel can reject forged requests.
- `@method('PUT')` and `@method('DELETE')` let an HTML form represent those HTTP methods.

## Make common page changes

### Change a heading or help text

Edit the relevant text in `genres/index.blade.php`, save, and refresh `/genres`. For example, changing `<h1>Genres</h1>` changes the page heading.

### Change the visual style

The current CSS is inside the `<style>` element in `layouts/app.blade.php`. Find the class used by the element, such as `.panel` or `.button`, and edit its CSS rule. The page uses these classes in its markup.

### Add a link or button

Put the HTML in `genres/index.blade.php` and point it at a named Laravel route with `route('route.name')`. A button that changes data should submit a form with the correct method and CSRF token, and its route/controller action must exist. A visual button alone does not implement the server-side feature.

### Add a displayed field

The controller must provide the data, and the database/model/validation may need changes first. Once the value is available, print it with escaped Blade braces, for example `{{ $genre->description }}`. See [the Eloquent guide](eloquent.md) for the complete steps to add a database field.

## Forms and errors

The Add form submits to `genres.store`; each row's edit form submits to `genres.update`; and its delete form submits to `genres.destroy`. The `name` attribute on an input is the key Laravel receives in the request. The controller validates that input, and Laravel makes validation errors available to the page when it redirects back.

When adding or changing a form, keep its label connected to the input using matching `for` and `id` values, preserve `@csrf`, and use the route and HTTP method that match the action. The page already includes an errors block and displays the old value for the Add form.
