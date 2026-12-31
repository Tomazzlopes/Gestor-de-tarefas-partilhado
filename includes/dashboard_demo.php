<?php
// Inicia ou retoma a sessão. O PHP guarda o identificador da sessão num cookie do navegador.
session_start();

// Este utilizador fixo serve apenas para demonstrar os papéis de dono e membro.
$userId = 'tomas';

// Estes grupos aparecem na primeira visita e substituem a ligação à base de dados nesta demo.
$sampleGroups = [
    'php' => [
        'name' => 'Projeto PHP',
        'owner' => 'tomas',
        'members' => [
            'tomas' => 'Tomás Lopes',
            'miguel' => 'Miguel Silva',
            'joao' => 'João Martins',
        ],
        'tasks' => [
            'php-1' => [
                'title' => 'Criar base de dados',
                'description' => 'Criar tabelas e relações.',
                'due' => '2027-03-03',
                'assignee' => 'miguel',
                'status' => 'pending',
            ],
            'php-2' => [
                'title' => 'Desenvolver login',
                'description' => 'Implementar a autenticação.',
                'due' => '2027-04-01',
                'assignee' => 'tomas',
                'status' => 'pending',
            ],
            'php-3' => [
                'title' => 'Criar README',
                'description' => 'Documentar o projeto.',
                'due' => '2026-12-30',
                'assignee' => 'joao',
                'status' => 'done',
            ],
        ],
    ],
    'familia' => [
        'name' => 'Família',
        'owner' => 'tomas',
        'members' => ['tomas' => 'Tomás Lopes'],
        'tasks' => [],
    ],
    'android' => [
        'name' => 'Projeto Android',
        'owner' => 'ana',
        'members' => [
            'ana' => 'Ana Costa',
            'tomas' => 'Tomás Lopes',
            'miguel' => 'Miguel Silva',
        ],
        'tasks' => [
            'android-1' => [
                'title' => 'Criar interface',
                'description' => 'Desenvolver a página principal.',
                'due' => '2027-06-01',
                'assignee' => 'ana',
                'status' => 'pending',
            ],
            'android-2' => [
                'title' => 'Implementar mapas',
                'description' => 'Integrar Google Maps.',
                'due' => '2027-04-06',
                'assignee' => 'tomas',
                'status' => 'pending',
            ],
            'android-3' => [
                'title' => 'Testes',
                'description' => 'Testar funcionalidades.',
                'due' => '2027-05-01',
                'assignee' => 'miguel',
                'status' => 'done',
            ],
        ],
    ],
    'seguranca' => [
        'name' => 'Projeto de Segurança',
        'owner' => 'ana',
        'members' => [
            'ana' => 'Ana Costa',
            'tomas' => 'Tomás Lopes',
        ],
        'tasks' => [],
    ],
];

// Copia os exemplos para a sessão uma vez. As páginas seguintes usam os mesmos dados.
if (!isset($_SESSION['demo_groups'])) {
    $_SESSION['demo_groups'] = $sampleGroups;
}
$groups = &$_SESSION['demo_groups'];

// Cria um token simples que os formulários enviam de volta para o servidor.
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
