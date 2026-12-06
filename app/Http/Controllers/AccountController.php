<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\UpdateAccountRequest;
use App\Http\Requests\Account\UpdateLanguagesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Compte de l'apprenant : adresse e-mail facultative (la connexion reste par téléphone).
 */
class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    public function update(UpdateAccountRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->email = $request->validated('email');
        $user->save();

        return to_route('account.edit')->with('status', $user->email === null
            ? __('Votre compte est enregistré, sans adresse e-mail.')
            : __('Votre adresse e-mail est enregistrée.'));
    }

    /**
     * Langue du site et, avant l'évaluation, langue apprise.
     */
    public function languages(UpdateLanguagesRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->forceFill([
            'locale' => $request->validated('locale'),
            'target_language' => $request->target(),
        ])->save();
        $request->session()->put('locale', $user->locale);
        app()->setLocale($user->locale);

        return redirect()->to(route('account.edit').'#langues')->with('status', __('Vos langues sont enregistrées.'));
    }
}
