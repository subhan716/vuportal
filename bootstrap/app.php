<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\LimitAdminSession;
use App\Http\Middleware\SaveAllOrNothing;
use App\Http\Middleware\SecureConnection;
use App\Services\FormFailure;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The HTTPS proxy (ngrok, or nginx on the server) runs on this machine, so only it may name the visitor's address.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        $middleware->append(SecureConnection::class);
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'admin.limits' => LimitAdminSession::class,
            'all-or-nothing' => SaveAllOrNothing::class,
        ]);
        // Counting attempts comes first, so undoing a failed save never undoes the count.
        $middleware->appendToPriorityList(ThrottleRequests::class, SaveAllOrNothing::class);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(fn (Throwable $exception, Request $request): ?RedirectResponse => FormFailure::redirect($exception, $request));
        // The public "page not found" page has the website's menu, which is no help inside the panel.
        $exceptions->render(fn (NotFoundHttpException $exception, Request $request): ?Response => $request->is('admin/*') && ! $request->expectsJson()
            ? response()->view('errors.4xx', ['exception' => $exception], 404)
            : null);
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
