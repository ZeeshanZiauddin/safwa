const MONTH_NAMES = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
];

const SHORT_MONTH_NAMES = [
    "Jan",
    "Feb",
    "Mar",
    "Apr",
    "May",
    "Jun",
    "Jul",
    "Aug",
    "Sep",
    "Oct",
    "Nov",
    "Dec",
];

const WEEKDAYS = ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"];

function pad(number) {
    return String(number).padStart(2, "0");
}

function toIsoDate(year, month, day) {
    return `${year}-${pad(month + 1)}-${pad(day)}`;
}

function parseIsoDate(iso) {
    if (!iso || typeof iso !== "string") {
        return null;
    }

    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso.trim());

    if (!match) {
        return null;
    }

    const year = Number(match[1]);
    const month = Number(match[2]) - 1;
    const day = Number(match[3]);
    const date = new Date(year, month, day);

    if (
        date.getFullYear() !== year ||
        date.getMonth() !== month ||
        date.getDate() !== day
    ) {
        return null;
    }

    return date;
}

function getTodayIso() {
    const now = new Date();

    return toIsoDate(now.getFullYear(), now.getMonth(), now.getDate());
}

function formatDisplayDate(iso) {
    const parsed = parseIsoDate(iso);

    if (!parsed) {
        return "";
    }

    return `${SHORT_MONTH_NAMES[parsed.getMonth()]} ${pad(parsed.getDate())}, ${parsed.getFullYear()}`;
}

export function createDatePicker({
    getValue,
    setValue,
    getMinDate,
    getRangeStart = null,
    placeholder = "Select date",
    clearable = false,
    align = "left",
    onChange = null,
}) {
    const todayIso = getTodayIso();
    const initialDate = parseIsoDate(getValue()) || parseIsoDate(todayIso);

    return {
        open: false,
        weekdays: WEEKDAYS,
        placeholder,
        clearable,
        align,
        viewYear: initialDate.getFullYear(),
        viewMonth: initialDate.getMonth(),

        get value() {
            return getValue() || "";
        },

        get minDate() {
            const min =
                typeof getMinDate === "function" ? getMinDate() : todayIso;

            return min || todayIso;
        },

        get rangeStart() {
            return typeof getRangeStart === "function"
                ? getRangeStart() || ""
                : "";
        },

        get displayValue() {
            return formatDisplayDate(this.value);
        },

        get monthYearLabel() {
            return `${MONTH_NAMES[this.viewMonth]} ${this.viewYear}`;
        },

        get canGoPrev() {
            const minParsed = parseIsoDate(this.minDate);

            if (!minParsed) {
                return true;
            }

            return (
                this.viewYear > minParsed.getFullYear() ||
                (this.viewYear === minParsed.getFullYear() &&
                    this.viewMonth > minParsed.getMonth())
            );
        },

        get canSelectToday() {
            return todayIso >= this.minDate;
        },

        get days() {
            const firstOfMonth = new Date(this.viewYear, this.viewMonth, 1);
            const startDayOfWeek = firstOfMonth.getDay();
            const daysInMonth = new Date(
                this.viewYear,
                this.viewMonth + 1,
                0,
            ).getDate();
            const daysInPrevMonth = new Date(
                this.viewYear,
                this.viewMonth,
                0,
            ).getDate();

            const selectedIso = this.value;
            const minIso = this.minDate;
            const rangeStartIso = this.rangeStart;
            const cells = [];

            for (let i = startDayOfWeek - 1; i >= 0; i -= 1) {
                const day = daysInPrevMonth - i;
                const prevDate = new Date(
                    this.viewYear,
                    this.viewMonth - 1,
                    day,
                );
                const iso = toIsoDate(
                    prevDate.getFullYear(),
                    prevDate.getMonth(),
                    prevDate.getDate(),
                );

                cells.push({
                    key: `prev-${iso}`,
                    label: day,
                    iso,
                    isCurrentMonth: false,
                    isToday: iso === todayIso,
                    isSelected: iso === selectedIso,
                    isDisabled: iso < minIso,
                    isRangeStart: Boolean(rangeStartIso && iso === rangeStartIso),
                    isInRange: Boolean(
                        rangeStartIso &&
                            selectedIso &&
                            iso > rangeStartIso &&
                            iso < selectedIso,
                    ),
                });
            }

            for (let day = 1; day <= daysInMonth; day += 1) {
                const iso = toIsoDate(this.viewYear, this.viewMonth, day);

                cells.push({
                    key: `curr-${iso}`,
                    label: day,
                    iso,
                    isCurrentMonth: true,
                    isToday: iso === todayIso,
                    isSelected: iso === selectedIso,
                    isDisabled: iso < minIso,
                    isRangeStart: Boolean(rangeStartIso && iso === rangeStartIso),
                    isInRange: Boolean(
                        rangeStartIso &&
                            selectedIso &&
                            iso > rangeStartIso &&
                            iso < selectedIso,
                    ),
                });
            }

            const remaining = cells.length % 7 === 0 ? 0 : 7 - (cells.length % 7);

            for (let day = 1; day <= remaining; day += 1) {
                const nextDate = new Date(
                    this.viewYear,
                    this.viewMonth + 1,
                    day,
                );
                const iso = toIsoDate(
                    nextDate.getFullYear(),
                    nextDate.getMonth(),
                    nextDate.getDate(),
                );

                cells.push({
                    key: `next-${iso}`,
                    label: day,
                    iso,
                    isCurrentMonth: false,
                    isToday: iso === todayIso,
                    isSelected: iso === selectedIso,
                    isDisabled: iso < minIso,
                    isRangeStart: Boolean(rangeStartIso && iso === rangeStartIso),
                    isInRange: Boolean(
                        rangeStartIso &&
                            selectedIso &&
                            iso > rangeStartIso &&
                            iso < selectedIso,
                    ),
                });
            }

            return cells;
        },

        syncCalendarView() {
            const target =
                parseIsoDate(this.value) ||
                parseIsoDate(this.minDate) ||
                parseIsoDate(todayIso);

            if (target) {
                this.viewYear = target.getFullYear();
                this.viewMonth = target.getMonth();
            }
        },

        toggle() {
            if (this.open) {
                this.close();
                return;
            }

            this.syncCalendarView();
            this.open = true;
        },

        close() {
            this.open = false;
        },

        prevMonth() {
            if (!this.canGoPrev) {
                return;
            }

            if (this.viewMonth === 0) {
                this.viewMonth = 11;
                this.viewYear -= 1;
            } else {
                this.viewMonth -= 1;
            }
        },

        nextMonth() {
            if (this.viewMonth === 11) {
                this.viewMonth = 0;
                this.viewYear += 1;
            } else {
                this.viewMonth += 1;
            }
        },

        selectDay(day) {
            if (day.isDisabled) {
                return;
            }

            setValue(day.iso);
            this.open = false;

            if (typeof onChange === "function") {
                this.$nextTick(() => onChange(day.iso, this.$refs.dateInput));
            }
        },

        selectToday() {
            if (!this.canSelectToday) {
                return;
            }

            setValue(todayIso);
            this.syncCalendarView();
            this.open = false;

            if (typeof onChange === "function") {
                this.$nextTick(() => onChange(todayIso, this.$refs.dateInput));
            }
        },

        clear() {
            setValue("");
            this.open = false;

            if (typeof onChange === "function") {
                this.$nextTick(() => onChange("", this.$refs.dateInput));
            }
        },
    };
}
