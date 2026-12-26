<?php

return [

    'intro' => 'Un servidor de Minecraft para jugadores de Java y Bedrock, escrito desde cero en C++. Su objetivo es que se juegue exactamente igual que vanilla. Es un solo binario nativo y no hay un recolector de basura que pause el tick.',

    'download' => 'Es un solo binario y no hay que instalar nada más. Descárgalo, dale permisos de ejecución (chmod +x en Linux y macOS) y arráncalo. La primera vez te pedirá que aceptes la EULA y creará su configuración en la misma carpeta.',

    'parity' => [
        'title' => 'Su objetivo es comportarse como vanilla, bugs incluidos',
        'body' => 'Sin plugins, Basalt Server debe funcionar igual que el servidor oficial: la misma semilla, el mismo mundo, los mismos drops, el mismo daño, la misma redstone y los mismos mobs. Un sistema solo se da por bueno cuando coincide. Ese trabajo no está terminado y todavía faltan algunas mecánicas.',
        'opt_in' => 'Todo lo que cambia la forma de jugar viene desactivado. Los comentarios de la configuración te avisan de cuáles son esas opciones.',
    ],

    'specs' => [
        [
            'Java Edition',
            ':java y versiones anteriores desde la 1.8',
        ],
        [
            'Bedrock Edition',
            'Hasta la :bedrock, en los mismos mundos que Java',
        ],
        [
            'Plataformas',
            'Linux, macOS, Windows, Android y FreeBSD',
        ],
        [
            'Gestión',
            'Consola, API REST y WebSocket, y el protocolo de gestión de vanilla',
        ],
        [
            'Licencia',
            'GPL-3.0',
        ],
    ],

    'worlds' => [
        'title' => 'Ten varios mundos en un solo servidor',
        'body' => 'Escribe tus mundos en :file. Si añades uno, se crea, o se importa si su carpeta ya existe. Si lo quitas, deja de cargarse, pero sus archivos nunca se borran.',
        'convert_title' => 'Trae el mundo que ya tienes',
        'convert' => 'Copia la carpeta y arranca el servidor. Los mundos Anvil y Linear se convierten a bsw, el formato de Basalt. Se comprueba cada chunk y se conserva el original.',
        'players_title' => 'Reinicia un mapa sin perder a los jugadores',
        'players' => 'Los grupos, la whitelist y los datos de los jugadores están en :db, fuera de las carpetas de los mundos. Puedes borrar o cambiar un mundo y nadie pierde su rango.',
        'docs' => 'Documentación de mundos',
    ],

    'plugins' => [
        'title' => 'Tres tipos de plugins que funcionan a la vez',
        'body' => 'Ponlos todos en la misma carpeta, plugins/. Los de Lua y WebAssembly comparten la misma API y se ejecutan en una sandbox con límites de tiempo y memoria.',
        'lua' => [
            'title' => 'Lua',
            'body' => 'La mejor opción para la mayoría de los plugins: comandos, menús, mensajes y minijuegos sencillos. No hay que compilar nada y los cambios se cargan sin reiniciar el servidor.',
            'link' => 'Escribir un plugin en Lua',
        ],
        'wasm' => [
            'title' => 'WebAssembly',
            'body' => 'Para plugins que hacen mucho trabajo en cada tick. Puedes escribirlos en C, C++, Rust, Zig, Go, Kotlin, C#, Java o AssemblyScript. El mismo archivo funciona en todas las plataformas.',
            'link' => 'Lua o WebAssembly',
        ],
        'bukkit' => [
            'title' => 'Bukkit, Spigot y Paper',
            'body' => 'Para los plugins que ya usas. Se ejecutan con Basalt Shim, una máquina Java integrada en el servidor, así que no tienes que instalar Java. La compatibilidad sigue creciendo.',
            'link' => 'Qué se sabe que funciona',
        ],
    ],

    'config' => [
        'title' => 'Qué puedes configurar',
        'body' => 'El servidor crea estos archivos en config/ la primera vez que arranca, con comentarios y los valores de vanilla. Si encuentra un :properties, lo importa una sola vez.',
        'files' => [
            'server' => 'Red, rendimiento, registros y plugins.',
            'worlds' => 'Qué mundos se cargan y los ajustes que comparten.',
            'groups' => 'Grupos de permisos, que pueden heredar unos de otros.',
            'commands' => 'El permiso, los alias y las respuestas de cada comando. También puedes desactivar comandos.',
            'interface' => 'Cómo se ve el servidor en la lista, la lista de jugadores, el scoreboard, la boss bar y sus animaciones.',
            'messages' => 'Lo que lee un jugador cuando no puede entrar o se le expulsa.',
            'limits' => 'Límites de paquetes y expulsiones por spam.',
        ],
    ],

    'assets' => [
        'title' => 'Los archivos de Minecraft se descargan de Mojang',
        'body' => 'Basalt Server no incluye contenido propietario de Minecraft. Cuando aceptas la :eula, descarga de Mojang el archivo del servidor oficial, lo verifica y extrae solo los datos que necesita. Esto pasa una vez por versión.',
    ],

];
