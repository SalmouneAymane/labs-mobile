<?php

use Illuminate\Foundation\Application;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__ . '/../routes/web.php')
    ->withCommands([__DIR__ . '/../app/Console/Commands'])
    ->withMiddleware()
    ->withExceptions()
    ->create();
