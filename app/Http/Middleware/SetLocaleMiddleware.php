<?php

namespace App\Http\Middleware;

use App\Services\UiTranslator;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Middleware Chuyển đổi Ngôn ngữ VI / EN (Phụ trách: Nguyễn Minh Tự)
 */
class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('app_locale', config('app.locale', 'vi'));
        if (in_array($locale, ['vi', 'en'], true)) {
            App::setLocale($locale);
        }

        $response = $next($request);

        if (
            App::getLocale() === 'en' &&
            $response instanceof Response &&
            ! $response instanceof StreamedResponse &&
            ! $response instanceof BinaryFileResponse &&
            ! $response instanceof RedirectResponse &&
            str_contains(strtolower((string) $response->headers->get('Content-Type', '')), 'text/html')
        ) {
            $html = (string) $response->getContent();
            if ($html !== '') {
                $response->setContent(app(UiTranslator::class)->translateHtml($html));
            }
        }

        return $response;
    }
}
