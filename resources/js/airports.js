import airportsPayload from "../airports.json";

const POPULAR_CODES = ["LHE", "KHI", "ISB", "JED", "MED", "RUH", "DXB", "LHR"];

const AIRPORTS = Object.entries(airportsPayload.airports || {}).map(
    ([code, entry]) => {
        const name = entry[0] || "";
        const city = entry[1] || "";
        const country = entry[2] || "";
        const searchText = `${code.toLowerCase()} ${(entry[3] || "").toLowerCase()}`;
        const display = city ? `${city} (${code}) - ${name}` : `${name} (${code})`;

        return {
            code,
            codeLower: code.toLowerCase(),
            name,
            nameLower: name.toLowerCase(),
            city,
            cityLower: city.toLowerCase(),
            country,
            search: searchText,
            display,
        };
    },
);

const AIRPORT_BY_CODE = new Map(AIRPORTS.map((airport) => [airport.code, airport]));

const POPULAR_AIRPORTS = POPULAR_CODES.map((code) =>
    AIRPORT_BY_CODE.get(code),
).filter(Boolean);

export function searchAirports(query, limit = 8) {
    const normalized = (query || "").trim().toLowerCase();

    if (!normalized) {
        return POPULAR_AIRPORTS.slice(0, limit);
    }

    const tokens = normalized.split(/\s+/).filter(Boolean);
    const matches = [];

    for (let i = 0; i < AIRPORTS.length; i += 1) {
        const airport = AIRPORTS[i];
        let score = 0;

        if (airport.codeLower === normalized) {
            score = 100;
        } else if (airport.codeLower.startsWith(normalized)) {
            score = 85;
        } else if (airport.cityLower.startsWith(normalized)) {
            score = 75;
        } else if (airport.nameLower.startsWith(normalized)) {
            score = 65;
        } else {
            let allMatch = true;

            for (let t = 0; t < tokens.length; t += 1) {
                if (!airport.search.includes(tokens[t])) {
                    allMatch = false;
                    break;
                }
            }

            if (allMatch) {
                score = 50;
            }
        }

        if (score > 0) {
            matches.push({ airport, score });
        }
    }

    matches.sort((a, b) => {
        if (b.score !== a.score) {
            return b.score - a.score;
        }

        return a.airport.code.localeCompare(b.airport.code);
    });

    return matches.slice(0, limit).map((item) => item.airport);
}

export function createAirportPicker({ onValidated = null } = {}) {
    return {
        open: false,
        highlightedIndex: 0,
        results: POPULAR_AIRPORTS.slice(0, 8),

        updateResults(query) {
            this.results = searchAirports(query, 8);
            this.highlightedIndex = 0;
        },

        onFocus() {
            const input = this.$refs.airportInput;
            this.updateResults(input ? input.value : "");
            this.open = true;
        },

        select(airport) {
            const input = this.$refs.airportInput;

            if (input) {
                input.value = airport.display;
                input.dispatchEvent(new Event("input", { bubbles: true }));
            }

            this.open = false;
            this.highlightedIndex = 0;

            if (typeof onValidated === "function" && input) {
                this.$nextTick(() => onValidated(input));
            }
        },

        moveDown() {
            if (!this.open) {
                this.onFocus();
                return;
            }

            if (this.results.length === 0) {
                return;
            }

            this.highlightedIndex =
                (this.highlightedIndex + 1) % this.results.length;
        },

        moveUp() {
            if (!this.open || this.results.length === 0) {
                return;
            }

            this.highlightedIndex =
                (this.highlightedIndex - 1 + this.results.length) %
                this.results.length;
        },

        selectHighlighted() {
            if (this.open && this.results[this.highlightedIndex]) {
                this.select(this.results[this.highlightedIndex]);
            }
        },

        close() {
            this.open = false;
        },
    };
}
