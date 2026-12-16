<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class CardSeeder extends AbstractSeed
{
    public function run(): void
    {
        $cardsRecords = [
            [
                "name" => "Configurar ambiente de desenvolvimento",
                "hex_bgcolor" => "#3498DB",
                "board" => 1,
            ],
            [
                "name" => "Implementar autenticação",
                "hex_bgcolor" => "#2ECC71",
                "board" => 1,
            ],
            [
                "name" => "Criar layout da página inicial",
                "hex_bgcolor" => "#9B59B6",
                "board" => 2,
            ],
            [
                "name" => "Desenvolver identidade visual",
                "hex_bgcolor" => "#E67E22",
                "board" => 2,
            ],
            [
                "name" => "Planejar campanha de lançamento",
                "hex_bgcolor" => "#E74C3C",
                "board" => 3,
            ],
            [
                "name" => "Cadastrar novos leads",
                "hex_bgcolor" => "#1ABC9C",
                "board" => 4,
            ],
            [
                "name" => "Revisar fluxo de caixa",
                "hex_bgcolor" => "#F1C40F",
                "board" => 5,
            ],
            [
                "name" => "Realizar processo seletivo",
                "hex_bgcolor" => "#34495E",
                "board" => 6,
            ],
            [
                "name" => "Corrigir erro no sistema",
                "hex_bgcolor" => "#E74C3C",
                "board" => 7,
            ],
            [
                "name" => "Atualizar documentação do projeto",
                "hex_bgcolor" => "#95A5A6",
                "board" => 8,
            ],
        ];

        $this->table("cards")->insert($cardsRecords)->save();
    }
}
