---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  section {
    background: #10131f;
    color: #f4f4f8;
    font-family: "Aptos", "Segoe UI", sans-serif;
    padding: 64px 76px;
  }
  h1 {
    color: #f4f4f8;
    font-size: 2.2em;
    letter-spacing: -0.04em;
  }
  strong { color: #ff6b8a; }
  code {
    color: #a7f3d0;
    background: #202638;
  }
  pre {
    background: #202638;
    border: 1px solid #343d54;
    border-radius: 16px;
    padding: 22px 26px;
  }
  pre code { background: transparent; }
  .eyebrow {
    color: #a7f3d0;
    font-size: 0.75em;
    letter-spacing: 0.18em;
    text-transform: uppercase;
  }
  .flow {
    align-items: center;
    display: flex;
    flex-wrap: wrap;
    font-size: 1.15em;
    gap: 12px;
    justify-content: center;
    margin: 48px 0;
  }
  .node {
    background: #202638;
    border: 1px solid #343d54;
    border-radius: 12px;
    padding: 14px 18px;
  }
  .arrow { color: #ff6b8a; font-size: 1.4em; }
  .subtle { color: #aeb6c8; font-size: 0.8em; }
---

<!-- _class: lead -->

<p class="eyebrow">Laravel · Music genres</p>

# One request.<br>One response.

<div class="flow">
  <span class="node">Browser</span><span class="arrow">→</span>
  <span class="node">Laravel</span><span class="arrow">→</span>
  <span class="node">HTML</span>
</div>

<p class="subtle">Routes · Eloquent · Blade</p>

---

<p class="eyebrow">01 · Request flow</p>

# Laravel connects the pieces

<div class="flow">
  <span class="node">Request</span><span class="arrow">→</span>
  <span class="node">Route</span><span class="arrow">→</span>
  <span class="node">Controller</span><span class="arrow">→</span>
  <span class="node">Service</span><span class="arrow">→</span>
  <span class="node">DAO</span><span class="arrow">→</span>
  <span class="node">Database</span>
</div>

<div class="flow">
  <span class="node">Controller</span><span class="arrow">→</span>
  <span class="node">Blade</span><span class="arrow">→</span>
  <span class="node">HTML response</span>
</div>

---

<p class="eyebrow">02 · Routing</p>

# URL → action

```php
Route::resource('genres', GenreController::class)
    ->except(['create', 'edit', 'show']);
```

<div class="flow">
  <span class="node">GET /genres</span><span class="arrow">→</span>
  <span class="node">index()</span>
</div>

<div class="flow">
  <span class="node">POST /genres</span><span class="arrow">→</span>
  <span class="node">store()</span>
</div>

---

<p class="eyebrow">03 · ORM · Eloquent</p>

# PHP objects ↔ database rows

<div class="flow">
  <span class="node">Genre model</span><span class="arrow">↔</span>
  <span class="node">genres table</span>
</div>

```php
Genre::query()->orderBy('name')->paginate(10);
Genre::query()->create($data);
```

<p class="subtle">This app: Controller → Service → DAO → Eloquent</p>

---

<p class="eyebrow">04 · Blade</p>

# Data → HTML

```php
return view('genres.index', ['genres' => $genres]);
```

```blade
@forelse ($genres as $genre)
    {{ $genre->name }}
@empty
    No genres yet.
@endforelse
```

<div class="flow">
  <span class="node">Blade template</span><span class="arrow">→</span>
  <span class="node">Rendered HTML</span>
</div>
