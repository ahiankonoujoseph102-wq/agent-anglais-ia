<?php

namespace App\Http\Controllers;

use App\Enums\Language;
use App\Support\Languages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Langue étudiée (« Mon espace ») : formule, programme et séance du jour suivent cette langue. Une formule = une
 * langue ; chaque langue garde son programme, son niveau et son temps du jour. Seulement une langue proposée à
 * cet élève (Languages::offeredTo).
 */
class StudyLanguageController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $language = Language::fromSlug($request->input('langue'));

        if ($language === null || ! Languages::offeredTo($user, $language)) {
            return to_route('dashboard');
        }

        $user->forceFill(['study_language' => $language === Language::English ? null : $language])->save();

        return to_route('dashboard')->with('status', $language === Language::English
            ? 'Retour à l\'anglais : votre formule, votre programme et vos séances d\'anglais.'
            : 'Vous apprenez maintenant l\''.$language->label().' : formule, programme et séances d\''.$language->label().'. Votre anglais est gardé.');
    }
}
