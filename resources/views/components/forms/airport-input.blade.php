@props([
    'id',
    'name',
    'label',
    'placeholder' => 'Search city or airport',
    'icon' => 'fa-plane-departure',
])

<div
    class="booking-field safwa-autocomplete"
    x-data="safwaAirportPicker({
        onValidated: (el) => validateField(el),
    })"
    @click.outside="close()"
>
    <label for="{{ $id }}">{{ $label }}</label>

    <div class="safwa-autocomplete-input-wrap">
        <i class="fa-solid {{ $icon }} safwa-autocomplete-icon"></i>
        <input
            x-ref="airportInput"
            id="{{ $id }}"
            type="text"
            name="{{ $name }}"
            wire:model="{{ $name }}"
            class="safwa-autocomplete-input"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            minlength="2"
            maxlength="200"
            required
            @focus="onFocus()"
            @input="updateResults($event.target.value); open = true; if (clientErrors['{{ $name }}']) validateField($el)"
            @blur="validateField($el)"
            @keydown.arrow-down.prevent="moveDown()"
            @keydown.arrow-up.prevent="moveUp()"
            @keydown.enter="if (open && results.length) { $event.preventDefault(); selectHighlighted(); }"
            @keydown.escape="close()"
        >
    </div>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.100ms
        class="safwa-autocomplete-dropdown"
        role="listbox"
    >
        <template x-for="(airport, index) in results" :key="airport.code">
            <button
                type="button"
                role="option"
                class="safwa-autocomplete-item"
                :class="{ 'is-active': index === highlightedIndex }"
                @mouseenter="highlightedIndex = index"
                @mousedown.prevent="select(airport)"
            >
                <span class="safwa-autocomplete-meta">
                    <span class="safwa-autocomplete-city" x-text="airport.city ? `${airport.city}, ${airport.country}` : airport.name"></span>
                    <span class="safwa-autocomplete-name" x-text="airport.name"></span>
                </span>
                <span class="safwa-autocomplete-code" x-text="airport.code"></span>
            </button>
        </template>

        <div x-show="results.length === 0" class="safwa-autocomplete-empty">
            No matching airports found.
        </div>
    </div>

    <p x-show="clientErrors['{{ $name }}']" x-text="clientErrors['{{ $name }}']" x-cloak class="mt-1 text-xs text-red-600"></p>
    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
