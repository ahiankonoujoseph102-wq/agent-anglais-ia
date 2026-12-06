<?php

namespace App\Http\Requests\Auth;

use App\Support\Ambassadors\AmbassadorCode;
use App\Support\Ambassadors\AmbassadorReferrals;
use App\Support\Countries;
use App\Support\EmailAddress;
use App\Support\Languages\Languages;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $country = filled($this->input('country')) ? strtoupper((string) $this->input('country')) : null;

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'country' => $country,
            // Numéro local : indicatif du pays choisi. Si le numéro est invalide, on garde la saisie pour la réafficher.
            'phone' => PhoneNumber::normalize($this->input('phone'), $country) ?? $this->input('phone'),
            'email' => EmailAddress::normalize($this->input('email')),
            // Langue de l'interface au moment de l'inscription ; langue apprise choisie (sinon celle par défaut).
            'locale' => app()->getLocale(),
            'target_language' => filled($this->input('target_language')) ? (string) $this->input('target_language') : Languages::defaultTarget(app()->getLocale()),
            // Code ambassadeur facultatif, lu sans tenir compte des majuscules, espaces ou tirets.
            'ambassador_code' => filled($this->input('ambassador_code')) ? AmbassadorCode::normalize($this->input('ambassador_code')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'locale' => ['required', Rule::in(Languages::locales())],
            'target_language' => ['required', Rule::in(Languages::targets(app()->getLocale()))],
            'phone' => ['required', 'string', 'regex:/^\+[1-9]\d{7,14}$/', 'unique:users,phone'],
            // Tous les pays du monde, ou « Autre pays » ; absent (ancien formulaire) : déduit de l'indicatif.
            'country' => [app()->getLocale() === 'fr' ? 'nullable' : 'required', 'string', Rule::in([...array_keys(Countries::all()), Countries::OTHER])],
            // Obligatoire à l'inscription (rappels, relances, documents de révision) ; reste facultative pour les
            // comptes plus anciens (« Mon compte »).
            'email' => ['required', ...array_slice(EmailAddress::rules(), 1)],
            // Aucune confirmation : un seul champ, avec le bouton « œil » pour vérifier ce qui a été tapé.
            'password' => ['required', Password::min(8)],
            'ambassador_code' => ['nullable', 'string', 'max:20', function (string $attribute, mixed $value, \Closure $fail) {
                if (AmbassadorReferrals::findActive((string) $value) === null) {
                    $fail(__('Ce code ambassadeur n\'existe pas. Vérifiez-le, ou laissez le champ vide.'));
                }
            }],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => __('Ce numéro de téléphone n\'est pas valide. Écrivez-le avec l\'indicatif de votre pays, par exemple +228 90 12 34 56 ou +237 6 77 12 34 56.'),
            'country.in' => __('Choisissez votre pays dans la liste.'),
            'target_language.in' => __('Choisissez la langue que vous voulez apprendre.'),
            'phone.unique' => __('Un compte existe déjà avec ce numéro. Connectez-vous.'),
            'country.required' => __('Choisissez votre pays dans la liste.'),
            'ambassador_code.max' => __('Ce code ambassadeur n\'existe pas. Vérifiez-le, ou laissez le champ vide.'),
        ] + EmailAddress::messages();
    }
}
