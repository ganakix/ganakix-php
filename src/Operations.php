<?php

// GENERATED from the Ganakix OpenAPI file, openapi.public.v1.json
// (API 0.6.0, spec fe6c875212091c5b). Do not edit by hand: it is regenerated when the API changes.

declare(strict_types=1);

namespace Ganakix;

/** Every route of the API, one method each. Client supplies call(). */
abstract class Operations
{
    /** @param array<string,string> $path @param array<string,mixed> $query @return array<string,mixed> */
    abstract protected function call(string $method, string $path, array $pathParams, array $query, ?array $body, ?string $requestId): array;

    /** POST /ascendant, scope charts:read. @return array<string,mixed> */
    public function ascendant(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/ascendant', [], [], $body, $requestId);
    }

    /** POST /ashtakavarga, scope strength:read. @return array<string,mixed> */
    public function ashtakavarga(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/ashtakavarga', [], [], $body, $requestId);
    }

    /** POST /ashtakavarga-prastara, scope strength:read. @return array<string,mixed> */
    public function ashtakavargaPrastara(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/ashtakavarga-prastara', [], [], $body, $requestId);
    }

    /** The year that begins at the Lichun of `lichun_year`, its pillar and the twelve animals' rows; `animal` keeps that animal's row only. POST /bazi/animal-year, scope bazi:read. @return array<string,mixed> */
    public function baziAnimalYear(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/animal-year', [], [], $body, $requestId);
    }

    /** The pillars, stems and branches, the day master, element counts, relations and luck pillars, read on the birth's local clock in true solar time. POST /bazi/chart, scope bazi:read. @return array<string,mixed> */
    public function baziChart(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/chart', [], [], $body, $requestId);
    }

    /** The day's pillar, its hours with the noble helper's marked, and tomorrow's day pillar with the chart's pillars it clashes with. POST /bazi/day, scope bazi:read. @return array<string,mixed> */
    public function baziDay(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/day', [], [], $body, $requestId);
    }

    /** The lunar New Year that falls in the civil `year`, and each lunar month that holds a day of it: its lunar year's stem and branch, its number, whether it is a leap month, its first day (China Standard Time) and its length in days. POST /bazi/lunar-calendar, scope bazi:read. @return array<string,mixed> */
    public function baziLunarCalendar(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/lunar-calendar', [], [], $body, $requestId);
    }

    /** Each side's day master and the relations between the two charts' pillars. POST /bazi/match, scope bazi:read. @return array<string,mixed> */
    public function baziMatch(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/match', [], [], $body, $requestId);
    }

    /** The month pillars of the Chinese year that holds `at`, each with its relations to the chart. POST /bazi/months, scope bazi:read. @return array<string,mixed> */
    public function baziMonths(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/months', [], [], $body, $requestId);
    }

    /** The year, month, day and hour pillars of the moment `at` (default the moment of the request), with their relations to the chart. POST /bazi/now, scope bazi:read. @return array<string,mixed> */
    public function baziNow(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/now', [], [], $body, $requestId);
    }

    /** The 24 terms whose instant falls in the civil `year` on the clock of `timezone`, in time order. POST /bazi/solar-terms, scope bazi:read. @return array<string,mixed> */
    public function baziSolarTerms(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/solar-terms', [], [], $body, $requestId);
    }

    /** The Chinese year that holds `at` and its pillar's relations to the chart's pillars. POST /bazi/year, scope bazi:read. @return array<string,mixed> */
    public function baziYear(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bazi/year', [], [], $body, $requestId);
    }

    /** Each house's strength in virupas and rupas, by its method; `notes` are codes. POST /bhava-bala, scope strength:read. @return array<string,mixed> */
    public function bhavaBala(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bhava-bala', [], [], $body, $requestId);
    }

    /** The twelve bhavas by Sripati's midpoints, each with its sign and the grahas it holds. POST /bhava-chalit, scope charts:read. @return array<string,mixed> */
    public function bhavaChalit(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bhava-chalit', [], [], $body, $requestId);
    }

    /** Each house's span, its sign and occupants, and the grahas that sit in another house by the Chalit. POST /bhava-spans, scope charts:read. @return array<string,mixed> */
    public function bhavaSpans(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/bhava-spans', [], [], $body, $requestId);
    }

    /** POST /birth-chart, scope charts:read. @return array<string,mixed> */
    public function birthChart(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/birth-chart', [], [], $body, $requestId);
    }

    /** The routes of this version with their methods and credit prices. GET /catalog, scope meta:read. @return array<string,mixed> */
    public function catalog(?string $requestId = null): array
    {
        return $this->call('GET', '/catalog', [], [], null, $requestId);
    }

    /** For each sign, its Argala lines and whether a reverse Argala applies; and the Pachakadi roles, by their ids. POST /chart-overlays, scope charts:read. @return array<string,mixed> */
    public function chartOverlays(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/chart-overlays', [], [], $body, $requestId);
    }

    /** The eight kootas of two births, each with its score and the total out of 36, read from both Moons. POST /compatibility, scope compatibility:read. @return array<string,mixed> */
    public function compatibility(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/compatibility', [], [], $body, $requestId);
    }

    /** POST /dasha, scope dasha:read. @return array<string,mixed> */
    public function dasha(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/dasha', [], [], $body, $requestId);
    }

    /** The Mahadashas of the dasha named by `system`, from birth: lord or sign, years, start and end; `applies` is false where the system's own condition is not met. POST /dasha-system, scope dasha:read. @return array<string,mixed> */
    public function dashaSystem(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/dasha-system', [], [], $body, $requestId);
    }

    /** Each day from `from` for `days` days at the place, read for each birth. POST /day-range, scope panchanga:read. @return array<string,mixed> */
    public function dayRange(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/day-range', [], [], $body, $requestId);
    }

    /** Each period of `date` (today without one) at the place, with its start and end on the place's clock. POST /day-timings, scope panchanga:read. @return array<string,mixed> */
    public function dayTimings(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/day-timings', [], [], $body, $requestId);
    }

    /** The moments in `days` days from `from` when `graha` reaches `degree`, on the reader's clock. POST /degree-search, scope transit:read. @return array<string,mixed> */
    public function degreeSearch(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/degree-search', [], [], $body, $requestId);
    }

    /** POST /divisional-chart, scope charts:read. @return array<string,mixed> */
    public function divisionalChart(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/divisional-chart', [], [], $body, $requestId);
    }

    /** The next or previous eclipse, or every eclipse within a window, with its type, its greatest instant and its magnitudes. POST /eclipses, scope panchanga:read. @return array<string,mixed> */
    public function eclipses(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/eclipses', [], [], $body, $requestId);
    }

    /** Store one rating of a route, with optional text, for the key's account. POST /feedback, scope meta:read. @return array<string,mixed> */
    public function feedback(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/feedback', [], [], $body, $requestId);
    }

    /** The Lagna and the nine grahas in each of the finer vargas, by sign. POST /fine-vargas, scope charts:read. @return array<string,mixed> */
    public function fineVargas(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/fine-vargas', [], [], $body, $requestId);
    }

    /** The Ghatak table row for the natal Moon sign, and the favourable signs with their lords and days. POST /ghatak-favorable, scope charts:read. @return array<string,mixed> */
    public function ghatakFavorable(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/ghatak-favorable', [], [], $body, $requestId);
    }

    /** Each requested Lot's longitude and sign under the ruleset, reversed by sect where the ruleset says so. POST /hellenistic/lots/calculate, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticLotsCalculate(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/lots/calculate', [], [], $body, $requestId);
    }

    /** The profected sign and its lord, the lord of the year, for the year of life the target instant falls in. POST /hellenistic/profections/annual, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticProfectionsAnnual(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/profections/annual', [], [], $body, $requestId);
    }

    /** One profected sign and lord of the year per year of life, from `start_age` to `end_age`. POST /hellenistic/profections/timeline, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticProfectionsTimeline(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/profections/timeline', [], [], $body, $requestId);
    }

    /** Sect, lots, the annual profection and zodiacal releasing at `at` (each technique on request), on the whole-sign chart. POST /hellenistic/reading, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticReading(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/reading', [], [], $body, $requestId);
    }

    /** The birth's and the partner's whole-sign charts, sect and lots, side by side. POST /hellenistic/relationship, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticRelationship(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/relationship', [], [], $body, $requestId);
    }

    /** Each ruleset id the Hellenistic routes take, shipped, reserved or rejected. GET /hellenistic/rulesets, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticRulesets(?string $requestId = null): array
    {
        return $this->call('GET', '/hellenistic/rulesets', [], [], null, $requestId);
    }

    /** The chart's sect and the sect light. POST /hellenistic/sect, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticSect(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/sect', [], [], $body, $requestId);
    }

    /** The period at each level, down to `through_level`, that the target instant falls in, released from the Lot asked. POST /hellenistic/zodiacal-releasing/active, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticZodiacalReleasingActive(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/zodiacal-releasing/active', [], [], $body, $requestId);
    }

    /** The periods down to `through_level` from `start_days` to `end_days` after birth, released from the Lot asked, at most `max_periods` of them. POST /hellenistic/zodiacal-releasing/timeline, scope hellenistic:read. @return array<string,mixed> */
    public function hellenisticZodiacalReleasingTimeline(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/hellenistic/zodiacal-releasing/timeline', [], [], $body, $requestId);
    }

    /** The KP horary (prashna) chart for a number from the querent, cast for the moment and place asked. POST /horary, scope kp:read. @return array<string,mixed> */
    public function horary(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/horary', [], [], $body, $requestId);
    }

    /** POST /houses, scope charts:read. @return array<string,mixed> */
    public function houses(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/houses', [], [], $body, $requestId);
    }

    /** The Indu Lagna's sign and lord, with the Lagna's and the Moon's signs and the ninth signs it is counted from. POST /indu-lagna, scope charts:read. @return array<string,mixed> */
    public function induLagna(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/indu-lagna', [], [], $body, $requestId);
    }

    /** The Karakamsha and the twelfth from it, and the graha the Ishta devata is read from, by their ids. POST /ishta-devata, scope jaimini:read. @return array<string,mixed> */
    public function ishtaDevata(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/ishta-devata', [], [], $body, $requestId);
    }

    /** Each graha's Ishta and Kashta phala in virupas, from its exaltation and Chesta rays. POST /ishta-kashta, scope strength:read. @return array<string,mixed> */
    public function ishtaKashta(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/ishta-kashta', [], [], $body, $requestId);
    }

    /** The Varnada Lagna, each graha's pada and the Pranapada; the Pranapada is null when `birth_time_exact` is false. POST /jaimini-points, scope jaimini:read. @return array<string,mixed> */
    public function jaiminiPoints(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/jaimini-points', [], [], $body, $requestId);
    }

    /** `present`, the rule it was read by, the direction, and Rahu's and Ketu's signs. POST /kaal-sarp, scope yoga:read. @return array<string,mixed> */
    public function kaalSarp(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kaal-sarp', [], [], $body, $requestId);
    }

    /** The chakra's places and the grahas in each on `date`, against the birth chart. POST /kalanala, scope charts:read. @return array<string,mixed> */
    public function kalanala(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kalanala', [], [], $body, $requestId);
    }

    /** The Krishnamurti Paddhati chart of a birth: the cusps and planets with their star and sub lords. POST /kp, scope kp:read. @return array<string,mixed> */
    public function kp(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kp', [], [], $body, $requestId);
    }

    /** The KP Vimshottari periods of a birth, from the Moon's position in the KP frame. POST /kp-dasha, scope kp:read. @return array<string,mixed> */
    public function kpDasha(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kp-dasha', [], [], $body, $requestId);
    }

    /** The ruling planets at the moment (now without one), by their ids. POST /kp-moment, scope kp:read. @return array<string,mixed> */
    public function kpMoment(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kp-moment', [], [], $body, $requestId);
    }

    /** The houses Rahu and Ketu signify by KP rules: their own placement, their star lord, their sign lord and the planets they conjoin or are aspected by. POST /kp-node-signification, scope kp:read. @return array<string,mixed> */
    public function kpNodeSignification(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kp-node-signification', [], [], $body, $requestId);
    }

    /** For each sidereal longitude, its sign lord, star lord, sub lord and sub-sub lord. POST /kp-position, scope kp:read. @return array<string,mixed> */
    public function kpPosition(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kp-position', [], [], $body, $requestId);
    }

    /** Each requested body's sidereal longitude at one instant with its KP sign, star, sub and sub-sub lords. POST /kp-transit, scope kp:read. @return array<string,mixed> */
    public function kpTransit(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/kp-transit', [], [], $body, $requestId);
    }

    /** The Lal Kitab chart (houses and planets). POST /lalkitab/chart, scope lalkitab:read. @return array<string,mixed> */
    public function lalkitabChart(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/lalkitab/chart', [], [], $body, $requestId);
    }

    /** A Lal Kitab chart from each of the nine planets placed by house. POST /lalkitab/chart-by-houses, scope lalkitab:read. @return array<string,mixed> */
    public function lalkitabChartByHouses(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/lalkitab/chart-by-houses', [], [], $body, $requestId);
    }

    /** The Lal Kitab year chart (varshphal) for the year of life running on `at` (35-year cycle; Saturn at year 1). POST /lalkitab/varshphal, scope lalkitab:read. @return array<string,mixed> */
    public function lalkitabVarshphal(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/lalkitab/varshphal', [], [], $body, $requestId);
    }

    /** Place suggestions as the user types, proxied to the private Location service. GET /location/autocomplete, scope location:read. @return array<string,mixed> */
    public function locationAutocomplete(mixed $q, mixed $limit = null, mixed $country = null, ?string $requestId = null): array
    {
        return $this->call('GET', '/location/autocomplete', [], ['q' => $q, 'limit' => $limit, 'country' => $country], null, $requestId);
    }

    /** The place an earlier answer's `id` names (`geonames:<digits>`, or the bare digits), proxied to the private Location service. GET /location/places, scope location:read. @return array<string,mixed> */
    public function locationPlaces(mixed $placeId, ?string $requestId = null): array
    {
        return $this->call('GET', '/location/places', [], ['place_id' => $placeId], null, $requestId);
    }

    /** Coordinate to the nearest settlements, proxied to the private Location service; `distanceMeters` is to each settlement's centre, not to a street address. GET /location/reverse, scope location:read. @return array<string,mixed> */
    public function locationReverse(mixed $latitude, mixed $longitude, mixed $limit = null, mixed $radiusM = null, ?string $requestId = null): array
    {
        return $this->call('GET', '/location/reverse', [], ['latitude' => $latitude, 'longitude' => $longitude, 'limit' => $limit, 'radius_m' => $radiusM], null, $requestId);
    }

    /** Forward place search, proxied to the private Location service. GET /location/search, scope location:read. @return array<string,mixed> */
    public function locationSearch(mixed $q, mixed $limit = null, mixed $country = null, ?string $requestId = null): array
    {
        return $this->call('GET', '/location/search', [], ['q' => $q, 'limit' => $limit, 'country' => $country], null, $requestId);
    }

    /** Coordinate to IANA zone, proxied to the private Location service. GET /location/timezone, scope location:read. @return array<string,mixed> */
    public function locationTimezone(mixed $latitude, mixed $longitude, ?string $requestId = null): array
    {
        return $this->call('GET', '/location/timezone', [], ['latitude' => $latitude, 'longitude' => $longitude], null, $requestId);
    }

    /** Each pair of grahas' relation, by their ids. POST /maitri-table, scope charts:read. @return array<string,mixed> */
    public function maitriTable(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/maitri-table', [], [], $body, $requestId);
    }

    /** Whether Mars forms Mangal dosha in one chart, and the cancellation rules the chosen profile applies. POST /manglik, scope compatibility:read. @return array<string,mixed> */
    public function manglik(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/manglik', [], [], $body, $requestId);
    }

    /** POST /moon-phases, scope panchanga:read. @return array<string,mixed> */
    public function moonPhases(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/moon-phases', [], [], $body, $requestId);
    }

    /** The Koota facts that two Moon signs alone give. POST /moon-sign-matching, scope compatibility:read. @return array<string,mixed> */
    public function moonSignMatching(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/moon-sign-matching', [], [], $body, $requestId);
    }

    /** Rahu kalam, yamaganda, gulika kalam, abhijit, brahma, vijaya and nishita kala for the civil day of the instant at the place. POST /muhurta, scope muhurta:read. @return array<string,mixed> */
    public function muhurta(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/muhurta', [], [], $body, $requestId);
    }

    /** The dates in the next `days` days on which `act` is classically allowed at the place. POST /muhurta-act-dates, scope muhurta:read. @return array<string,mixed> */
    public function muhurtaActDates(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/muhurta-act-dates', [], [], $body, $requestId);
    }

    /** The dates and windows for `activity` from `from`, checked against the people the occasion names (bride and groom, householder, traveller or child). POST /muhurta-dates, scope muhurta:read. @return array<string,mixed> */
    public function muhurtaDates(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/muhurta-dates', [], [], $body, $requestId);
    }

    /** Each occurrence of the named muhurta from the instant onward, within the window, at the place. POST /muhurta-search, scope muhurta:read. @return array<string,mixed> */
    public function muhurtaSearch(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/muhurta-search', [], [], $body, $requestId);
    }

    /** The chart's grahas by nakshatra, by their ids. POST /nakshatra-matrix, scope charts:read. @return array<string,mixed> */
    public function nakshatraMatrix(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/nakshatra-matrix', [], [], $body, $requestId);
    }

    /** The Koota facts that the nakshatra padas of two names' first sounds give. POST /name-matching, scope compatibility:read. @return array<string,mixed> */
    public function nameMatching(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/name-matching', [], [], $body, $requestId);
    }

    /** Exactly one of: the one sound it opens with, the sounds the table leaves open, or none. POST /name-read, scope compatibility:read. @return array<string,mixed> */
    public function nameRead(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/name-read', [], [], $body, $requestId);
    }

    /** The name sounds of the avakahada table, each with its nakshatra pada and sign. POST /name-sounds, scope compatibility:read. @return array<string,mixed> */
    public function nameSounds(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/name-sounds', [], [], $body, $requestId);
    }

    /** The nine taras counted from the Moon's nakshatra, with the nakshatras in each, by their ids. POST /navatara, scope charts:read. @return array<string,mixed> */
    public function navatara(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/navatara', [], [], $body, $requestId);
    }

    /** From `from` (today without one): the coming phases and the next eclipse visible at the place. POST /next-sky-events, scope panchanga:read. @return array<string,mixed> */
    public function nextSkyEvents(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/next-sky-events', [], [], $body, $requestId);
    }

    /** Numerology compatibility facts of two people. POST /numerology/compatibility, scope numerology:read. @return array<string,mixed> */
    public function numerologyCompatibility(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/numerology/compatibility', [], [], $body, $requestId);
    }

    /** Core numbers (Chaldean by default, or Pythagorean). POST /numerology/core, scope numerology:read. @return array<string,mixed> */
    public function numerologyCore(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/numerology/core', [], [], $body, $requestId);
    }

    /** Personal year, month and day cycles. POST /numerology/cycles, scope numerology:read. @return array<string,mixed> */
    public function numerologyCycles(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/numerology/cycles', [], [], $body, $requestId);
    }

    /** The number of a mobile, vehicle or house number. POST /numerology/everyday, scope numerology:read. @return array<string,mixed> */
    public function numerologyEveryday(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/numerology/everyday', [], [], $body, $requestId);
    }

    /** Numbers of other spellings of a name. POST /numerology/spellings, scope numerology:read. @return array<string,mixed> */
    public function numerologySpellings(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/numerology/spellings', [], [], $body, $requestId);
    }

    /** One further topic's numbers, by id: birth_chart (Chaldean); life_stages, essence, name_in_depth or karmic_numbers (Pythagorean). POST /numerology/topic, scope numerology:read. @return array<string,mixed> */
    public function numerologyTopic(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/numerology/topic', [], [], $body, $requestId);
    }

    /** Each check's convention, whether it is present and, for the Pitra dosha, its level. POST /other-afflictions, scope yoga:read. @return array<string,mixed> */
    public function otherAfflictions(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/other-afflictions', [], [], $body, $requestId);
    }

    /** Tithi, vara, nakshatra, yoga and karana at one UTC instant. POST /panchanga, scope panchanga:read. @return array<string,mixed> */
    public function panchanga(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/panchanga', [], [], $body, $requestId);
    }

    /** The current tithi, vara, nakshatra, yoga and karana at the instant, and each change of them within the window, at the place. POST /panchanga-transitions, scope panchanga:read. @return array<string,mixed> */
    public function panchangaTransitions(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/panchanga-transitions', [], [], $body, $requestId);
    }

    /** The sign ingresses, retrograde and direct stations and conjunctions of one body within the window after the instant. POST /planetary-events, scope transit:read. @return array<string,mixed> */
    public function planetaryEvents(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/planetary-events', [], [], $body, $requestId);
    }

    /** Sidereal (True Lahiri) ecliptic longitudes at one UTC instant, for the requested bodies or a default nine. POST /planetary-positions, scope charts:read. @return array<string,mixed> */
    public function planetaryPositions(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/planetary-positions', [], [], $body, $requestId);
    }

    /** The chart cast at `asked_at` at the place, and for the question's kind each verse's conditions, formed or not; never added up into a verdict. POST /prashna, scope charts:read. @return array<string,mixed> */
    public function prashna(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/prashna', [], [], $body, $requestId);
    }

    /** The day in each regional calendar at the moment (now without one). POST /regional-calendars, scope panchanga:read. @return array<string,mixed> */
    public function regionalCalendars(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/regional-calendars', [], [], $body, $requestId);
    }

    /** The next occurrence of each requested event kind after the instant, at the place, within the search window; an event that does not occur in the window says why. POST /rise-set, scope panchanga:read. @return array<string,mixed> */
    public function riseSet(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/rise-set', [], [], $body, $requestId);
    }

    /** Whether Saturn, at the instant asked, is in sade sati from the natal Moon: the phase, the natal Moon sign and Saturn's house from the Moon. POST /sade-sati, scope transit:read. @return array<string,mixed> */
    public function sadeSati(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/sade-sati', [], [], $body, $requestId);
    }

    /** The Sarvatobhadra chakra rulesets. GET /sarvatobhadra/rulesets, scope sarvatobhadra:read. @return array<string,mixed> */
    public function sarvatobhadraRulesets(?string $requestId = null): array
    {
        return $this->call('GET', '/sarvatobhadra/rulesets', [], [], null, $requestId);
    }

    /** Saturn's house from the natal Moon at the instant asked, and whether that is ashtama, kantaka or ardhashtama shani. POST /saturn-transits, scope transit:read. @return array<string,mixed> */
    public function saturnTransits(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/saturn-transits', [], [], $body, $requestId);
    }

    /** POST /shadbala, scope strength:read. @return array<string,mixed> */
    public function shadbala(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/shadbala', [], [], $body, $requestId);
    }

    /** The Sun's sidereal sign as the solar month, the sankrantis within the window, the ayana and the ritu. POST /solar-calendar, scope panchanga:read. @return array<string,mixed> */
    public function solarCalendar(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/solar-calendar', [], [], $body, $requestId);
    }

    /** The calling key's prefix, plan, daily and monthly quotas, per-minute rate and burst. GET /status, scope meta:read. @return array<string,mixed> */
    public function status(?string $requestId = null): array
    {
        return $this->call('GET', '/status', [], [], null, $requestId);
    }

    /** The running Tajika month and day: each with its starts and ends on the birthplace's clock. POST /tajika-month-day, scope charts:read. @return array<string,mixed> */
    public function tajikaMonthDay(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/tajika-month-day', [], [], $body, $requestId);
    }

    /** The cards of a birth date, by name. POST /tarot/birth-cards, scope tarot:read. @return array<string,mixed> */
    public function tarotBirthCards(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/tarot/birth-cards', [], [], $body, $requestId);
    }

    /** The 78 cards: ids and names. GET /tarot/cards, scope tarot:read. @return array<string,mixed> */
    public function tarotCards(mixed $lang = null, ?string $requestId = null): array
    {
        return $this->call('GET', '/tarot/cards', [], ['lang' => $lang], null, $requestId);
    }

    /** One card: its id and name. GET /tarot/cards/{card_id}, scope tarot:read. @return array<string,mixed> */
    public function tarotCardsCardId(string $cardId, mixed $lang = null, ?string $requestId = null): array
    {
        return $this->call('GET', '/tarot/cards/{card_id}', ['card_id' => $cardId], ['lang' => $lang], null, $requestId);
    }

    /** One card for a date (today, UTC, when none is sent), fixed by the date and, when sent, the developer's seed: the same date and seed give the same card to anyone. POST /tarot/daily, scope tarot:read. @return array<string,mixed> */
    public function tarotDaily(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/tarot/daily', [], [], $body, $requestId);
    }

    /** A spread drawn at random: each position's card id and name, and whether it lies reversed. POST /tarot/draw, scope tarot:read. @return array<string,mixed> */
    public function tarotDraw(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/tarot/draw', [], [], $body, $requestId);
    }

    /** count cards dealt from the 78 in order, each with whether it lies reversed. POST /tarot/shuffle, scope tarot:read. @return array<string,mixed> */
    public function tarotShuffle(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/tarot/shuffle', [], [], $body, $requestId);
    }

    /** The spreads: ids, and positions by number and key. GET /tarot/spreads, scope tarot:read. @return array<string,mixed> */
    public function tarotSpreads(mixed $lang = null, ?string $requestId = null): array
    {
        return $this->call('GET', '/tarot/spreads', [], ['lang' => $lang], null, $requestId);
    }

    /** The week's card for each sign, by name. GET /tarot/week-cards, scope tarot:read. @return array<string,mixed> */
    public function tarotWeekCards(mixed $date = null, mixed $lang = null, ?string $requestId = null): array
    {
        return $this->call('GET', '/tarot/week-cards', [], ['date' => $date, 'lang' => $lang], null, $requestId);
    }

    /** Each of the ten Poruthams for the bride and the groom, from their Moon nakshatras. POST /ten-poruthams, scope compatibility:read. @return array<string,mixed> */
    public function tenPoruthams(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/ten-poruthams', [], [], $body, $requestId);
    }

    /** The day the thousandth Moon since birth is reached, on the place's clock. POST /thousand-moons, scope panchanga:read. @return array<string,mixed> */
    public function thousandMoons(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/thousand-moons', [], [], $body, $requestId);
    }

    /** The moment the Sun and Moon return to the birth tithi in `target_year` (the year running now without one), and its chart. POST /tithi-pravesha, scope charts:read. @return array<string,mixed> */
    public function tithiPravesha(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/tithi-pravesha', [], [], $body, $requestId);
    }

    /** The transiting planets at one instant, each with the house it occupies counted from the natal reference (the Moon by default) and its vedha. POST /transit, scope transit:read. @return array<string,mixed> */
    public function transit(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/transit', [], [], $body, $requestId);
    }

    /** Each change from `start` for `days` days, on the reader's clock, against the birth chart. POST /transit-calendar, scope transit:read. @return array<string,mixed> */
    public function transitCalendar(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/transit-calendar', [], [], $body, $requestId);
    }

    /** The events of one planet's transit within a window, each with the sign entered, its house from the natal reference and the vedha that obstructs it. POST /transit-events, scope transit:read. @return array<string,mixed> */
    public function transitEvents(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/transit-events', [], [], $body, $requestId);
    }

    /** Gulika's and Mandi's longitudes and signs, and whether the birth is by day. POST /upagraha, scope charts:read. @return array<string,mixed> */
    public function upagraha(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/upagraha', [], [], $body, $requestId);
    }

    /** The solar return of `target_year` (the year running now without one): its chart, Muntha and year lord; `matter_house` asks one life area. POST /varshaphala, scope charts:read. @return array<string,mixed> */
    public function varshaphala(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/varshaphala', [], [], $body, $requestId);
    }

    /** The Vastu marma rulesets. GET /vastu/marma/rulesets, scope vastu:read. @return array<string,mixed> */
    public function vastuMarmaRulesets(?string $requestId = null): array
    {
        return $this->call('GET', '/vastu/marma/rulesets', [], [], null, $requestId);
    }

    /** The Vastu rulesets. GET /vastu/rulesets, scope vastu:read. @return array<string,mixed> */
    public function vastuRulesets(?string $requestId = null): array
    {
        return $this->call('GET', '/vastu/rulesets', [], [], null, $requestId);
    }

    /** Each graha's strength out of 20 in each scheme; `notes` are codes. POST /vimsopaka, scope strength:read. @return array<string,mixed> */
    public function vimsopaka(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/vimsopaka', [], [], $body, $requestId);
    }

    /** The six special nakshatras from the birth star with the grahas in each at noon on `date`, and the birth grahas in a pushkara degree. POST /vital-stars, scope charts:read. @return array<string,mixed> */
    public function vitalStars(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/vital-stars', [], [], $body, $requestId);
    }

    /** The midpoint composite chart (Townley) and its aspects. POST /western/composite, scope western:read. @return array<string,mixed> */
    public function westernComposite(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/composite', [], [], $body, $requestId);
    }

    /** The chart of the midpoint in time and place (Davison) and its aspects. POST /western/davison, scope western:read. @return array<string,mixed> */
    public function westernDavison(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/davison', [], [], $body, $requestId);
    }

    /** The Moon, Sun, Mercury, Venus and Mars across the birth chart on one local date. POST /western/day, scope western:read. @return array<string,mixed> */
    public function westernDay(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/day', [], [], $body, $requestId);
    }

    /** The windows in `days` days from `start` that the electional rules mark for the matter. POST /western/good-days, scope western:read. @return array<string,mixed> */
    public function westernGoodDays(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/good-days', [], [], $body, $requestId);
    }

    /** The horary chart for the moment and place, with the significators of the topic. POST /western/horary, scope western:read. @return array<string,mixed> */
    public function westernHorary(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/horary', [], [], $body, $requestId);
    }

    /** The return chart of the Moon to its natal longitude after `from`, compared with the birth chart. POST /western/lunar-return, scope western:read. @return array<string,mixed> */
    public function westernLunarReturn(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/lunar-return', [], [], $body, $requestId);
    }

    /** The Moon's phase, sign, void-of-course and next phases at the instant. POST /western/moon, scope western:read. @return array<string,mixed> */
    public function westernMoon(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/moon', [], [], $body, $requestId);
    }

    /** Planets, houses, angles, aspects, dignities and patterns of the birth chart, in the modern or the traditional layer. POST /western/natal, scope western:read. @return array<string,mixed> */
    public function westernNatal(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/natal', [], [], $body, $requestId);
    }

    /** The windows of the span that starts at `start`, across the birth chart. POST /western/periods, scope western:read. @return array<string,mixed> */
    public function westernPeriods(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/periods', [], [], $body, $requestId);
    }

    /** The secondary progressed chart (Leo) for `target_date` and its aspects to the birth chart. POST /western/progressed, scope western:read. @return array<string,mixed> */
    public function westernProgressed(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/progressed', [], [], $body, $requestId);
    }

    /** The birth chart, or a solar or lunar return, in the sidereal zodiac (Fagan-Bradley); `chart` picks `natal` (the default), `solar_return` (with `year`) or `lunar_return` (with `from` and `from_timezone`). POST /western/sidereal, scope western:read. @return array<string,mixed> */
    public function westernSidereal(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/sidereal', [], [], $body, $requestId);
    }

    /** Each sign's element, modality and traditional ruler, and the angle between the two signs (the same sign, sextile, square, trine, opposition or disjunct), in the tropical zodiac. POST /western/sign-pair, scope western:read. @return array<string,mixed> */
    public function westernSignPair(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/sign-pair', [], [], $body, $requestId);
    }

    /** The planets' signs and motion at the instant. POST /western/sky-now, scope western:read. @return array<string,mixed> */
    public function westernSkyNow(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/sky-now', [], [], $body, $requestId);
    }

    /** The year from `start`: the eclipses and retrograde periods, placed in the birth chart's houses. POST /western/sky-year, scope western:read. @return array<string,mixed> */
    public function westernSkyYear(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/sky-year', [], [], $body, $requestId);
    }

    /** The return chart (Morin) of the Sun to its natal longitude in `year`, compared with the birth chart. POST /western/solar-return, scope western:read. @return array<string,mixed> */
    public function westernSolarReturn(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/solar-return', [], [], $body, $requestId);
    }

    /** The tropical sign the Sun stands in at `datetime_utc`, with the sign's element, modality and traditional ruler, the Sun's longitude, and the exact UTC instants of the Sun's ingress into this sign and into the next one (for a birth on a cusp day). POST /western/sun-sign, scope western:read. @return array<string,mixed> */
    public function westernSunSign(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/sun-sign', [], [], $body, $requestId);
    }

    /** Each chart's aspects to the other (Leo's aspects and orbs) and each one's bodies in the other's houses. POST /western/synastry, scope western:read. @return array<string,mixed> */
    public function westernSynastry(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/synastry', [], [], $body, $requestId);
    }

    /** The transit windows of 1 to 400 days from `start` to `end` across the birth chart. POST /western/transits, scope western:read. @return array<string,mixed> */
    public function westernTransits(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/western/transits', [], [], $body, $requestId);
    }

    /** The yogas the engine evaluates for a birth chart. POST /yogas, scope yoga:read. @return array<string,mixed> */
    public function yogas(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/yogas', [], [], $body, $requestId);
    }

    /** The eight Yoginis' Mahadashas from birth: Yogini, lord, years, start and end, and the balance at birth. POST /yogini-dasha, scope dasha:read. @return array<string,mixed> */
    public function yoginiDasha(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/yogini-dasha', [], [], $body, $requestId);
    }
}
