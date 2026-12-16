<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

/** Validace formuláře pro vytvoření a úpravu akce. */
class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Nezaškrtnutý checkbox prohlížeč neodešle, proto se doplní false.
        $this->merge(['published' => $this->boolean('published')]);
    }

    public function rules(): array
    {
        /** @var Event|null $event */
        $event = $this->route('event');

        // Při úpravě nelze snížit kapacitu pod počet již registrovaných.
        $minCapacity = max(1, $event?->registrations()->count() ?? 0);

        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:'.$minCapacity, 'max:100000'],
            'published' => ['boolean'],
        ];
    }

    /** České názvy polí do chybových hlášek. */
    public function attributes(): array
    {
        return [
            'title' => 'název',
            'location' => 'místo',
            'starts_at' => 'začátek',
            'capacity' => 'kapacita',
            'published' => 'publikováno',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Pole :attribute je povinné.',
            'string' => 'Pole :attribute musí být text.',
            'max' => 'Pole :attribute je příliš dlouhé nebo velké (max. :max).',
            'date' => 'Pole :attribute musí být platné datum.',
            'integer' => 'Pole :attribute musí být celé číslo.',
            'capacity.min' => 'Kapacita musí být nejméně :min.',
        ];
    }
}
