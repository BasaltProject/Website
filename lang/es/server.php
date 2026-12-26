<?php

return [

    'hero' => [
        'title_highlight' => 'reconstruido.',
        'title' => 'El servidor de Minecraft, :highlight',
        'body' => 'Hemos vuelto a escribir el servidor de Minecraft por completo en C++, para jugadores de Java y Bedrock. Se distribuye como un binario nativo para cada plataforma. El objetivo es que se juegue exactamente igual que vanilla, y no hay un recolector de basura que pause el tick.',
    ],

    'download' => 'Es un solo binario y no hay que instalar nada más. Descárgalo, dale permisos de ejecución (chmod +x en Linux y macOS) y arráncalo. La primera vez te pedirá que aceptes la EULA y creará su configuración en la misma carpeta.',

    'parity' => [
        'title' => 'La paridad es el requisito',
        'body' => 'Basalt Server está hecho para comportarse exactamente igual que el servidor oficial sin plugins: la misma semilla, el mismo mundo, los mismos drops, el mismo daño, la misma redstone y los mismos mobs, bugs incluidos. Ese es el criterio para dar por bueno cada sistema. La paridad todavía no está completa: faltan algunas mecánicas.',
        'opt_in' => 'Si algo hace que el juego se comporte de forma distinta a vanilla, tienes que activarlo tú. Los comentarios de la configuración generada te avisan de cuáles son esas opciones. Por defecto, la jugabilidad es siempre la de vanilla.',
    ],

    'clients' => [
        'title' => 'Todos los clientes, un solo servidor',
        'body' => 'Basalt sigue la versión más reciente de Minecraft en lugar de quedarse en una fija. El núcleo solo habla un protocolo, el actual. Los demás clientes se adaptan antes de llegar a él, así que el código del juego ni se entera de que existen clientes antiguos.',
        'list' => [
            [
                'Java Edition actual',
                'Directa, sin traducción',
            ],
            [
                'Java Edition anterior',
                'Se traduce al entrar',
            ],
            [
                'Bedrock Edition',
                'Integrada, sin proxy ni plugins extra',
            ],
        ],
    ],

    'specs' => [
        [
            'Lenguaje',
            'C++',
        ],
        [
            'Java Edition',
            ':java nativa, admite versiones anteriores',
        ],
        [
            'Bedrock Edition',
            ':bedrock, en los mismos mundos que Java',
        ],
        [
            'Distribución',
            'Binarios nativos para Linux, macOS, Windows, Android y FreeBSD',
        ],
        [
            'Formato de mundos',
            'Regiones bsw por defecto; los mundos Anvil y Linear se leen y se convierten',
        ],
        [
            'API de plugins',
            'WASM, paquetes .bspkg',
        ],
        [
            'Plugins de Bukkit',
            'Opcionales, con Basalt Shim',
        ],
        [
            'Configuración',
            'config/, un archivo TOML para cada tema',
        ],
        [
            'Gestión',
            'API REST y WebSocket, y el protocolo de gestión de vanilla, con autenticación por token',
        ],
        [
            'Licencia',
            'GPL-3.0',
        ],
    ],

    'wasm' => [
        'title' => 'WASM, en sandbox y empaquetados',
        'body' => 'Los plugins son módulos WASM. Puedes escribirlos en el lenguaje que prefieras, aunque recomendamos C++, Rust y Zig. Cada uno se empaqueta en un archivo :bspkg con un manifiesto, el módulo y sus recursos. Se ejecutan en una sandbox con un límite de tiempo y otro de memoria, así que si un plugin falla, se detiene sin tumbar el servidor.',
        'kiln' => 'Kiln es la herramienta de línea de comandos para plugins. Los crea, compila, comprueba y empaqueta, y la primera vez descarga el compilador que necesita. El mismo archivo funciona en todas las plataformas de Basalt. Cada servidor lo compila una vez y guarda el resultado en caché.',
    ],

    'bukkit' => [
        'title' => 'Conserva tus plugins',
        'info_label' => 'Soporte de Bukkit: cómo funciona',
        'info' => 'Funciona con Basalt Shim, una máquina Java integrada en el binario del servidor. No arranca nada de Java hasta que hay un jar en plugins/, y no necesitas instalar un JDK.',
        'body' => 'La mayoría de los plugins que existen son de Bukkit, Spigot y Paper, y nunca se van a reescribir. Basalt los ejecuta con Basalt Shim, sin una JVM externa. La compatibilidad sigue creciendo. En la documentación tienes lo que se sabe que funciona.',
        'no_java' => 'No tienes que instalar un JDK ni indicar dónde está Java. Si no hay ningún jar en plugins/, la máquina Java ni siquiera arranca.',
        'how' => 'Cómo funciona',
        'choices' => [
            [
                'Máximo rendimiento, sin ninguna JVM',
                'Plugins WASM',
            ],
            [
                'Un plugin que ya existe',
                'Un jar de Bukkit',
            ],
            [
                'Las dos cosas a la vez',
                'Funcionan juntos',
            ],
        ],
    ],

    'worlds' => [
        'pill' => 'Mundos',
        'title' => 'Varios mundos desde el principio',
        'is' => 'es',
        'body' => 'No es un plugin añadido a un servidor pensado para una sola partida. Aquí un mundo :is una dimensión. No hay una carpeta con tres dimensiones escondidas dentro, ni un sistema que aparente otra cosa.',
        'file' => ':file dice qué mundos cargar, y nada más. Nunca borra nada.',
        'points' => [
            'Añade una tabla y el mundo se crea. Si su carpeta ya existe, se importa.',
            'Quita una tabla y el mundo deja de cargarse. Los archivos se quedan donde están. Si vuelves a ponerla, el mundo se carga tal como estaba.',
            'Con linked_to, un mismo servidor puede tener varios grupos completos de dimensiones, cada uno con su Nether, su End y sus portales. No hace falta nada que modifique los viajes por portal.',
            'Cada mundo guarda su propio settings.toml en su carpeta. Si copias, mueves o borras el mundo, sus ajustes van con él.',
            'Al arrancar, los mundos Anvil y Linear se convierten a bsw, el formato de regiones de Basalt. Se comprueba cada chunk y se conserva el original. Para migrar un mundo, copia la carpeta y arranca. No hace falta pasar antes ningún conversor.',
        ],
        'example' => 'Cuatro mundos en un solo archivo, de tipo :normal, :flat y :void. Este último es el del lobby, que no necesita generar un terreno que nadie va a ver.',
    ],

    'players' => [
        'pill' => 'Datos de jugadores',
        'title' => 'Los datos de los jugadores van aparte del mundo',
        'body' => 'Vanilla guarda :dat dentro de la carpeta del mundo. Por eso reiniciar un mapa siempre ha sido más peligroso de lo que parece. Basalt guarda :db junto a :worlds, nunca dentro de un mundo.',
        'reset' => 'Puedes reiniciar el mapa, copiar un mundo a un servidor de pruebas o borrar una dimensión entera. Nadie pierde su grupo, su sitio en la whitelist ni nada de lo que el servidor sabe de cada jugador.',
        'rule_label' => 'La regla que lo decide',
        'rule' => 'La configuración la escribes tú. El estado lo escribe el servidor.',
        'points' => [
            'La configuración está en config/. El estado está en players.db o en la carpeta del mundo. Nada está en los dos sitios.',
            'No hay una lista de operadores en los archivos de configuración. /op escribe en la base de datos, así que ningún comando te cambia un archivo que estés editando.',
            'groups.toml dice qué es cada grupo. players.db dice quién está en él.',
        ],
    ],

    'ui' => [
        'pill' => 'Interfaz del servidor',
        'title' => 'Lista de jugadores, scoreboard y boss bar, de serie',
        'body' => 'Todos los servidores acaban instalando tres plugins para esto. Aquí son archivos en :config, y todos se escriben igual.',
        'profiles' => 'Los perfiles funcionan igual en todos los archivos que muestran algo en pantalla. De los perfiles que cumplen sus condiciones, gana el de mayor prioridad. Lo que ese perfil no defina se toma del perfil por defecto.',
        'cards' => [
            [
                'Los mismos placeholders en todas partes',
                'Los nombres %basalt_server_*% y %basalt_player_*% sirven en la lista de servidores, la lista de jugadores, el scoreboard, la boss bar y los mensajes. Los plugins registran los suyos en el mismo sitio, así que funcionan en todos los lugares donde funcionan los de Basalt. No hay que instalar nada más.',
            ],
            [
                'Las animaciones se definen una vez',
                'Escribe una lista de fotogramas en animations.toml y úsala donde quieras con %basalt_animation_<name>%. El fotograma depende del reloj, no de un contador por jugador. Todos ven el mismo, y la animación no vuelve a empezar cuando entra alguien.',
            ],
            [
                'Solo envía lo que ha cambiado',
                'Al redibujar un panel, solo se envía un paquete si el texto es distinto. Un panel que no cambia no cuesta nada, por mucho que se redibuje.',
            ],
        ],
        'defaults_title' => 'Lo que viene activado tiene un motivo.',
        'defaults' => 'La lista de jugadores viene activada porque la cabecera y el pie son decoración y no pueden molestar. El scoreboard y la boss bar vienen desactivados porque tapan parte de la pantalla, y eso debes decidirlo tú. Además, esa decoración es solo para Java, y el propio archivo lo dice. A los jugadores de Bedrock no les falta nada por un fallo de envío: su juego no tiene dónde mostrarlo.',
    ],

    'permissions' => [
        'pill' => 'Permisos',
        'title' => 'Grupos que hacen lo que pone',
        'body' => 'Los permisos son nombres separados por puntos. Un :star al final incluye todo lo que hay por debajo, y un :minus al principio deniega el permiso. Gana la regla más específica, da igual el orden en que las escribas. Lo que nadie concede queda denegado.',
        'ranking' => 'No hay una jerarquía oculta entre los grupos, y ninguno recibe permisos por llamarse de cierta forma. Un grupo puede hacer exactamente lo que está escrito. También puede heredar de otro y añadir o quitar permisos.',
    ],

    'commands' => [
        'pill' => 'Comandos',
        'title' => 'Renómbralo, quítalo o cambia sus textos',
        'body' => 'En un solo archivo decides qué permiso pide cada comando, cómo se llama, qué responde y si existe o no.',
        'points' => [
            [
                'Elige qué permiso pide',
                'Puedes usar un permiso que tus moderadores ya tienen, en lugar de darles uno nuevo. commands.toml dice qué permiso hace falta y groups.toml decide quién lo tiene. La relación solo va en ese sentido.',
            ],
            [
                'Desactívalo',
                'Un comando desactivado no se registra. No es que dé un error al usarlo, es que no existe.',
            ],
            [
                'Ponle otros nombres',
                'Cualquier comando puede tener alias, incluso los que ya traían los suyos.',
            ],
            [
                'Cambia lo que responde',
                'Puedes sustituir cualquier respuesta del servidor. Se identifica por la clave de traducción que usa normalmente, y %1% y %2% son los valores que iba a rellenar.',
            ],
        ],
        'note_title' => 'Antes de cambiar un texto, ten esto en cuenta.',
        'note' => 'Por defecto, el servidor envía la clave de traducción y cada jugador ve el mensaje en su idioma. Si cambias uno, pasa a ser un texto fijo: todos lo ven igual, en el idioma en que lo hayas escrito. Ese es el precio, y por eso no hay tablas por idioma. Lo normal es que un servidor se dirija a una sola comunidad, no que sea multilingüe.',
    ],

    'config' => [
        'pill' => 'Configuración',
        'title' => 'Un archivo para cada tema, no uno para todo',
        'files' => [
            'server' => 'red, registros, rendimiento',
            'worlds' => 'qué mundos se cargan y cómo',
            'groups' => 'grupos de permisos',
            'commands' => 'permisos, alias, textos',
            'server_list' => 'cómo se ve el servidor en la lista',
            'tab_list' => 'el panel que sale al pulsar Tab',
            'scoreboard' => 'el panel lateral',
            'boss_bar' => 'la barra de arriba',
            'animations' => 'textos animados para los demás',
        ],
        'body' => 'Los archivos se generan en el primer arranque, con comentarios y los valores por defecto de vanilla. Si en ese momento hay un :properties, se importa una sola vez. Para traer un servidor que ya tienes, basta con copiarlo.',
    ],

    'port' => [
        'pill' => 'No es un port',
        'title' => 'Aquí nada se hereda por accidente',
        'body' => 'La paridad decide cómo se comporta el juego, no cómo está hecho el software que lo rodea. Un fork hereda quince años de decisiones acumuladas, las quiera o no. Basalt no arrastra ninguna.',
        'defaults' => 'El servidor viene con 80 plazas en lugar de 20, porque 20 es una cifra de 2010 y nada en el servidor depende de ella. Lo que se anuncia en la lista de servidores es un ajuste aparte: un perfil puede mostrar lo que quiera sin cambiar quién entra de verdad. Un mundo es una dimensión. El estado de los jugadores no se guarda dentro de un mapa. Nada de esto son arreglos sobre algo más antiguo, porque no había nada más antiguo.',
    ],

    'assets' => [
        'pill' => 'Contenido del juego',
        'title' => 'No incluye nada propietario',
        'body' => 'Basalt Server no contiene ni distribuye contenido propietario de Minecraft. No trae estructuras, tablas de botín, datapacks, texturas ni archivos jar.',
        'eula' => 'Cuando aceptas la :eula, el servidor descarga de Mojang el archivo del servidor oficial y comprueba su SHA-1. Después extrae solo los datos que necesita y los guarda en una caché local. Esto pasa una vez por versión. En los siguientes arranques no se usan ni la red ni ese archivo.',
    ],

    'cta' => [
        'title' => 'Cuando quieras.',
        'body' => 'Un solo binario, sin ningún runtime que instalar aparte, y una carpeta de configuración que se explica sola desde el primer arranque.',
    ],

];
