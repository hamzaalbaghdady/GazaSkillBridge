<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class CountriesSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('countries')->truncate();

        // Fetch from REST Countries API with only needed fields
        $response = Http::retry(3, 100)->get(
            'https://restcountries.com/v3.1/all?fields=name,cca2,cca3,idd,currencies,latlng,timezones'
        );

        if (!$response->successful()) {
            $this->command->error('Failed to fetch countries data. Using fallback...');
            $this->seedFromLocalData();
            return;
        }

        $countries = $response->json();
        $batch = [];

        foreach ($countries as $country) {
            // Extract currency data
            $currencyData = $country['currencies'] ?? null;
            [$currency, $symbol] = $this->extractCurrency($currencyData);

            // Prepare timezones (store as JSON array)
            $timezones = $country['timezones'] ?? [];

            $batch[] = [
                'name' => $country['name']['common'] ?? 'Unknown',
                'iso2' => $country['cca2'] ?? '',
                'iso3' => $country['cca3'] ?? '',
                'phone_code' => $this->extractPhoneCode($country['idd'] ?? []),
                'currency' => $currency,
                'currency_symbol' => $symbol,
                'timezones' => !empty($timezones) ? json_encode($timezones) : null,
                'latitude' => $country['latlng'][0] ?? null,
                'longitude' => $country['latlng'][1] ?? null,
                'is_active' => $this->isActiveCountry($country['cca2'] ?? ''),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert in batches for performance
            if (count($batch) >= 50) {
                DB::table('countries')->insert($batch);
                $batch = [];
            }
        }

        // Insert remaining
        if (!empty($batch)) {
            DB::table('countries')->insert($batch);
        }

        $this->command->info(sprintf('✅ %d countries seeded successfully!', count($countries)));

        // Cache popular countries for faster access
        $this->cachePopularCountries();
    }

    private function extractCurrency(?array $currencyData): array
    {
        if (empty($currencyData)) {
            return [null, null];
        }

        $currencyCode = array_key_first($currencyData);
        $currency = $currencyData[$currencyCode]['name'] ?? null;
        $symbol = $currencyData[$currencyCode]['symbol'] ?? null;

        return [$currency, $symbol];
    }

    private function extractPhoneCode(array $idd): string
    {
        $root = $idd['root'] ?? '';
        $suffixes = $idd['suffixes'] ?? [];

        if (empty($suffixes)) {
            return $root;
        }

        // Use first suffix for simplicity
        return $root . ($suffixes[0] ?? '');
    }

    private function isActiveCountry(string $iso2): bool
    {
        // Optionally disable certain countries
        $inactiveCountries = [
            'AQ', // Antarctica
            'UM', // US Minor Outlying Islands
            'EH', // Western Sahara (disputed)
        ];

        return !in_array($iso2, $inactiveCountries);
    }

    private function cachePopularCountries(): void
    {
        $popularCountryCodes = ['US', 'GB', 'CA', 'AU', 'IN', 'DE', 'FR', 'BR', 'NG', 'KE'];

        $popularCountries = DB::table('countries')
            ->whereIn('iso2', $popularCountryCodes)
            ->where('is_active', true)
            ->orderByRaw('FIELD(iso2, ?)', [implode(',', $popularCountryCodes)])
            ->get();

        Cache::put('countries.popular', $popularCountries, now()->addWeek());
    }

    private function seedFromLocalData(): void
    {
        // Fallback to local JSON if API fails
        $countries = json_decode(
            file_get_contents(database_path('seeders/data/countries_minimal.json')),
            true
        );

        DB::table('countries')->insert($countries);
        $this->command->info('✅ Countries seeded from local data.');
    }
}
