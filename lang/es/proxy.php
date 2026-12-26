<?php

return [

    'intro' => 'Un proxy de Minecraft para jugadores de Java y Bedrock, escrito desde cero en C++. Da a tu red una sola dirección, autentica a los jugadores y los mueve entre tus servidores. Es un solo binario nativo y no tienes que instalar Java.',

    'download' => 'Descarga el ejecutable de tu plataforma y arráncalo una vez para que genere config/. Añade tus backends a servers.toml, elige el método de forwarding de cada uno y vuelve a arrancar el proxy. No hay ningún runtime que instalar aparte.',

    'routing' => [
        'title' => 'Envía a cada jugador al servidor que toca',
        'body' => 'Los jugadores entran por una dirección y el proxy elige un servidor de una lista ordenada. Si uno no responde, prueba con el siguiente. Un dominio puede llevar directamente a una modalidad, y varios servidores pueden compartir un nombre como grupo.',
        'move' => 'Los jugadores cambian de servidor con /server, y el staff puede moverlos con /send.',
        'health' => 'Puedes activar comprobaciones que detectan los servidores caídos antes de enviar allí a un jugador. Vienen desactivadas.',
        'docs' => 'Documentación de rutas',
    ],

    'forwarding' => [
        'title' => 'Conserva los servidores que ya tienes',
        'body' => 'Puedes mezclar servidores vanilla, Paper, Spigot, Fabric y Basalt. El proxy autentica a los jugadores con Mojang y comunica su identidad a cada servidor con el método que elijas.',
        'columns' => [
            'scheme' => 'Método',
            'proof' => 'Cómo sabe el servidor que es el proxy',
            'servers' => 'Funciona con',
        ],
        'schemes' => [
            ['Basalt', 'Firma Ed25519 de un solo uso', 'Basalt Server'],
            ['Velocity', 'Firma con un secreto compartido', 'Basalt Server, Paper y sus forks, Fabric con un mod'],
            ['BungeeGuard', 'Token compartido', 'Basalt Server, servidores con el plugin BungeeGuard'],
            ['SafeNet', 'Contraseña compartida', 'Basalt Server'],
            ['BungeeCord', 'No puede saberlo', 'Basalt Server, cualquier servidor compatible con BungeeCord'],
        ],
        'warning' => 'Sea cual sea el método, pon tus servidores detrás de un firewall o en una red privada. Así los jugadores solo podrán llegar a ellos a través del proxy.',
        'docs' => 'Documentación de forwarding',
    ],

    'clients' => [
        'title' => 'Java y Bedrock en la misma red',
        'java' => 'El proxy usa la :version y traduce los clientes anteriores. No todas las versiones funcionan con todos los servidores. Si un servidor no puede recibir a un jugador, el proxy se lo salta. Si falla un cambio de servidor, el jugador se queda donde estaba. No se garantiza que los modpacks funcionen.',
        'bedrock' => 'Hasta la :version. El soporte viene integrado, pero desactivado. Al activarlo, los jugadores de Bedrock pueden entrar en servidores de Java o pasar directamente a Basalt Server. Usan la ruta por defecto, sin forced hosts, y algunas funciones tienen límites.',
        'docs' => 'Compatibilidad entre clientes y servidores',
    ],

    'protection' => [
        'title' => 'Frena a los bots antes de que lleguen a tus servidores',
        'body' => 'El antibot viene activado y recuerda cómo se comporta cada dirección. Durante un ataque, los jugadores nuevos pasan antes por un pequeño mundo vacío en el proxy. Allí se comprueba que se mueven y responden como un cliente real. También puede mostrar un captcha.',
        'limits' => 'Hay límites de conexiones, de inicios de sesión y de memoria para que una avalancha no agote el proxy. No sustituye a la protección de red: si el ataque satura tu conexión, hay que filtrarlo antes de que llegue a tu máquina.',
        'docs' => 'Documentación del antibot',
    ],

    'plugins' => [
        'title' => 'Plugins para toda la red',
        'body' => 'Pueden reaccionar a inicios de sesión, mensajes, comandos y cambios de servidor. También pueden elegir a dónde va un jugador y mostrar menús, títulos y boss bars. Los de Lua y WebAssembly se ejecutan en una sandbox, y tú decides cuáles pueden usar la consola, conectarse a la red o leer paquetes.',
        'lua' => [
            'title' => 'Lua',
            'body' => 'Scripts que funcionan tal cual, sin compilar nada. Es la forma más fácil de empezar.',
            'link' => 'Escribir un plugin en Lua',
        ],
        'wasm' => [
            'title' => 'WebAssembly',
            'body' => 'Compilado y más rápido. Puedes usar C, C++, Rust, Zig, Go, Kotlin, C#, Java o AssemblyScript.',
            'link' => 'Elegir un lenguaje',
        ],
        'java' => [
            'title' => 'Velocity y BungeeCord',
            'body' => 'Los jars que ya tienes se ejecutan con Basalt Shim, una máquina Java integrada en el proxy. Está en fase temprana y solo cubre una parte de las dos API, así que prueba tus plugins antes de depender de ellos.',
            'link' => 'Plugins de Java en el proxy',
        ],
    ],

    'config' => [
        'title' => 'Qué puedes configurar',
        'body' => 'El proxy crea estos archivos en config/ la primera vez que arranca, con comentarios. La mayoría de los cambios se aplican con el comando reload. Si un archivo tiene un error, se rechaza sin detener el proxy.',
        'files' => [
            'proxy' => 'Direcciones de entrada, autenticación, rendimiento y plugins.',
            'servers' => 'Tus servidores, rutas, grupos y comprobaciones de estado.',
            'antibot' => 'Comprobaciones, captcha y direcciones de confianza o bloqueadas.',
            'limits' => 'Límites de paquetes y de spam.',
            'groups' => 'Grupos de permisos para toda la red.',
            'commands' => 'Permisos, alias y tus propios comandos de texto, como /discord.',
            'interface' => 'Cómo se ve la red en la lista de servidores, la lista de jugadores, el scoreboard, la boss bar y sus animaciones.',
            'messages' => 'Mensajes de expulsión y respuestas de los comandos.',
            'remote' => 'Una API HTTP para tu panel, desactivada por defecto.',
        ],
    ],

];
