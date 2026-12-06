<?php

namespace App\Http\Requests\Account;

use App\Support\Languages\Languages;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * « Mon compte » : langue du site (toujours) et langue apprise (avant l'évaluation seulement).
 */
class UpdateLanguagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'locale' => ['required', Rule::in(Languages::locales())],
            'target_language' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $user = $this->user();
            $locale = (string) $this->input('locale');
            $target = Languages::canChangeTarget($user) && filled($this->input('target_language'))
                ? (string) $this->input('target_language')
                : Languages::targetOf($user);

            if (Languages::isLocale($locale) && ! Languages::isTarget($target, $locale)) {
                $validator->errors()->add('locale', __('Vous apprenez :language : le site ne peut pas être dans cette langue. Choisissez une autre langue pour le site.', ['language' => Languages::name($target)]));
            }
        }];
    }

    public function target(): string
    {
        $user = $this->user();

        return Languages::canChangeTarget($user) && filled($this->input('target_language'))
            ? (string) $this->input('target_language')
            : Languages::targetOf($user);
    }
}
