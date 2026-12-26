<?php

return [

    'title' => 'Un servidor de Minecraft reescrito desde cero',

    'hero' => [
        'pill' => 'C++, sin JVM externa',
        'title_first' => 'Un servidor de Minecraft',
        'title_second' => 'reescrito :highlight',
        // Non-breaking space: "cero." must not wrap on its own.
        'title_highlight' => "desde\u{00A0}cero.",
        'body' => 'Escrito íntegramente en C++ y distribuido como un único binario nativo por plataforma. Sin JRE incluido y sin procesos de Java ocultos. No tiene recolector de basura que provoque pausas, y los jugadores de Java y Bedrock comparten el mismo mundo.',
    ],

    'download' => 'Descargar Basalt',
    'read_docs' => 'Leer la documentación',

    'terminal' => [
        'verify' => 'verifica la descarga (SHA256SUMS viene con cada versión)',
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
        'intro' => 'Comparten toda su capa de red a través de :wire: una sola implementación del protocolo, usada por ambos.',
        'get' => 'Obtener :name',
        'source' => 'Código',
    ],

    'products' => [
        'server' => [
            'tagline' => 'El servidor de Minecraft en sí.',
            'body' => 'La paridad con vanilla es el objetivo en todos los sistemas: la misma semilla, el mismo mundo, los mismos drops, la misma redstone y los mismos mobs, bugs incluidos. Y sobre eso, una plataforma de plugins.',
            'points' => [
                'Plugins WASM en paquetes .bspkg, en cualquier lenguaje y en sandbox',
                'Plugins de Bukkit mediante Basalt Shim, sin Java en la máquina',
                'Regiones bsw por defecto; los mundos Anvil y Linear se convierten',
            ],
        ],
        'proxy' => [
            'tagline' => 'Una sola dirección delante de muchos servidores.',
            'body' => 'Un proxy nativo que comparte Wire con el servidor: backends, forced hosts, fallback, forwarding y clientes de Java y Bedrock.',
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
        'intro' => 'Los plugins son WASM y son la vía rápida. Todo lo demás está aquí para que pasarte a Basalt no te obligue a renunciar a lo que tu servidor ya usa.',
        'details' => ':title: detalles',
        'items' => [
            'plugins' => [
                'title' => 'Plugins en cualquier lenguaje, de forma nativa',
                'body' => 'Los plugins son módulos WASM, escritos en C++, Rust, Zig, Go, Kotlin, C#, Java o AssemblyScript, empaquetados y versionados, que se ejecutan en una sandbox con un límite de tiempo y un límite de memoria. Sin frontera entre procesos y sin un segundo heap.',
                'info' => 'Esta es la vía rápida y la API oficial. El módulo se compila a código máquina y una llamada entre él y el servidor cuesta nanosegundos, así que todo lo que sea sensible al rendimiento va aquí.',
            ],
            'editions' => [
                'title' => 'Java y Bedrock juntos',
                'body' => 'Las dos ediciones entran en el mismo mundo. Bedrock (:bedrock) viene integrado y los clientes antiguos de Java se traducen en la entrada, sin proxy ni plugins que añadir. El soporte de Bedrock es más reciente y tiene limitaciones conocidas, recogidas en la documentación.',
            ],
            'parity' => [
                'title' => 'Paridad con vanilla, bugs incluidos',
                'body' => 'El objetivo es la misma semilla, el mismo mundo y los mismos drops, daño, redstone y mobs. Donde vanilla hace algo raro, Basalt pretende hacer esa misma rareza. La paridad todavía no está completa.',
            ],
            'gc' => [
                'title' => 'Sin recolector de basura',
                'body' => 'No hay heap de la JVM que dimensionar ni un recolector que pueda pausar el tick. La memoria se gestiona directamente, así que cada tirón tiene una causa que puedes perfilar.',
            ],
            'bukkit' => [
                'title' => 'Plugins de Bukkit, sin Java',
                'body' => 'Deja un jar de Bukkit, Spigot o Paper en plugins/ y el servidor lo ejecuta sobre Basalt Shim, una máquina Java integrada en el binario. Los adaptadores de Velocity y BungeeCord para el proxy están en desarrollo temprano.',
                'info' => 'Shim ejecuta bytecode de Java y está integrado en el servidor. Solo arranca cuando hay un jar, y la compatibilidad sigue ampliándose, así que consulta en la documentación qué se sabe que funciona.',
            ],
            'binary' => [
                'title' => 'Un solo binario que desplegar',
                'body' => 'Un binario y una carpeta de configuración. Nada que instalar en la máquina y ninguna versión de runtime que mantener sincronizada.',
            ],
        ],
    ],

    'plugins' => [
        'title' => 'Escritos en :highlight aislados por defecto.',
        'title_highlight' => 'cualquier lenguaje,',
        'body' => 'Los plugins son módulos WASM, empaquetados con un manifiesto, recursos y metadatos, y se ejecutan dentro de una sandbox con un límite de tiempo y un límite de memoria. Un plugin roto se detiene sin tumbar el servidor.',
        'text' => 'El texto se escribe en MiniMessage y se renderiza mediante el modelo de componentes, nunca con los antiguos códigos de color.',
        'docs' => 'Documentación de plugins',
    ],

    'open_source' => [
        'title' => 'Código abierto, :highlight',
        'title_highlight' => 'de principio a fin.',
        'body' => 'El servidor, el proxy, la capa de red que comparten y esta web son públicos. Lee el código, abre una issue, envía un parche o haz un fork y llévalo a otra parte.',
        'browse' => 'Ver el código',
    ],

];
