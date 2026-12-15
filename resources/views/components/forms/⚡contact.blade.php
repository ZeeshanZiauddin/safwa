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

    public string $subject = '';

    public string $message = '';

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
            'subject' => ['required', 'string', Rule::in(['Umrah Packages', 'Flight Booking', 'Hotel Booking', 'General Inquiry', 'Other'])],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        $lead = Lead::create([
            'form_type' => LeadFormType::ContactForm,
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
        clientErrors: {},
        validateField(el) {
            const name = el.name;
            if (!name) return true;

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
                    if (!firstInvalid) firstInvalid = el;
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
    <form id="contactForm" novalidate @submit.prevent="handleSubmit($el)" class="space-y-6">
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-xs font-bold text-gray-700 mb-2">
                    Full Name *
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    wire:model="name"
                    @blur="validateField($el)"
                    @input="if (clientErrors.name) validateField($el)"
                    required
                    minlength="2"
                    maxlength="120"
                    autocomplete="name"
                    placeholder="Enter your full name"
                    class="contact-field w-full h-12 px-4 bg-cream border border-gray-200 rounded-lg text-sm"
                >
                <p x-show="clientErrors.name" x-text="clientErrors.name" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 mb-2">
                    Email Address *
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    wire:model="email"
                    @blur="validateField($el)"
                    @input="if (clientErrors.email) validateField($el)"
                    required
                    maxlength="255"
                    autocomplete="email"
                    placeholder="Enter your email"
                    class="contact-field w-full h-12 px-4 bg-cream border border-gray-200 rounded-lg text-sm"
                >
                <p x-show="clientErrors.email" x-text="clientErrors.email" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-gray-700 mb-2">
                    Phone Number *
                </label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    wire:model="phone"
                    @blur="validateField($el)"
                    @input="if (clientErrors.phone) validateField($el)"
                    required
                    minlength="7"
                    maxlength="25"
                    pattern="[0-9+\-\s()]{7,25}"
                    autocomplete="tel"
                    placeholder="+92 300 1234567"
                    class="contact-field w-full h-12 px-4 bg-cream border border-gray-200 rounded-lg text-sm"
                >
                <p x-show="clientErrors.phone" x-text="clientErrors.phone" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject" class="block text-xs font-bold text-gray-700 mb-2">
                    Subject *
                </label>

                <select
                    id="subject"
                    name="subject"
                    wire:model="subject"
                    @change="validateField($el)"
                    required
                    class="contact-field w-full h-12 px-4 bg-cream border border-gray-200 rounded-lg text-sm text-gray-700"
                >
                    <option value="">Select Subject</option>
                    <option value="Umrah Packages">Umrah Packages</option>
                    <option value="Flight Booking">Flight Booking</option>
                    <option value="Hotel Booking">Hotel Booking</option>
                    <option value="General Inquiry">General Inquiry</option>
                    <option value="Other">Other</option>
                </select>
                <p x-show="clientErrors.subject" x-text="clientErrors.subject" x-cloak class="mt-1 text-xs text-red-600"></p>
                @error('subject')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- MESSAGE -->
        <div>
            <label for="message" class="block text-xs font-bold text-gray-700 mb-2">
                Your Message *
            </label>

            <textarea
                id="message"
                name="message"
                rows="5"
                wire:model="message"
                @blur="validateField($el)"
                @input="if (clientErrors.message) validateField($el)"
                required
                minlength="5"
                maxlength="2000"
                placeholder="Write your message here..."
                class="contact-field w-full p-4 bg-cream border border-gray-200 rounded-lg text-sm resize-y"
            ></textarea>
            <p x-show="clientErrors.message" x-text="clientErrors.message" x-cloak class="mt-1 text-xs text-red-600"></p>
            @error('message')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- BUTTON -->
        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="submit"
            class="contact-btn inline-flex items-center justify-center gap-3 bg-gold text-white px-8 py-4 rounded-lg text-sm font-bold disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="submit">Send Message</span>
            <span wire:loading wire:target="submit">Sending...</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>
    </form>
</div>
