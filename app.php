<?php
use App\Http\Middleware\{AdminOnly, SetLocale};
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\{Exceptions, Middleware};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['admin' => AdminOnly::class]);
        $middleware->web(append: [SetLocale::class]);
        $middleware->validateCsrfTokens(except: ['paymob/webhook']); // authenticated by HMAC instead
    })
    ->withExceptions(function (Exceptions $exceptions) {})
    ->create();
