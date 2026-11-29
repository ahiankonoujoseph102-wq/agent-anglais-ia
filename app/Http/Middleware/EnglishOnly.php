<?php

namespace App\Http\Middleware;

use App\Enums\Language;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Parties encore réservées à l'anglais (« Mes cours », bilan de fin de niveau) : un élève qui étudie une autre
 * langue revient à « Mon espace » avec une explication (ou 409 pour un appel du navigateur).
 */
class EnglishOnly
{
    public const MESSAGE = '« Mes cours » et le bilan de fin de niveau sont pour l\'anglais pour le moment : revenez à l\'anglais dans « Mon espace » pour les utiliser.';

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->studyLanguage() === Language::English) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => self::MESSAGE], 409);
        }

        return to_route('dashboard')->with('status', self::MESSAGE);
    }
}
