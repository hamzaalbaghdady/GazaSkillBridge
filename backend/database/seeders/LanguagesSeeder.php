<?php

// database/seeders/LanguagesSeeder.php (API Version)

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class LanguagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🗣️ Seeding languages...');

        // Clear existing data
        DB::table('languages')->truncate();

        // Try multiple reliable sources
        $languages = $this->fetchFromAPI() ?? $this->getComprehensiveLanguages();

        // Insert in batches
        $chunks = array_chunk($languages, 50);
        $totalInserted = 0;

        foreach ($chunks as $chunk) {
            DB::table('languages')->insert($chunk);
            $totalInserted += count($chunk);
        }

        $this->command->info("✅ {$totalInserted} languages seeded successfully!");
    }

    private function fetchFromAPI(): ?array
    {
        try {
            // Try a different API endpoint
            $response = Http::timeout(10)->get('https://restcountries.com/v3.1/all?fields=languages');

            if ($response->successful()) {
                $countries = $response->json();
                $languages = [];
                $now = now();

                foreach ($countries as $country) {
                    if (isset($country['languages'])) {
                        foreach ($country['languages'] as $code => $name) {
                            // Use 3-letter code or create from 2-letter
                            $iso3 = strlen($code) === 2 ? $this->getIso3FromIso2($code) : $code;

                            // Avoid duplicates
                            $key = $iso3 ?: $code;
                            if (!isset($languages[$key])) {
                                $languages[$key] = [
                                    'name' => $name,
                                    'native_name' => $name,
                                    'code' => $iso3 ?: substr($code, 0, 3),
                                    'iso2' => strlen($code) === 2 ? $code : null,
                                    'direction' => $this->getDirection($code),
                                    'is_active' => true,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ];
                            }
                        }
                    }
                }

                return array_values($languages);
            }
        } catch (\Exception $e) {
            $this->command->warn("API fetch failed: {$e->getMessage()}");
        }

        return null;
    }

    private function getComprehensiveLanguages(): array
    {
        $now = now();

        return [
 ['name' => 'English', 'native_name' => 'English', 'code' => 'eng', 'iso2' => 'en', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Spanish', 'native_name' => 'Español', 'code' => 'spa', 'iso2' => 'es', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'French', 'native_name' => 'Français', 'code' => 'fra', 'iso2' => 'fr', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'German', 'native_name' => 'Deutsch', 'code' => 'deu', 'iso2' => 'de', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Chinese (Mandarin)', 'native_name' => '中文', 'code' => 'zho', 'iso2' => 'zh', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Arabic', 'native_name' => 'العربية', 'code' => 'ara', 'iso2' => 'ar', 'direction' => 'rtl', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Portuguese', 'native_name' => 'Português', 'code' => 'por', 'iso2' => 'pt', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Russian', 'native_name' => 'Русский', 'code' => 'rus', 'iso2' => 'ru', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Japanese', 'native_name' => '日本語', 'code' => 'jpn', 'iso2' => 'ja', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Hindi', 'native_name' => 'हिन्दी', 'code' => 'hin', 'iso2' => 'hi', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Italian', 'native_name' => 'Italiano', 'code' => 'ita', 'iso2' => 'it', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Korean', 'native_name' => '한국어', 'code' => 'kor', 'iso2' => 'ko', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Turkish', 'native_name' => 'Türkçe', 'code' => 'tur', 'iso2' => 'tr', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dutch', 'native_name' => 'Nederlands', 'code' => 'nld', 'iso2' => 'nl', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Polish', 'native_name' => 'Polski', 'code' => 'pol', 'iso2' => 'pl', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Vietnamese', 'native_name' => 'Tiếng Việt', 'code' => 'vie', 'iso2' => 'vi', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Thai', 'native_name' => 'ไทย', 'code' => 'tha', 'iso2' => 'th', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Indonesian', 'native_name' => 'Bahasa Indonesia', 'code' => 'ind', 'iso2' => 'id', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Persian (Farsi)', 'native_name' => 'فارسی', 'code' => 'fas', 'iso2' => 'fa', 'direction' => 'rtl', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Hebrew', 'native_name' => 'עברית', 'code' => 'heb', 'iso2' => 'he', 'direction' => 'rtl', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Swedish', 'native_name' => 'Svenska', 'code' => 'swe', 'iso2' => 'sv', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Danish', 'native_name' => 'Dansk', 'code' => 'dan', 'iso2' => 'da', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Norwegian', 'native_name' => 'Norsk', 'code' => 'nor', 'iso2' => 'no', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Finnish', 'native_name' => 'Suomi', 'code' => 'fin', 'iso2' => 'fi', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Greek', 'native_name' => 'Ελληνικά', 'code' => 'ell', 'iso2' => 'el', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Czech', 'native_name' => 'Čeština', 'code' => 'ces', 'iso2' => 'cs', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Romanian', 'native_name' => 'Română', 'code' => 'ron', 'iso2' => 'ro', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Hungarian', 'native_name' => 'Magyar', 'code' => 'hun', 'iso2' => 'hu', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Ukrainian', 'native_name' => 'Українська', 'code' => 'ukr', 'iso2' => 'uk', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Bengali', 'native_name' => 'বাংলা', 'code' => 'ben', 'iso2' => 'bn', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Urdu', 'native_name' => 'اردو', 'code' => 'urd', 'iso2' => 'ur', 'direction' => 'rtl', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Tamil', 'native_name' => 'தமிழ்', 'code' => 'tam', 'iso2' => 'ta', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Telugu', 'native_name' => 'తెలుగు', 'code' => 'tel', 'iso2' => 'te', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Marathi', 'native_name' => 'मराठी', 'code' => 'mar', 'iso2' => 'mr', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Malayalam', 'native_name' => 'മലയാളം', 'code' => 'mal', 'iso2' => 'ml', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Kannada', 'native_name' => 'ಕನ್ನಡ', 'code' => 'kan', 'iso2' => 'kn', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Gujarati', 'native_name' => 'ગુજરાતી', 'code' => 'guj', 'iso2' => 'gu', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Punjabi', 'native_name' => 'ਪੰਜਾਬੀ', 'code' => 'pan', 'iso2' => 'pa', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Malay', 'native_name' => 'Bahasa Melayu', 'code' => 'msa', 'iso2' => 'ms', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Swahili', 'native_name' => 'Kiswahili', 'code' => 'swa', 'iso2' => 'sw', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Hausa', 'native_name' => 'Hausa', 'code' => 'hau', 'iso2' => 'ha', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Yoruba', 'native_name' => 'Yorùbá', 'code' => 'yor', 'iso2' => 'yo', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Igbo', 'native_name' => 'Igbo', 'code' => 'ibo', 'iso2' => 'ig', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Filipino', 'native_name' => 'Filipino', 'code' => 'fil', 'iso2' => 'tl', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Burmese', 'native_name' => 'မြန်မာစာ', 'code' => 'mya', 'iso2' => 'my', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Khmer', 'native_name' => 'ភាសាខ្មែរ', 'code' => 'khm', 'iso2' => 'km', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Lao', 'native_name' => 'ພາສາລາວ', 'code' => 'lao', 'iso2' => 'lo', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sinhala', 'native_name' => 'සිංහල', 'code' => 'sin', 'iso2' => 'si', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Amharic', 'native_name' => 'አማርኛ', 'code' => 'amh', 'iso2' => 'am', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Somali', 'native_name' => 'Soomaali', 'code' => 'som', 'iso2' => 'so', 'direction' => 'ltr', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ];
    }

    private function getIso3FromIso2(string $iso2): ?string
    {
        $map = [
            'en' => 'eng', 'es' => 'spa', 'fr' => 'fra', 'de' => 'deu', 'zh' => 'zho',
            'ar' => 'ara', 'pt' => 'por', 'ru' => 'rus', 'ja' => 'jpn', 'hi' => 'hin',
            'it' => 'ita', 'ko' => 'kor', 'tr' => 'tur', 'nl' => 'nld', 'pl' => 'pol',
            'vi' => 'vie', 'th' => 'tha', 'id' => 'ind', 'fa' => 'fas', 'he' => 'heb',
        ];

        return $map[$iso2] ?? null;
    }

    private function getDirection(string $code): string
    {
        $rtlLanguages = ['ar', 'fa', 'he', 'ur', 'ps', 'sd', 'ku'];
        return in_array($code, $rtlLanguages) ? 'rtl' : 'ltr';
    }
}
