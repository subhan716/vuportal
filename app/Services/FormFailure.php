<?php

namespace App\Services;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Brings people back to the form they sent when it could not be handled, with a plain message and what they typed.
 */
class FormFailure
{
    private const array NEVER_KEPT = ['_token', '_method', 'password', 'password_confirmation', 'current_password'];

    /**
     * The way back to the form, or null when the error has its own page or message.
     */
    public static function redirect(Throwable $exception, Request $request): ?RedirectResponse
    {
        if ($request->isMethodSafe() || $request->expectsJson() || ! $request->hasSession()) {
            return null;
        }

        $isAdmin = $request->is('admin/*');
        $message = self::message($exception, $isAdmin);

        if ($message === null) {
            return null;
        }

        if ($isAdmin && $request->user() === null) {
            // After signing in, people come back to the page they were on. Only its path is used, so it is always in the panel.
            $page = url()->previousPath();
            if (str_starts_with($page, '/admin/') && $page !== '/admin/login') {
                redirect()->setIntendedUrl(url($page));
            }

            return redirect()->route('admin.login')->withErrors(['email' => $request->routeIs('admin.login.submit') ? $message : 'You were signed out, so nothing was saved. Please sign in and enter your changes again.']);
        }

        $redirect = $request->routeIs('contact.store') ? to_route('contact')->withFragment('inquiry-form') : back(fallback: $isAdmin ? route('admin.dashboard') : route('home'));

        return $redirect->withInput($request->except(self::NEVER_KEPT))->with('error', $message);
    }

    private static function message(Throwable $exception, bool $isAdmin): ?string
    {
        if ($exception instanceof HttpExceptionInterface) {
            return match ($exception->getStatusCode()) {
                419 => 'The page was open too long, so nothing was '.($isAdmin ? 'saved' : 'sent').'. What you typed is still here, so please try again.',
                429 => 'You have tried too many times. Please wait a minute, then try again.',
                default => null,
            };
        }

        $hasOwnMessage = $exception instanceof ValidationException || $exception instanceof AuthenticationException || $exception instanceof HttpResponseException;

        // While developing, the full error page is more useful.
        if ($hasOwnMessage || config('app.debug')) {
            return null;
        }

        return $isAdmin
            ? 'Something went wrong, so nothing was saved. What you typed is still here, so please try again. Photos and files have to be chosen again.'
            : 'Sorry, something went wrong and your message was not sent. Please try again, or call us on one of the numbers on this page.';
    }
}
