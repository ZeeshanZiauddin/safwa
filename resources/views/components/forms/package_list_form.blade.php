<?php

use App\LeadFormType;
use App\Models\Lead;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public string $packageName = 'Umrah Package';

    #[Locked]
    public string $pageUrl = '';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $departure_city = '';

    public string $travel_date = '';

    public ?string $return_date = null;

    public string $adults = '2';

    public string $children = '0';

    public string $room_preference = '';

    public ?string $budget = null;

    public ?string $message = null;

    public function mount(string $packageName = 'Umrah Package'): void
    {
        $this->packageName = $packageName;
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
            'departure_city' => ['required', 'string', Rule::in([
                'London',
                'Manchester',
                'Birmingham',
                'Lahore',
                'Karachi',
                'Islamabad',
                'Rawalpindi',
                'Multan',
                'Peshawar',
                'Quetta',
                'Other',
            ])],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['nullable', 'date', 'after_or_equal:travel_date'],
            'adults' => ['required', 'string', Rule::in(['1', '2', '3', '4', '5', '6', '7', '8'])],
            'children' => ['required', 'string', Rule::in(['0', '1', '2', '3', '4'])],
            'room_preference' => ['required', 'string', Rule::in(['Single', 'Double', 'Triple', 'Quad', 'Family'])],
            'budget' => ['nullable', 'string', Rule::in([
                'Under 1000',
                '1000-1500',
                '1500-2000',
                'Above 2000',
                'Flexible',
            ])],
            'message' => ['nullable', 'string', 'max:1500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'travel_date.after_or_equal' => 'Travel date cannot be in the past.',
            'return_date.after_or_equal' => 'Return date must be on or after the travel date.',
            'phone.regex' => 'Please enter a valid phone number.',
        ];
    }

    public function submit(): void
    {
        $this->name = trim($this->name);
        $this->email = trim($this->email);
        $this->phone = trim($this->phone);
        $this->return_date = filled($this->return_date) ? trim((string) $this->return_date) : null;
        $this->budget = filled($this->budget) ? $this->budget : null;
        $this->message = filled($this->message) ? trim((string) $this->message) : null;

        $validated = $this->validate();

        $lead = Lead::query()->create([
            'form_type' => LeadFormType::Umrah,
            'submitted_at' => now(),
            'page_url' => $this->pageUrl ?: request()->fullUrl(),
            'data' => array_merge(
                ['package' => $this->packageName],
                $validated,
            ),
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
                        ? 'Return date must be on or after the travel date.'
                        : 'Travel date cannot be in the past.';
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

            form.querySelectorAll('input, select, textarea').forEach((el) => {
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
    <form id="umrahBookingForm" novalidate @submit.prevent="handleSubmit($el)" class="p-5 md:p-6">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <!-- NAME -->
            <div class="sm:col-span-2">
                <label for="pkg-name" class="block text-xs font-semibold text-gray-600 mb-2">Full Name *</label>
                <div class="relative">
                    <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <input
                        type="text"
                        id="pkg-name"
                        name="name"
                        wire:model="name"
                        @blur="validateField($el)"
                        @input="if (clientErrors.name) validateField($el)"
                        placeholder="Your full name"
                        autocomplete="name"
                        minlength="2"
                        maxlength="120"
                        required
                        class="w-full border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] transition"
                    >
                </div>
                <p x-show="clientErrors.name" x-text="clientErrors.name" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- EMAIL -->
            <div class="sm:col-span-2">
                <label for="pkg-email" class="block text-xs font-semibold text-gray-600 mb-2">Email Address *</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <input
                        type="email"
                        id="pkg-email"
                        name="email"
                        wire:model="email"
                        @blur="validateField($el)"
                        @input="if (clientErrors.email) validateField($el)"
                        placeholder="you@example.com"
                        autocomplete="email"
                        maxlength="255"
                        required
                        class="w-full border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] transition"
                    >
                </div>
                <p x-show="clientErrors.email" x-text="clientErrors.email" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- PHONE -->
            <div class="sm:col-span-2">
                <label for="pkg-phone" class="block text-xs font-semibold text-gray-600 mb-2">Phone Number *</label>
                <div class="relative">
                    <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <input
                        type="tel"
                        id="pkg-phone"
                        name="phone"
                        wire:model="phone"
                        @blur="validateField($el)"
                        @input="if (clientErrors.phone) validateField($el)"
                        placeholder="+44 20 8187 3037"
                        autocomplete="tel"
                        minlength="7"
                        maxlength="25"
                        pattern="[0-9+\-\s()]{7,25}"
                        required
                        class="w-full border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] transition"
                    >
                </div>
                <p x-show="clientErrors.phone" x-text="clientErrors.phone" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- DEPARTURE CITY -->
            <div class="sm:col-span-2">
                <label for="pkg-departure-city" class="block text-xs font-semibold text-gray-600 mb-2">Departure City *</label>
                <div class="relative">
                    <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <select
                        name="departure_city"
                        id="pkg-departure-city"
                        wire:model="departure_city"
                        @change="validateField($el)"
                        required
                        class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-11 pr-8 text-sm outline-none focus:border-[#b18a48] bg-white"
                    >
                        <option value="">Select City</option>
                        <option value="London">London</option>
                        <option value="Manchester">Manchester</option>
                        <option value="Birmingham">Birmingham</option>
                        <option value="Lahore">Lahore</option>
                        <option value="Karachi">Karachi</option>
                        <option value="Islamabad">Islamabad</option>
                        <option value="Rawalpindi">Rawalpindi</option>
                        <option value="Multan">Multan</option>
                        <option value="Peshawar">Peshawar</option>
                        <option value="Quetta">Quetta</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <p x-show="clientErrors.departure_city" x-text="clientErrors.departure_city" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('departure_city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- TRAVEL DATE & RETURN DATE (Home Page Safwa Datepicker) -->
            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3 [&_.booking-field]:mb-0">
                <x-forms.safwa-datepicker
                    id="pkg-travel-date"
                    name="travel_date"
                    label="Travel Date *"
                    placeholder="Select date"
                    :required="true"
                    value-expr="travelDate"
                    min-expr="today"
                    align="left"
                    on-select-expr="if (returnDate && val && returnDate < val) { returnDate = ''; }"
                />

                <x-forms.safwa-datepicker
                    id="pkg-return-date"
                    name="return_date"
                    label="Return Date"
                    placeholder="Optional"
                    :required="false"
                    :clearable="true"
                    value-expr="returnDate"
                    min-expr="travelDate || today"
                    range-start-expr="travelDate"
                    align="right"
                />
            </div>

            <!-- ADULTS -->
            <div>
                <label for="pkg-adults" class="block text-xs font-semibold text-gray-600 mb-2">Adults *</label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <select
                        name="adults"
                        id="pkg-adults"
                        wire:model="adults"
                        @change="validateField($el)"
                        required
                        class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-10 pr-6 text-xs outline-none focus:border-[#b18a48] bg-white"
                    >
                        <option value="1">1 Adult</option>
                        <option value="2">2 Adults</option>
                        <option value="3">3 Adults</option>
                        <option value="4">4 Adults</option>
                        <option value="5">5 Adults</option>
                        <option value="6">6 Adults</option>
                        <option value="7">7 Adults</option>
                        <option value="8">8 Adults</option>
                    </select>
                </div>
                <p x-show="clientErrors.adults" x-text="clientErrors.adults" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('adults') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- CHILDREN -->
            <div>
                <label for="pkg-children" class="block text-xs font-semibold text-gray-600 mb-2">Children</label>
                <div class="relative">
                    <i class="fa-solid fa-child absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <select
                        name="children"
                        id="pkg-children"
                        wire:model="children"
                        @change="validateField($el)"
                        class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-10 pr-6 text-xs outline-none focus:border-[#b18a48] bg-white"
                    >
                        <option value="0">0 Children</option>
                        <option value="1">1 Child</option>
                        <option value="2">2 Children</option>
                        <option value="3">3 Children</option>
                        <option value="4">4 Children</option>
                    </select>
                </div>
                <p x-show="clientErrors.children" x-text="clientErrors.children" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('children') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- ROOM PREFERENCE -->
            <div class="sm:col-span-2">
                <label for="pkg-room-preference" class="block text-xs font-semibold text-gray-600 mb-2">Room Preference *</label>
                <div class="relative">
                    <i class="fa-solid fa-bed absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <select
                        name="room_preference"
                        id="pkg-room-preference"
                        wire:model="room_preference"
                        @change="validateField($el)"
                        required
                        class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-11 pr-8 text-sm outline-none focus:border-[#b18a48] bg-white"
                    >
                        <option value="">Select Room</option>
                        <option value="Single">Single</option>
                        <option value="Double">Double</option>
                        <option value="Triple">Triple</option>
                        <option value="Quad">Quad</option>
                        <option value="Family">Family Room</option>
                    </select>
                </div>
                <p x-show="clientErrors.room_preference" x-text="clientErrors.room_preference" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('room_preference') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- BUDGET -->
            <div class="sm:col-span-2">
                <label for="pkg-budget" class="block text-xs font-semibold text-gray-600 mb-2">Budget Per Person</label>
                <div class="relative">
                    <i class="fa-solid fa-wallet absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                    <select
                        name="budget"
                        id="pkg-budget"
                        wire:model="budget"
                        @change="validateField($el)"
                        class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-11 pr-8 text-sm outline-none focus:border-[#b18a48] bg-white"
                    >
                        <option value="">Select Budget (Optional)</option>
                        <option value="Under 1000">Under £1,000</option>
                        <option value="1000-1500">£1,000 - £1,500</option>
                        <option value="1500-2000">£1,500 - £2,000</option>
                        <option value="Above 2000">Above £2,000</option>
                        <option value="Flexible">Flexible</option>
                    </select>
                </div>
                <p x-show="clientErrors.budget" x-text="clientErrors.budget" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('budget') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- MESSAGE -->
            <div class="sm:col-span-2">
                <label for="pkg-message" class="block text-xs font-semibold text-gray-600 mb-2">Additional Requirements</label>
                <textarea
                    name="message"
                    id="pkg-message"
                    wire:model="message"
                    @blur="validateField($el)"
                    rows="3"
                    maxlength="1500"
                    placeholder="Share hotel preferences, wheelchair access, or special requests..."
                    class="w-full border border-gray-200 rounded-lg p-3 text-sm outline-none focus:border-[#b18a48] resize-y"
                ></textarea>
                <p x-show="clientErrors.message" x-text="clientErrors.message" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

        </div>

        <!-- SUBMIT -->
        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="submit"
            class="w-full mt-6 bg-[#b18a48] hover:bg-[#967139] text-white font-semibold text-sm rounded-lg py-4 px-5 flex items-center justify-center gap-3 transition disabled:opacity-60 cursor-pointer"
        >
            <span wire:loading.remove wire:target="submit">Send Booking Enquiry</span>
            <span wire:loading wire:target="submit">Sending Enquiry...</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>

        <p class="flex items-center justify-center gap-2 text-xs text-gray-400 mt-5">
            <i class="fa-solid fa-lock text-[#b18a48]"></i>
            Your information is safe with us.
        </p>

    </form>
</div>
