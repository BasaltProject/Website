<?php

return [

    'title' => 'Un servidor de Minecraft reescrito desde cero',

    'hero' => [
        'title' => 'Un servidor de Minecraft en C++ para Java y Bedrock',
        'body' => 'Basalt implementa Minecraft :version desde cero y su objetivo es comportarse igual que vanilla, bugs incluidos. Es un solo binario nativo para cada plataforma. No tienes que instalar Java, ni hay un recolector de basura que pause el tick.',
    ],

    'download' => 'Descargar Basalt',
    'read_docs' => 'Leer la documentación',

    'stats' => [
        'minecraft_note' => 'Nativa, admite versiones anteriores',
        'crossplay_value' => 'Integrado',
        'crossplay_note' => 'Java y Bedrock',
        'platforms' => 'Plataformas',
        'license' => 'Licencia',
        'license_note' => 'Código abierto',
    ],

    'editions' => [
        'title' => 'Los jugadores de Java y Bedrock entran en el mismo mundo',
        'body' => 'Las dos ediciones se conectan directamente al servidor y comparten mundos, jugadores y chat. Los clientes antiguos de Java se traducen al entrar.',
        'columns' => [
            'client' => 'Cliente',
            'versions' => 'Versiones',
            'port' => 'Puerto por defecto',
            'how' => 'Cómo se conecta',
        ],
        'rows' => [
            'java' => [
                'client' => 'Java actual',
                'how' => 'De forma nativa. Es la misma versión que usa el servidor.',
            ],
            'older' => [
                'client' => 'Java anterior',
                'versions' => ':oldest y posteriores',
                'how' => 'Se traduce versión a versión. Los bloques y objetos que el cliente no tiene se muestran como algo parecido.',
            ],
            'bedrock' => [
                'client' => 'Bedrock',
                'versions' => 'Hasta la :version',
                'how' => 'Integrado en el servidor y activado por defecto.',
            ],
        ],
        'limits' => 'El soporte de Bedrock es más reciente. La identidad de los jugadores no se verifica con Xbox Live. La whitelist, los baneos y el límite de jugadores todavía no se aplican a los de Bedrock.',
        'docs' => 'Versiones de cliente y Bedrock',
    ],

    'plugins' => [
        'title' => 'Escribe plugins en Lua o compílalos a WebAssembly',
        'lua_title' => 'Lua para la mayoría de los plugins',
        'lua' => 'Esto es un plugin completo. Ponlo en plugins/ junto a su manifiesto y recárgalo con un comando después de cada cambio.',
        'wasm_title' => 'WebAssembly para tareas pesadas',
        'wasm' => 'Usa la misma API desde C, C++, Rust, Zig, Go, Kotlin, C#, Java o AssemblyScript. Kiln, la herramienta de compilación, descarga el compilador si no lo tienes.',
        'bukkit_title' => 'Jars de Bukkit, Spigot y Paper',
        'bukkit' => 'Pon el jar en la misma carpeta. Basalt lo ejecuta con Shim, una máquina Java integrada en el servidor. La compatibilidad sigue creciendo, así que comprueba antes tus plugins.',
        'bukkit_docs' => 'Qué funciona hoy',
        'limits' => 'Los plugins de Lua y WebAssembly se ejecutan en una sandbox con límites de tiempo y memoria. Si uno falla, el servidor sigue funcionando.',
        // Shown on the server page.
        'text' => 'Los textos se escriben en MiniMessage y se muestran como componentes de texto, nunca con los antiguos códigos de color.',
        'docs' => 'Documentación de plugins',
    ],

    'timings' => [
        'title' => 'Mira en qué se va el tiempo de cada tick',
        'body' => 'El servidor trae su propia herramienta para medir el rendimiento. Ejecuta /timings start, espera un rato y ejecuta /timings report. Recibirás un enlace a un informe que desglosa el tick por sistema, tipo de entidad y plugin.',
        'share' => 'Parte del tick',
        'caption' => 'Fragmento de un informe real: :seconds segundos en un :cpu, con :players jugador y :entities entidades. Basalt :version, una versión de desarrollo.',
        'docs' => 'Documentación sobre rendimiento',
    ],

    'projects' => [
        'title' => 'Basalt Server y Basalt Proxy',
        'intro' => 'Puedes usar el servidor solo o poner el proxy delante de varios. Los dos son de código abierto, igual que :wire, la capa de red que comparten.',
        'get' => 'Obtener :name',
        'source' => 'Código',
    ],

    'products' => [
        'server' => [
            'tagline' => 'El servidor de Minecraft en sí.',
            'body' => 'El objetivo es que todos los sistemas funcionen igual que en vanilla: la misma semilla, el mismo mundo, los mismos drops, la misma redstone y los mismos mobs. La paridad todavía no está completa.',
            'points' => [
                'Un solo binario y una carpeta de configuración',
                'Los mundos Anvil y Linear se convierten a bsw, su propio formato',
                'Plugins de Lua, WebAssembly y Bukkit a la vez',
            ],
        ],
        'proxy' => [
            'tagline' => 'Una sola dirección para muchos servidores.',
            'body' => 'Recibe a los jugadores de Java y Bedrock y los envía a tus servidores. Tiene forced hosts, y un fallback por si se cae alguno.',
            'points' => [
                'Forwarding de Velocity, BungeeCord, BungeeGuard y Basalt',
                'Plugins propios, en paquetes .bppkg',
                'Adaptadores para plugins de Velocity y BungeeCord, en fase temprana',
            ],
        ],
    ],

    'open_source' => [
        // Shown on the donations page.
        'browse' => 'Ver el código',
    ],

];
