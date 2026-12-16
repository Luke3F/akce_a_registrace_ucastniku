<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validace registračního formuláře. */
class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Na neveřejnou nebo proběhlou akci se nelze registrovat – chovat se, jako by neexistovala.
        abort_unless($this->route('event')->isPubliclyVisible(), 404);

        // Sjednotit e-mail, aby duplicitu neobešla velká písmena nebo mezery.
        $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        /** @var Event $event */
        $event = $this->route('event');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                // E-mail musí být jedinečný jen v rámci jedné akce.
                Rule::unique('registrations', 'email')->where('event_id', $event->id),
            ],
        ];
    }

    /** České názvy polí do chybových hlášek. */
    public function attributes(): array
    {
        return [
            'name' => 'jméno',
            'email' => 'e-mail',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Pole :attribute je povinné.',
            'max' => 'Pole :attribute je příliš dlouhé.',
            'email.email' => 'Zadejte platnou e-mailovou adresu.',
            'email.unique' => 'Tento e-mail je na akci už registrován.',
        ];
    }
}
