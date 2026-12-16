<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class BoardSeeder extends AbstractSeed
{
    public function run(): void
    {
        $boardsRecords = [
            [
                "name" => "Desenvolvimento",
                "description" =>
                    "Board para gerenciamento de tarefas de desenvolvimento de software.",
            ],
            [
                "name" => "Design",
                "description" =>
                    "Board para organização de tarefas de design, prototipação e identidade visual.",
            ],
            [
                "name" => "Marketing",
                "description" =>
                    "Board para planejamento e acompanhamento de campanhas de marketing.",
            ],
            [
                "name" => "Comercial",
                "description" =>
                    "Board para gestão de atividades comerciais, leads e oportunidades de vendas.",
            ],
            [
                "name" => "Financeiro",
                "description" =>
                    "Board para controle de atividades financeiras, pagamentos e recebimentos.",
            ],
            [
                "name" => "Recursos Humanos",
                "description" =>
                    "Board para organização de processos seletivos, contratações e atividades de RH.",
            ],
            [
                "name" => "Suporte",
                "description" =>
                    "Board para gerenciamento de chamados, incidentes e solicitações de suporte.",
            ],
            [
                "name" => "Projetos",
                "description" =>
                    "Board para planejamento, acompanhamento e gerenciamento de projetos.",
            ],
            [
                "name" => "Infraestrutura",
                "description" =>
                    "Board para controle de atividades relacionadas a servidores, redes e infraestrutura.",
            ],
            [
                "name" => "Backlog",
                "description" =>
                    "Board para centralização de ideias, melhorias e tarefas futuras.",
            ],
        ];

        $boards = $this->table("boards");
        $boards->insert($boardsRecords)->saveData();
    }
}
