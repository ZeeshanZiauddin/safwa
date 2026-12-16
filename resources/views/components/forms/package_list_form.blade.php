<?php

use App\LeadFormType;
use App\Models\Lead;
use Livewire\Component;

new class extends Component
{
    public string $packageName = 'Umrah Package';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $departure_city = '';

    public string $travel_date = '';

    public string $return_date = '';

    public string $adults = '2';

    public string $children = '0';

    public string $room_preference = '';

    public string $budget = '';

    public string $message = '';

    public function submit(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'departure_city' => ['required', 'string', 'max:100'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['nullable', 'date', 'after_or_equal:travel_date'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'room_preference' => ['required', 'string', 'max:50'],
            'budget' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        $lead = Lead::query()->create([
            'form_type' => LeadFormType::Umrah,
            'submitted_at' => now(),
            'page_url' => url()->previous() ?: url()->current(),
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
<form id="umrahBookingForm" wire:submit="submit" class="p-5 md:p-6">

    <input type="hidden" name="package_name" value="{{ $packageName }}">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <!-- NAME -->
        <div class="sm:col-span-2">
            <label for="name" class="block text-xs font-semibold text-gray-600 mb-2">Full Name *</label>
            <div class="relative">
                <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48]"></i>
                <input type="text" id="name" wire:model="name" placeholder="Your full name" minlength="2"
                    maxlength="100" required
                    class="w-full border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] transition">
            </div>
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- EMAIL -->
        <div class="sm:col-span-2">
            <label for="email" class="block text-xs font-semibold text-gray-600 mb-2">Email Address *</label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48]"></i>
                <input type="email" id="email" wire:model="email" placeholder="Your email" required
                    class="w-full border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] transition">
            </div>
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- PHONE -->
        <div class="sm:col-span-2">
            <label for="phone" class="block text-xs font-semibold text-gray-600 mb-2">Phone Number *</label>
            <div class="relative">
                <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48]"></i>
                <input type="tel" id="phone" wire:model="phone" placeholder="+44 20 8187 3037" required
                    class="w-full border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] transition">
            </div>
            @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- DEPARTURE CITY -->
        <div class="sm:col-span-2">
            <label for="departure_city" class="block text-xs font-semibold text-gray-600 mb-2">Departure City *</label>
            <div class="relative">
                <i
                    class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                <select wire:model="departure_city" id="departure_city" required
                    class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] bg-white">
                    <option value="">Select City</option>
                    <option value="London">London</option>
                    <option value="Manchester">Manchester</option>
                    <option value="Birmingham">Birmingham</option>
                    <option value="Lahore">Lahore</option>
                    <option value="Karachi">Karachi</option>
                    <option value="Islamabad">Islamabad</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            @error('departure_city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- TRAVEL DATE -->
        <div>
            <label for="travel_date" class="block text-xs font-semibold text-gray-600 mb-2">Travel Date *</label>
            <div class="relative">
                <i
                    class="fa-regular fa-calendar absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                <input type="date" wire:model="travel_date" id="travel_date" required
                    class="w-full min-w-0 border border-gray-200 rounded-lg py-3 pl-10 pr-2 text-xs outline-none focus:border-[#b18a48]">
            </div>
            @error('travel_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- RETURN DATE -->
        <div>
            <label for="return_date" class="block text-xs font-semibold text-gray-600 mb-2">Return Date</label>
            <div class="relative">
                <i
                    class="fa-regular fa-calendar-check absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                <input type="date" wire:model="return_date" id="return_date"
                    class="w-full min-w-0 border border-gray-200 rounded-lg py-3 pl-10 pr-2 text-xs outline-none focus:border-[#b18a48]">
            </div>
            @error('return_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- ADULTS -->
        <div>
            <label for="adults" class="block text-xs font-semibold text-gray-600 mb-2">Adults *</label>
            <div class="relative">
                <i
                    class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                <select wire:model="adults" id="adults" required
                    class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-10 pr-2 text-xs outline-none focus:border-[#b18a48] bg-white">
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
            @error('adults') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- CHILDREN -->
        <div>
            <label for="children" class="block text-xs font-semibold text-gray-600 mb-2">Children</label>
            <div class="relative">
                <i
                    class="fa-solid fa-child absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                <select wire:model="children" id="children"
                    class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-10 pr-2 text-xs outline-none focus:border-[#b18a48] bg-white">
                    <option value="0">0</option>
                    <option value="1">1 Child</option>
                    <option value="2">2 Children</option>
                    <option value="3">3 Children</option>
                    <option value="4">4 Children</option>
                </select>
            </div>
            @error('children') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- ROOM PREFERENCE -->
        <div class="sm:col-span-2">
            <label for="room_preference" class="block text-xs font-semibold text-gray-600 mb-2">Room Preference
                *</label>
            <div class="relative">
                <i
                    class="fa-solid fa-bed absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                <select wire:model="room_preference" id="room_preference" required
                    class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] bg-white">
                    <option value="">Select Room</option>
                    <option value="Single">Single</option>
                    <option value="Double">Double</option>
                    <option value="Triple">Triple</option>
                    <option value="Quad">Quad</option>
                    <option value="Family">Family Room</option>
                </select>
            </div>
            @error('room_preference') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- BUDGET -->
        <div class="sm:col-span-2">
            <label for="budget" class="block text-xs font-semibold text-gray-600 mb-2">Budget Per Person</label>
            <div class="relative">
                <i
                    class="fa-solid fa-wallet absolute left-4 top-1/2 -translate-y-1/2 text-[#b18a48] pointer-events-none"></i>
                <select wire:model="budget" id="budget"
                    class="w-full appearance-none border border-gray-200 rounded-lg py-3 pl-11 pr-3 text-sm outline-none focus:border-[#b18a48] bg-white">
                    <option value="">Select Budget</option>
                    <option value="Under 1000">Under £1,000</option>
                    <option value="1000-1500">£1,000 - £1,500</option>
                    <option value="1500-2000">£1,500 - £2,000</option>
                    <option value="Above 2000">Above £2,000</option>
                    <option value="Flexible">Flexible</option>
                </select>
            </div>
            @error('budget') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <!-- MESSAGE -->
        <div class="sm:col-span-2">
            <label for="message" class="block text-xs font-semibold text-gray-600 mb-2">Additional
                Requirements</label>
            <textarea wire:model="message" id="message" rows="3" maxlength="1500" placeholder="Write your requirements..."
                class="w-full border border-gray-200 rounded-lg p-3 text-sm outline-none focus:border-[#b18a48] resize-y"></textarea>
            @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

    </div>

    <!-- SUBMIT -->
    <button type="submit"
        wire:loading.attr="disabled"
        class="w-full mt-6 bg-[#b18a48] hover:bg-[#967139] text-white font-semibold text-sm rounded-lg py-4 px-5 flex items-center justify-center gap-3 transition">
        <span wire:loading.remove wire:target="submit">Send Booking Enquiry</span>
        <span wire:loading wire:target="submit">Sending Enquiry...</span>
        <i class="fa-solid fa-arrow-right"></i>
    </button>

    <p class="flex items-center justify-center gap-2 text-xs text-gray-400 mt-5">
        <i class="fa-solid fa-lock text-[#b18a48]"></i>
        Your information is safe with us.
    </p>

</form>
