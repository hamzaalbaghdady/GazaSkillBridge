<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SkillsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $baseUrl = 'https://ec.europa.eu/esco/api/search';
        $limit = 100;
        $offset = 0;
        $lang = 'en';
        do {
            $response = Http::get($baseUrl, [
                'type' => 'skill',
                'language' => $lang,
                'text' => '', // empty = all skills
                'limit' => $limit, 'offset' => $offset, ]);

            if (!$response->successful()) {
                Log::error('ESCO request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'offset' => $offset, ]);
                throw new \RuntimeException("ESCO request failed with status {$response->status()}");
            }

            $data = $response->json();
            foreach ($data['results'] ?? [] as $skill) {
                Skill::updateOrCreate(
                    [
                    'id' => $skill['id']],
                    [ 'name' => $skill['preferredLabel']['en'] ?? '']
                );
            } $offset += $limit;
        } while (!empty($data['results']));
    }
}
