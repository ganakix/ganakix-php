<?php

// GENERATED from the Ganakix OpenAPI file, openapi.public.v1.json
// (API 0.5.0, spec 800f3d304920136e). Do not edit by hand: it is regenerated when the API changes.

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

    /** POST /birth-chart, scope charts:read. @return array<string,mixed> */
    public function birthChart(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/birth-chart', [], [], $body, $requestId);
    }

    /** POST /dasha, scope dasha:read. @return array<string,mixed> */
    public function dasha(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/dasha', [], [], $body, $requestId);
    }

    /** POST /divisional-chart, scope charts:read. @return array<string,mixed> */
    public function divisionalChart(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/divisional-chart', [], [], $body, $requestId);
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

    /** POST /houses, scope charts:read. @return array<string,mixed> */
    public function houses(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/houses', [], [], $body, $requestId);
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

    /** POST /moon-phases, scope panchanga:read. @return array<string,mixed> */
    public function moonPhases(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/moon-phases', [], [], $body, $requestId);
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

    /** Tithi, vara, nakshatra, yoga and karana at one UTC instant. POST /panchanga, scope panchanga:read. @return array<string,mixed> */
    public function panchanga(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/panchanga', [], [], $body, $requestId);
    }

    /** Sidereal (True Lahiri) ecliptic longitudes at one UTC instant, for the requested bodies or a default nine. POST /planetary-positions, scope charts:read. @return array<string,mixed> */
    public function planetaryPositions(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/planetary-positions', [], [], $body, $requestId);
    }

    /** POST /shadbala, scope strength:read. @return array<string,mixed> */
    public function shadbala(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/shadbala', [], [], $body, $requestId);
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

    /** A spread drawn at random: each position's card id and name, and whether it lies reversed. POST /tarot/draw, scope tarot:read. @return array<string,mixed> */
    public function tarotDraw(array $body, ?string $requestId = null): array
    {
        return $this->call('POST', '/tarot/draw', [], [], $body, $requestId);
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
}
