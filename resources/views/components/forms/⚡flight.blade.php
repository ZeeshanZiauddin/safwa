<?php

use App\LeadFormType;
use App\Models\Lead;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public string $pageUrl = '';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $departure = '';

    public string $destination = '';

    public string $departure_date = '';

    public ?string $return_date = null;

    public string $passengers = '1';

    public function mount(): void
    {
        $this->pageUrl = request()->fullUrl();
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:7', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'departure' => ['required', 'string', 'min:2', 'max:200'],
            'destination' => ['required', 'string', 'min:2', 'max:200'],
            'departure_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['nullable', 'date', 'after_or_equal:departure_date'],
            'passengers' => ['required', Rule::in(['1', '2', '3', '4', '5'])],
        ];
    }

    public function submit(): void
    {
        $this->return_date = filled($this->return_date) ? $this->return_date : null;

        $validated = $this->validate();

        $lead = Lead::create([
            'form_type' => LeadFormType::Flights,
            'submitted_at' => now(),
            'page_url' => $this->pageUrl ?: request()->fullUrl(),
            'data' => $validated,
        ]);

        session()->put('last_submitted_lead_id', $lead->id);

        $this->redirectRoute('thank-you', navigate: true);
    }
};
?>
<div
    x-data="{
        today: '{{ now()->toDateString() }}',
        departureDate: $wire.entangle('departure_date'),
        returnDate: $wire.entangle('return_date'),
        clientErrors: {},
        validateField(el) {
            const name = el.name;
            if (!name) return true;

            if (el.dataset.safwaDate === 'true') {
                const value = el.value || '';
                const isRequired = el.dataset.required === 'true';
                const min = el.dataset.min || this.today;

                if (isRequired && !value) {
                    this.clientErrors[name] = 'This field is required.';
                    return false;
                }

                if (value && min && value < min) {
                    this.clientErrors[name] = name === 'return_date'
                        ? 'Return date must be on or after the departure date.'
                        : 'Date cannot be in the past.';
                    return false;
                }

                delete this.clientErrors[name];
                return true;
            }

            el.setCustomValidity('');

            if (el.checkValidity()) {
                delete this.clientErrors[name];
                return true;
            }

            if (el.validity.valueMissing) {
                this.clientErrors[name] = 'This field is required.';
            } else if (el.validity.typeMismatch && el.type === 'email') {
                this.clientErrors[name] = 'Please enter a valid email address.';
            } else if (el.validity.patternMismatch && name === 'phone') {
                this.clientErrors[name] = 'Please enter a valid phone number (7–25 digits).';
            } else if (el.validity.tooShort) {
                this.clientErrors[name] = `Must be at least ${el.minLength} characters.`;
            } else {
                this.clientErrors[name] = el.validationMessage;
            }

            return false;
        },
        handleSubmit(form) {
            let isValid = true;
            let firstInvalid = null;

            form.querySelectorAll('input, select').forEach((el) => {
                if (!this.validateField(el)) {
                    isValid = false;
                    if (!firstInvalid) {
                        firstInvalid = el.type === 'hidden'
                            ? form.querySelector(`#${el.id.replace(/-value$/, '')}`)
                            : el;
                    }
                }
            });

            if (!isValid) {
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            $wire.submit();
        }
    }"
>
    <h3 class="booking-title">Find Your Flight</h3>

    <p class="booking-subtitle">
        Plan your next journey with ease.
    </p>

    <form id="flightForm" novalidate @submit.prevent="handleSubmit($el)">

        <div class="booking-field">
            <label for="flight-name">Full Name</label>
            <input
                id="flight-name"
                type="text"
                name="name"
                wire:model="name"
                @blur="validateField($el)"
                @input="if (clientErrors.name) validateField($el)"
                placeholder="Enter your full name"
                autocomplete="name"
                minlength="2"
                maxlength="120"
                required
            >
            <p x-show="clientErrors.name" x-text="clientErrors.name" x-cloak class="mt-1 text-xs text-red-600"></p>
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="booking-field">
                <label for="flight-email">Email Address</label>
                <input
                    id="flight-email"
                    type="email"
                    name="email"
                    wire:model="email"
                    @blur="validateField($el)"
                    @input="if (clientErrors.email) validateField($el)"
                    placeholder="you@example.com"
                    autocomplete="email"
                    maxlength="255"
                    required
                >
                <p x-show="clientErrors.email" x-text="clientErrors.email" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="booking-field">
                <label for="flight-phone">Phone Number</label>
                <input
                    id="flight-phone"
                    type="tel"
                    name="phone"
                    wire:model="phone"
                    @blur="validateField($el)"
                    @input="if (clientErrors.phone) validateField($el)"
                    placeholder="+92 300 1234567"
                    autocomplete="tel"
                    minlength="7"
                    maxlength="25"
                    pattern="[0-9+\-\s()]{7,25}"
                    required
                >
                <p x-show="clientErrors.phone" x-text="clientErrors.phone" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <x-forms.airport-input
                id="flight-departure"
                name="departure"
                label="Departure Airport"
                placeholder="City or IATA (e.g. LHE)"
                icon="fa-plane-departure"
            />

            <x-forms.airport-input
                id="flight-destination"
                name="destination"
                label="Destination Airport"
                placeholder="City or IATA (e.g. JED)"
                icon="fa-plane-arrival"
            />
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-forms.safwa-datepicker
                id="flight-departure-date"
                name="departure_date"
                label="Departure Date"
                placeholder="Select date"
                :required="true"
                value-expr="departureDate"
                min-expr="today"
                align="left"
                on-select-expr="if (returnDate && val && returnDate < val) { returnDate = ''; }"
            />

            <x-forms.safwa-datepicker
                id="flight-return-date"
                name="return_date"
                label="Return Date"
                placeholder="Optional"
                :required="false"
                :clearable="true"
                value-expr="returnDate"
                min-expr="departureDate || today"
                range-start-expr="departureDate"
                align="right"
            />
        </div>

        <div class="booking-field">
            <label for="flight-passengers">Passengers</label>
            <select
                id="flight-passengers"
                name="passengers"
                wire:model="passengers"
                @change="validateField($el)"
                required
            >
                <option value="1">1 Passenger</option>
                <option value="2">2 Passengers</option>
                <option value="3">3 Passengers</option>
                <option value="4">4 Passengers</option>
                <option value="5">5+ Passengers</option>
            </select>
            <p x-show="clientErrors.passengers" x-text="clientErrors.passengers" x-cloak class="mt-1 text-xs text-red-600"></p>
            @error('passengers')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="gold-btn booking-submit disabled:opacity-60">
            <span wire:loading.remove wire:target="submit">Search Flights</span>
            <span wire:loading wire:target="submit">Submitting...</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>

    </form>
</div>
