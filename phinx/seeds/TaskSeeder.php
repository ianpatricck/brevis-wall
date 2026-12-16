<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class TaskSeeder extends AbstractSeed
{
    public function run(): void
    {
        $tasksRecords = [
            [
                "title" => "Instalar dependências",
                "body" =>
                    "Instalar e configurar todas as dependências necessárias para executar o projeto.",
                "hex_bgcolor" => "#3498DB",
                "card" => 1,
            ],
            [
                "title" => "Configurar variáveis de ambiente",
                "body" =>
                    "Criar o arquivo .env e configurar as variáveis de ambiente da aplicação.",
                "hex_bgcolor" => "#3498DB",
                "card" => 1,
            ],

            [
                "title" => "Criar tela de login",
                "body" =>
                    "Desenvolver a interface de login com campos de e-mail e senha.",
                "hex_bgcolor" => "#2ECC71",
                "card" => 2,
            ],
            [
                "title" => "Implementar recuperação de senha",
                "body" =>
                    "Permitir que os usuários recuperem suas senhas por meio de um link enviado por e-mail.",
                "hex_bgcolor" => "#2ECC71",
                "card" => 2,
            ],

            [
                "title" => "Desenvolver cabeçalho",
                "body" =>
                    "Criar o cabeçalho principal com logotipo, navegação e informações do usuário.",
                "hex_bgcolor" => "#9B59B6",
                "card" => 3,
            ],
            [
                "title" => "Criar seção de apresentação",
                "body" =>
                    "Desenvolver a seção principal da página inicial com título, descrição e chamada para ação.",
                "hex_bgcolor" => "#9B59B6",
                "card" => 3,
            ],

            [
                "title" => "Definir paleta de cores",
                "body" =>
                    "Escolher as cores principais e secundárias que serão utilizadas no projeto.",
                "hex_bgcolor" => "#E67E22",
                "card" => 4,
            ],
            [
                "title" => "Criar logotipo",
                "body" =>
                    "Desenvolver uma proposta de logotipo alinhada à identidade visual da marca.",
                "hex_bgcolor" => "#E67E22",
                "card" => 4,
            ],

            [
                "title" => "Definir público-alvo",
                "body" =>
                    "Identificar o perfil dos clientes que serão alcançados pela campanha.",
                "hex_bgcolor" => "#E74C3C",
                "card" => 5,
            ],
            [
                "title" => "Criar calendário de publicações",
                "body" =>
                    "Planejar as datas e os conteúdos das publicações nas redes sociais.",
                "hex_bgcolor" => "#E74C3C",
                "card" => 5,
            ],

            [
                "title" => "Importar contatos",
                "body" =>
                    "Importar a lista de contatos existente para o sistema comercial.",
                "hex_bgcolor" => "#1ABC9C",
                "card" => 6,
            ],
            [
                "title" => "Validar informações dos leads",
                "body" =>
                    "Verificar e corrigir e-mails, telefones e demais informações dos contatos.",
                "hex_bgcolor" => "#1ABC9C",
                "card" => 6,
            ],

            [
                "title" => "Conferir receitas",
                "body" => "Verificar todas as receitas registradas no período.",
                "hex_bgcolor" => "#F1C40F",
                "card" => 7,
            ],
            [
                "title" => "Conferir despesas",
                "body" =>
                    "Revisar as despesas e identificar possíveis inconsistências.",
                "hex_bgcolor" => "#F1C40F",
                "card" => 7,
            ],

            [
                "title" => "Publicar vaga",
                "body" =>
                    "Preparar e publicar o anúncio da vaga nos canais de recrutamento.",
                "hex_bgcolor" => "#34495E",
                "card" => 8,
            ],
            [
                "title" => "Agendar entrevistas",
                "body" =>
                    "Entrar em contato com os candidatos selecionados e organizar as entrevistas.",
                "hex_bgcolor" => "#34495E",
                "card" => 8,
            ],

            [
                "title" => "Identificar causa do problema",
                "body" =>
                    "Analisar os logs e reproduzir o erro para identificar sua origem.",
                "hex_bgcolor" => "#E74C3C",
                "card" => 9,
            ],
            [
                "title" => "Implementar correção",
                "body" =>
                    "Desenvolver e testar a solução para o problema identificado.",
                "hex_bgcolor" => "#E74C3C",
                "card" => 9,
            ],

            [
                "title" => "Documentar endpoints",
                "body" =>
                    "Documentar os endpoints da API, seus parâmetros e respostas esperadas.",
                "hex_bgcolor" => "#95A5A6",
                "card" => 10,
            ],
            [
                "title" => "Atualizar instruções de instalação",
                "body" =>
                    "Revisar o README e atualizar as instruções para instalação e execução do projeto.",
                "hex_bgcolor" => "#95A5A6",
                "card" => 10,
            ],
        ];

        $this->table("tasks")->insert($tasksRecords)->save();
    }
}
