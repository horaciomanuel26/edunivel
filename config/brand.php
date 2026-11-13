<?php

/*
|--------------------------------------------------------------------------
| Identidade da marca
|--------------------------------------------------------------------------
| Este ficheiro substitui o antigo config.js. Tudo o que é "marca" vive
| aqui: nome, cores, moeda, pagamento, textos do hero e menu.
| As views usam config('brand.*') e as cores são injetadas como variáveis CSS.
*/

return [
    'name' => 'Edu Nível',
    'slogan' => 'Sobe de nível, aprende e certifica-te.',
    'city' => 'Cabinda',
    'country' => 'Angola',
    'locale' => 'pt_AO',

    'currency' => 'Kz',
    'wallet' => 'Edu Nível Pay',
    'payment' => 'Multicaixa Express',
    'payment_short' => 'Express',
    'certificate_prefix' => 'EN',

    'colors' => [
        'primary' => '#35015d',
        'accent' => '#ab43fb',
        'dark' => '#0b0612',
        'white' => '#ffffff',
    ],

    'fonts' => [
        'text' => '"Caviar Dreams"',
        'heading' => '"Caviar Dreams"',
        'fallback' => 'system-ui, -apple-system, "Segoe UI", sans-serif',
    ],

    'logos' => [
        'color' => 'assets/logo-cor.png',
        'white' => 'assets/logo-branco.png',
        'black' => 'assets/logo-preto.png',
        'icon' => 'assets/icone-192.png',
    ],

    'hero' => [
        'image' => 'assets/hero.jpg',
        'title' => 'Sobe de nível com formação em vídeo e certificado verificável',
        'subtitle' => 'Compra o teu curso com a carteira, estuda na sala de aula e recebe um certificado com o teu nome e um código que qualquer pessoa pode confirmar.',
        'button1' => ['text' => 'Ver todos os cursos', 'route' => 'courses.index'],
        'button2' => ['text' => 'Carregar carteira', 'route' => 'wallet'],
    ],

    'support_phone' => '+244 923 000 000',
    'support_email' => 'geral@edunivel.ao',

    'provinces' => [
        'Bengo', 'Benguela', 'Bié', 'Cabinda', 'Cuando Cubango', 'Cuanza Norte',
        'Cuanza Sul', 'Cunene', 'Huambo', 'Huíla', 'Luanda', 'Lunda Norte',
        'Lunda Sul', 'Malanje', 'Moxico', 'Namibe', 'Uíge', 'Zaire',
    ],
];
