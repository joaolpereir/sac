<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Arena;
use Faker\Factory as Faker;

class ArenaSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('pt_BR');

        $modalidades = ['Futebol', 'Vôlei', 'Basquete', 'Futevôlei', 'Natação', 'Handebol', 'Outro'];

        $descricoes = [
            "Arena moderna com infraestrutura completa para treinamentos e competições.",
            "Local ideal para a prática de esportes e eventos esportivos de grande porte.",
            "Arena equipada com vestiários, estacionamento e área de alimentação.",
            "Espaço amplo e seguro, perfeito para atletas de todas as idades.",
            "Arena com iluminação noturna e campos gramados de alta qualidade.",
            "Local planejado para campeonatos e eventos esportivos regionais.",
            "Ambiente agradável, com arquibancadas e área de lazer para o público.",
            "Arena com fácil acesso e ótima localização na cidade.",
            "Estrutura completa para treinos, jogos e eventos esportivos corporativos.",
            "Local de referência para atividades esportivas e recreativas na região."
        ];

        for ($empresaId = 1; $empresaId <= 5; $empresaId++) {
            for ($i = 0; $i < 10; $i++) {
                Arena::create([
                    'nome' => $faker->company . ' Arena',
                    'endereco' => $faker->streetAddress,
                    'cidade_estado' => $faker->city . '/' . $faker->stateAbbr,
                    'descricao' => $faker->randomElement($descricoes),
                    'modalidade' => $faker->randomElement($modalidades),
                    'empresa_id' => $empresaId,
                    'imagem' => null,
                ]);
            }
        }
    }
}
