@props([
    'id',
    'name',
    'label',
    'placeholder' => 'Select date',
    'required' => false,
    'clearable' => false,
    'align' => 'left',
    'valueExpr',
    'minExpr' => 'today',
    'rangeStartExpr' => 'null',
    'onSelectExpr' => '',
])

<div
    class="booking-field"
    x-data="safwaDatePicker({
        getValue: () => {{ $valueExpr }},
        setValue: (val) => { {{ $valueExpr }} = val; },
        getMinDate: () => {{ $minExpr }},
        getRangeStart: () => {{ $rangeStartExpr }},
        placeholder: @js($placeholder),
        clearable: @js($clearable),
        align: @js($align),
        onChange: (val, inputEl) => {
            if (inputEl) {
                validateField(inputEl);
            }
            {{ $onSelectExpr }}
        },
    })"
    @click.outside="close()"
    @keydown.escape.window="close()"
>
    <label for="{{ $id }}">{{ $label }}</label>

    <div class="safwa-datepicker">
        <input
            x-ref="dateInput"
            type="hidden"
            id="{{ $id }}-value"
            name="{{ $name }}"
            :value="value"
            data-safwa-date="true"
            data-required="{{ $required ? 'true' : 'false' }}"
            :data-min="minDate"
        >

        <button
            id="{{ $id }}"
            type="button"
            class="safwa-datepicker-trigger"
            :class="{ 'is-open': open }"
            :aria-expanded="open.toString()"
            @click="toggle()"
        >
            <span class="safwa-datepicker-trigger-left">
                <i class="fa-regular fa-calendar"></i>
                <span x-show="displayValue" x-text="displayValue" class="safwa-datepicker-value"></span>
                <span x-show="!displayValue" x-text="placeholder" class="safwa-datepicker-placeholder"></span>
            </span>

            <span
                x-show="clearable && displayValue"
                x-cloak
                role="button"
                tabindex="0"
                aria-label="Clear date"
                class="safwa-datepicker-clear"
                @click.stop="clear()"
                @keydown.enter.stop.prevent="clear()"
            >
                <i class="fa-solid fa-xmark"></i>
            </span>
        </button>

        <div
            x-show="open"
            x-cloak
            x-transition.opacity.duration.150ms
            class="safwa-datepicker-popover"
            :class="{ 'align-right': align === 'right' }"
        >
            <div class="safwa-datepicker-header">
                <button
                    type="button"
                    class="safwa-datepicker-nav"
                    aria-label="Previous month"
                    :disabled="!canGoPrev"
                    @click.stop="prevMonth()"
                >
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <span class="safwa-datepicker-month" x-text="monthYearLabel"></span>

                <button
                    type="button"
                    class="safwa-datepicker-nav"
                    aria-label="Next month"
                    @click.stop="nextMonth()"
                >
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div class="safwa-datepicker-weekdays">
                <template x-for="dayName in weekdays" :key="dayName">
                    <span class="safwa-datepicker-weekday" x-text="dayName"></span>
                </template>
            </div>

            <div class="safwa-datepicker-grid">
                <template x-for="day in days" :key="day.key">
                    <button
                        type="button"
                        class="safwa-datepicker-day"
                        :class="{
                            'is-outside': !day.isCurrentMonth,
                            'is-today': day.isToday,
                            'is-selected': day.isSelected,
                            'is-range-start': day.isRangeStart,
                            'is-in-range': day.isInRange,
                        }"
                        :disabled="day.isDisabled"
                        @click.stop="selectDay(day)"
                        x-text="day.label"
                    ></button>
                </template>
            </div>

            <div class="safwa-datepicker-footer">
                <button
                    type="button"
                    class="safwa-datepicker-action"
                    :disabled="!canSelectToday"
                    @click.stop="selectToday()"
                >
                    Today
                </button>

                <div class="flex items-center gap-1">
                    <button
                        x-show="clearable && value"
                        x-cloak
                        type="button"
                        class="safwa-datepicker-action"
                        @click.stop="clear()"
                    >
                        Clear
                    </button>

                    <button
                        type="button"
                        class="safwa-datepicker-action"
                        @click.stop="close()"
                    >
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>

    <p x-show="clientErrors['{{ $name }}']" x-text="clientErrors['{{ $name }}']" x-cloak class="mt-1 text-xs text-red-600"></p>
    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
