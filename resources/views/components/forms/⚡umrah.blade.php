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

    public string $package = '';

    public string $city = '';

    public string $travel_date = '';

    public string $travelers = '1 Person';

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
            'package' => ['required', 'string', Rule::in(['Economy Umrah', 'Standard Umrah', 'Premium Umrah', 'VIP Umrah'])],
            'city' => ['required', 'string', Rule::in(['Lahore', 'Karachi', 'Islamabad', 'Multan', 'Peshawar', 'Other'])],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'travelers' => ['required', 'string', Rule::in(['1 Person', '2 Persons', '3 Persons', '4 Persons', '5+ Persons'])],
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        $lead = Lead::create([
            'form_type' => LeadFormType::Umrah,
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
        travelDate: $wire.entangle('travel_date'),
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
                    this.clientErrors[name] = 'Travel date cannot be in the past.';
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
    <h3 class="booking-title">Plan Your Umrah</h3>

    <p class="booking-subtitle">
        Begin your spiritual journey with Safwa.
    </p>

    <form id="umrahForm" novalidate @submit.prevent="handleSubmit($el)">

        <div class="booking-field">
            <label for="umrah-name">Full Name</label>
            <input
                id="umrah-name"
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
                <label for="umrah-email">Email Address</label>
                <input
                    id="umrah-email"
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
                <label for="umrah-phone">Phone Number</label>
                <input
                    id="umrah-phone"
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
            <div class="booking-field">
                <label for="umrah-package">Choose Package</label>
                <select
                    id="umrah-package"
                    name="package"
                    wire:model="package"
                    @change="validateField($el)"
                    required
                >
                    <option value="">Select Umrah Package</option>
                    <option value="Economy Umrah">Economy Umrah</option>
                    <option value="Standard Umrah">Standard Umrah</option>
                    <option value="Premium Umrah">Premium Umrah</option>
                    <option value="VIP Umrah">VIP Umrah</option>
                </select>
                <p x-show="clientErrors.package" x-text="clientErrors.package" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('package')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="booking-field">
                <label for="umrah-city">Departure City</label>
                <select
                    id="umrah-city"
                    name="city"
                    wire:model="city"
                    @change="validateField($el)"
                    required
                >
                    <option value="">Select City</option>
                    <option value="Lahore">Lahore</option>
                    <option value="Karachi">Karachi</option>
                    <option value="Islamabad">Islamabad</option>
                    <option value="Multan">Multan</option>
                    <option value="Peshawar">Peshawar</option>
                    <option value="Other">Other</option>
                </select>
                <p x-show="clientErrors.city" x-text="clientErrors.city" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('city')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-forms.safwa-datepicker
                id="umrah-travel-date"
                name="travel_date"
                label="Travel Date"
                placeholder="Select date"
                :required="true"
                value-expr="travelDate"
                min-expr="today"
                align="left"
            />

            <div class="booking-field">
                <label for="umrah-travelers">Travelers</label>
                <select
                    id="umrah-travelers"
                    name="travelers"
                    wire:model="travelers"
                    @change="validateField($el)"
                    required
                >
                    <option value="1 Person">1 Person</option>
                    <option value="2 Persons">2 Persons</option>
                    <option value="3 Persons">3 Persons</option>
                    <option value="4 Persons">4 Persons</option>
                    <option value="5+ Persons">5+ Persons</option>
                </select>
                <p x-show="clientErrors.travelers" x-text="clientErrors.travelers" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('travelers')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="gold-btn booking-submit disabled:opacity-60">
            <span wire:loading.remove wire:target="submit">Explore Packages</span>
            <span wire:loading wire:target="submit">Submitting...</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>

    </form>
</div>
