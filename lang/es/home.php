<?php

return [

    'title' => 'Un servidor de Minecraft reescrito desde cero',

    'hero' => [
        'pill' => 'C++, sin JVM externa',
        'title_first' => 'Un servidor de Minecraft',
        'title_second' => 'reescrito :highlight',
        // Non-breaking space: "cero." must not wrap on its own.
        'title_highlight' => "desde\u{00A0}cero.",
        'body' => 'Está escrito por completo en C++ y es un solo binario nativo para cada plataforma. No trae un JRE dentro ni abre procesos de Java a escondidas. Tampoco tiene un recolector de basura que cause pausas, y los jugadores de Java y Bedrock comparten el mismo mundo.',
    ],

    'download' => 'Descargar Basalt',
    'read_docs' => 'Leer la documentación',

    'terminal' => [
        'verify' => 'comprueba la descarga (cada versión trae su SHA256SUMS)',
        'start' => 'dale permisos de ejecución y arráncalo',
    ],

    'stats' => [
        'minecraft_note' => 'Nativa, admite versiones anteriores',
        'crossplay_value' => 'Integrado',
        'crossplay_note' => 'Java y Bedrock',
        'platforms' => 'Plataformas',
        'license' => 'Licencia',
        'license_note' => 'Código abierto',
    ],

    'projects' => [
        'pill' => 'Dos proyectos',
        'title' => 'El :server y el :proxy',
        'title_server' => 'servidor',
        'title_proxy' => 'proxy.',
        'intro' => 'Los dos comparten toda la capa de red, que se llama :wire. El protocolo se implementa una sola vez y lo usan ambos.',
        'get' => 'Obtener :name',
        'source' => 'Código',
    ],

    'products' => [
        'server' => [
            'tagline' => 'El servidor de Minecraft en sí.',
            'body' => 'El objetivo es que todo funcione igual que en vanilla: la misma semilla, el mismo mundo, los mismos drops, la misma redstone y los mismos mobs, bugs incluidos. Y encima de eso, una plataforma de plugins.',
            'points' => [
                'Plugins WASM en paquetes .bspkg, en cualquier lenguaje y dentro de una sandbox',
                'Plugins de Bukkit con Basalt Shim, sin instalar Java',
                'Regiones bsw por defecto; los mundos Anvil y Linear se convierten',
            ],
        ],
        'proxy' => [
            'tagline' => 'Una sola dirección para muchos servidores.',
            'body' => 'Un proxy nativo que comparte Wire con el servidor. Tiene backends, forced hosts, fallback y forwarding, y admite clientes de Java y Bedrock.',
            'points' => [
                'Plugins WASM en paquetes .bppkg',
                'Forwarding de Velocity, BungeeCord, BungeeGuard y Basalt',
                'Adaptadores para plugins de Velocity y BungeeCord, en fase temprana',
            ],
        ],
    ],

    'features' => [
        'pill' => 'Qué incluye',
        'title' => 'Nativo ante todo, :highlight',
        'title_highlight' => 'sin dejar nada atrás.',
        'intro' => 'Los plugins de Basalt son WASM, y esa es la vía rápida. Todo lo demás está para que puedas pasarte a Basalt sin perder lo que tu servidor ya usa.',
        'details' => ':title: detalles',
        'items' => [
            'plugins' => [
                'title' => 'Plugins nativos en cualquier lenguaje',
                'body' => 'Escribe tus plugins en C++, Rust, Zig, Go, Kotlin, C#, Java o AssemblyScript. Son módulos WASM, cada uno en su paquete y con su versión. Se ejecutan en una sandbox con un límite de tiempo y otro de memoria, dentro del mismo proceso que el servidor y sin un segundo heap.',
                'info' => 'Es la vía rápida y la API oficial. El módulo se compila a código máquina, y cada llamada entre el plugin y el servidor cuesta nanosegundos. Si el rendimiento importa, usa esta vía.',
            ],
            'editions' => [
                'title' => 'Java y Bedrock juntos',
                'body' => 'Las dos ediciones entran en el mismo mundo. Bedrock (:bedrock) viene integrado y los clientes antiguos de Java se traducen al entrar. No tienes que añadir ningún proxy ni plugin. El soporte de Bedrock es más reciente y tiene límites conocidos, que están en la documentación.',
            ],
            'parity' => [
                'title' => 'Igual que vanilla, bugs incluidos',
                'body' => 'El objetivo es tener la misma semilla, el mismo mundo y los mismos drops, daño, redstone y mobs. Si vanilla hace algo raro, Basalt intenta hacer lo mismo. La paridad todavía no está completa.',
            ],
            'gc' => [
                'title' => 'Sin recolector de basura',
                'body' => 'No tienes que calcular cuánta memoria darle a Java, ni hay un recolector de basura que pueda pausar el tick. La memoria se gestiona directamente. Si hay un tirón, puedes medirlo y encontrar la causa.',
            ],
            'bukkit' => [
                'title' => 'Plugins de Bukkit, sin Java',
                'body' => 'Deja un jar de Bukkit, Spigot o Paper en plugins/ y el servidor lo ejecuta con Basalt Shim, una máquina Java integrada en el binario. Los adaptadores de Velocity y BungeeCord para el proxy están en desarrollo temprano.',
                'info' => 'Shim ejecuta el código de los plugins de Java y viene dentro del servidor. Solo arranca si hay algún jar. La compatibilidad sigue creciendo, así que mira en la documentación qué se sabe que funciona.',
            ],
            'binary' => [
                'title' => 'Despliega un solo binario',
                'body' => 'Solo hay un binario y una carpeta de configuración. No tienes que instalar nada en la máquina ni estar pendiente de la versión de ningún runtime.',
            ],
        ],
    ],

    'plugins' => [
        'title' => 'Escritos en :highlight aislados por defecto.',
        'title_highlight' => 'cualquier lenguaje,',
        'body' => 'Los plugins son módulos WASM que se empaquetan con un manifiesto, recursos y metadatos. Se ejecutan en una sandbox con un límite de tiempo y otro de memoria. Si un plugin falla, se detiene sin tumbar el servidor.',
        'text' => 'Los textos se escriben en MiniMessage y se muestran como componentes de texto, nunca con los antiguos códigos de color.',
        'docs' => 'Documentación de plugins',
    ],

    'open_source' => [
        'title' => 'Código abierto, :highlight',
        'title_highlight' => 'de principio a fin.',
        'body' => 'El servidor, el proxy, la capa de red que comparten y esta web son públicos. Puedes leer el código, abrir una issue, enviar un parche o hacer un fork y llevarlo por otro camino.',
        'browse' => 'Ver el código',
    ],

];
