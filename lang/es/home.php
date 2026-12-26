<?php

return [

    'title' => 'Un servidor de Minecraft reescrito desde cero',

    'hero' => [
        'title' => 'Un mismo mundo de Minecraft para Java y Bedrock',
        'body' => 'Basalt es un servidor escrito desde cero en C++. Es un solo archivo y no necesitas instalar Java.',
        'facts' => 'Minecraft :version, de código abierto, para Linux, macOS, Windows, Android y FreeBSD.',
    ],

    'download' => 'Descargar Basalt',
    'read_docs' => 'Leer la documentación',

    'worlds' => [
        'title' => 'Una casa, tres versiones del juego',
        'body' => 'Tres jugadores construyen la misma casa, cada uno con una versión distinta. Elige un bloque y haz clic en el suelo para ayudarles.',
        'choose' => 'Bloque',
        'blocks' => [
            'basalt' => 'Basalto',
            'cherry' => 'Tablas de cerezo',
            'glowstone' => 'Piedra luminosa',
            'stone' => 'Piedra',
            'birch' => 'Tablas de abedul',
        ],
        'clients' => [
            'java' => 'Java :version',
            'legacy' => 'Java 1.8',
            'bedrock' => 'Bedrock :version',
        ],
        'sees' => 'Ve: :block',
        'place' => 'Poner un bloque',
        'look' => 'Ver desde aquí',
        'placed' => ':client ha puesto: :block',
        'reset' => 'Empezar de nuevo',
        'canvas' => 'El mundo compartido, visto desde :client',
        'note' => 'En Java 1.8 no existen el basalto ni la madera de cerezo, así que Basalt le envía los bloques más parecidos que conoce: piedra y abedul. Esto es un dibujo, pero los cambios de bloque son los reales.',
        'limits' => 'El soporte de Bedrock es más reciente: todavía no se exige que la identidad del jugador esté verificada con Xbox Live.',
        'docs' => 'Versiones compatibles',
    ],

    'bring' => [
        'title' => 'Trae el servidor que ya tienes',
        'body' => 'Elige un archivo y mira qué hace Basalt con él.',
        'tree' => 'Archivos del servidor',
        'items' => [
            'world' => [
                'title' => 'Tu mundo se convierte al arrancar',
                'body' => 'Basalt comprueba cada chunk y conserva los archivos originales. El Nether y el End se añaden como mundos aparte.',
                'link' => 'Importar un mundo',
            ],
            'properties' => [
                'title' => 'Tus ajustes se importan una vez',
                'body' => 'El primer arranque los pasa a config/server.toml, con un comentario en cada opción.',
                'link' => 'Primer arranque',
            ],
            'jar' => [
                'title' => 'Los plugins de Bukkit, Spigot y Paper funcionan sin instalar Java',
                'body' => 'Basalt trae su propia máquina Java para ellos. Todavía no funcionan todos, así que comprueba antes los tuyos.',
                'link' => 'Qué funciona hoy',
            ],
            'lua' => [
                'title' => 'Escribe los tuyos en Lua',
                'body' => 'No hay que compilar nada. Guarda el archivo, ejecuta el comando de recarga y ya está.',
                'link' => 'Escribir un plugin en Lua',
            ],
            'wasm' => [
                'title' => 'Usa WebAssembly si necesitas velocidad',
                'body' => 'Puedes escribirlo en Rust, C++, Go o cualquiera de los nueve lenguajes. El mismo paquete funciona en todas las plataformas.',
                'link' => 'Lua o WebAssembly',
            ],
        ],
    ],

    'projects' => [
        'title' => 'Un servidor o una red entera',
        'server' => 'El juego en sí. Empieza por aquí.',
        'proxy' => 'Une varios servidores en una sola dirección y mueve a los jugadores entre ellos.',
        'get' => 'Obtener :name',
        // Shown on the projects page.
        'source' => 'Código',
    ],

    'editions' => [
        // Shown on the server page.
        'docs' => 'Versiones de cliente y Bedrock',
    ],

    // Shown on the projects page.
    'products' => [
        'server' => [
            'tagline' => 'El servidor de Minecraft en sí.',
        ],
        'proxy' => [
            'tagline' => 'Una sola dirección para muchos servidores.',
        ],
    ],

    'open_source' => [
        // Shown on the donations page.
        'browse' => 'Ver el código',
    ],

];
