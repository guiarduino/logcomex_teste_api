<?php

namespace App\Console\Commands;

use App\Models\Pokemon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportPokemons extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-pokemons';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = Http::get('https://pokeapi.co/api/v2/pokemon?limit=256');

        if (!$response->successful()) {
            $this->error('Erro ao acessar API');
            return;
        }

        $pokemons = $response->json()['results'];

        foreach ($pokemons as $key => $pokemon) {
            $pokemonDetailsResponse = Http::get($pokemon['url']);

            if (! $pokemonDetailsResponse->successful()) {
                $this->error("Erro ao acessar detalhes de {$pokemon['name']}");
                continue;
            }

            $details = $pokemonDetailsResponse->json();

            // Altura vem em decímetros -> converter para centímetros (1 dm = 10 cm)
            $heightCm = isset($details['height']) ? $details['height'] * 10 : null;

            // Peso vem em hectogramas -> converter para quilogramas (1 hg = 0.1 kg)
            $weightKg = isset($details['weight']) ? $details['weight'] / 10 : null;

            $type = $details['types'][0]['type']['name'] ?? null;

            Pokemon::updateOrCreate(
                ['name' => $pokemon['name']],
                [
                    'url' => $pokemon['url'],
                    'height' => $heightCm,
                    'weight' => $weightKg,
                    'type' => $type,
                ]
            );

            $this->info("Pokémon importado com sucesso: {$key} {$pokemon['name']}");
        }

        $this->info('Pokémons importados com sucesso!');
    }
}
