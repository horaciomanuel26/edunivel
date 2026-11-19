<?php

/*
|--------------------------------------------------------------------------
| Certificados — valores iniciais
|--------------------------------------------------------------------------
| Estes valores são usados apenas quando a tabela de configuração ainda
| não tem registos. Depois disso, o layout é editado no painel admin,
| em /admin/configuracao/certificado, e guardado na base de dados.
*/

return [
    'defaults' => [
        'orientation' => 'landscape',
        'frame_style' => 'double',
        'title' => 'Certificado',
        'eyebrow' => 'Certificado de conclusão',
        'lead' => 'Certifica-se que',
        'body' => 'concluiu com aproveitamento a formação {curso}, ministrada por {formador}.',
        'show_description' => true,
        'show_hours' => true,
        'primary_color' => '#35015d',
        'accent_color' => '#ab43fb',
        'show_logo' => true,
        'logo' => 'assets/logo-cor.png',
        'show_qr' => false,
        'show_code' => true,
        'show_signatures' => true,
        'show_student_signature' => true,
        'signature_left' => 'Direção pedagógica',
        'signature_right' => '{formador}',
        'student_signature_label' => 'Assinatura do participante',
        'footer' => '',
        'title_size' => 30,
        'name_size' => 24,
    ],

    'orientations' => [
        'landscape' => 'Horizontal (paisagem)',
        'portrait' => 'Vertical (retrato)',
    ],

    'frames' => [
        'double' => 'Moldura dupla',
        'single' => 'Moldura simples',
        'none' => 'Sem moldura',
    ],

    'logos' => [
        'assets/logo-cor.png' => 'Logótipo a cores',
        'assets/logo-preto.png' => 'Logótipo preto',
        'assets/logo-branco.png' => 'Logótipo branco',
    ],

    'placeholders' => [
        '{aluno}' => 'Nome do aluno',
        '{curso}' => 'Título do curso',
        '{descricao}' => 'Descrição da formação',
        '{horas}' => 'Carga horária',
        '{formador}' => 'Nome do formador',
        '{codigo}' => 'Código de verificação',
        '{data}' => 'Data de emissão',
        '{cidade}' => 'Cidade da marca',
    ],
];
