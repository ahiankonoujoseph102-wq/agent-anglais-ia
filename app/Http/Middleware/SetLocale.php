<?php

namespace App\Http\Middleware;

use App\Support\Admin\ViewAs;
use App\Support\Languages\Languages;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Langue de l'interface : « ?lang=en » (sélecteur de langue : gardé dans la session et, pour un compte, dans
 * users.locale), sinon la langue du compte, sinon celle de la session, sinon le français. Jamais déduite du
 * navigateur : les pages publiques restent en français pour les moteurs de recherche, le visiteur choisit.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;
        $asked = $request->query('lang');

        if (is_string($asked) && Languages::isLocale($asked)) {
            $locale = $asked;

            if ($request->hasSession()) {
                $request->session()->put('locale', $asked);
            }
            $user = $request->user();

            // L'administration reste en français ; un apprenant garde son choix sur tous ses appareils.
            if ($user !== null && ! $user->isStaff() && ! ViewAs::active() && Languages::localeOf($user) !== $asked) {
                $user->forceFill(['locale' => $asked])->save();
            }
        }

        $locale ??= $request->user() === null || $request->user()->isStaff() ? null : ($request->user()->getAttributes()['locale'] ?? null);
        $locale ??= $request->hasSession() ? $request->session()->get('locale') : null;
        $locale = Languages::isLocale($locale) ? $locale : Languages::defaultLocale();

        // Administration : toujours en français (outils de l'équipe).
        if ($request->is('admin', 'admin/*')) {
            $locale = Languages::FRENCH;
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
