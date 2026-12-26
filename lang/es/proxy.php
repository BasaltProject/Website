<?php

return [

    'hero' => [
        'title_highlight' => 'todos tus servidores.',
        'title' => 'Una dirección, :highlight',
        'body' => 'Un proxy de Minecraft reescrito desde cero en C++. Con él, tu red tiene una sola dirección. El proxy autentica a los jugadores y los mueve entre servidores, con soporte integrado para Java y Bedrock. Es un solo binario nativo y no necesita una JVM externa.',
    ],

    'download' => 'Descarga el ejecutable de tu plataforma y arráncalo una vez para que genere config/. Añade tus backends a servers.toml, elige el método de forwarding de cada uno y vuelve a arrancar el proxy. No hay ningún runtime que instalar aparte.',

    'network' => [
        'pill' => 'Tu red',
        'title' => 'Una sola puerta de entrada para los servidores que elijas',
        'body' => 'Pon vanilla, Paper, Spigot, Fabric o Basalt Server detrás del mismo proxy. Los jugadores entran por una única dirección pública. El proxy se encarga del inicio de sesión y los envía a un backend. Cada backend tiene su dirección, su protocolo y su método de forwarding, así que puedes mezclar distintos tipos de servidor en la misma red.',
        'routes' => 'Una ruta es una lista ordenada de servidores. Con los forced hosts, un dominio lleva directamente a una modalidad. Los grupos reúnen varios backends bajo un mismo nombre. Si una conexión falla, el fallback prueba con otro servidor válido. Los jugadores pueden cambiar de backend con /server, y el staff puede moverlos con /send.',
        'health' => 'Puedes activar comprobaciones por TCP o con la consulta de estado de Minecraft para detectar servidores caídos antes de enviar allí a un jugador. Vienen desactivadas. Si las activas, el proxy se salta los servidores marcados como caídos. Si todos los de la ruta lo están, los prueba de todas formas.',
    ],

    'specs' => [
        [
            'Núcleo',
            'C++, binario nativo, comparte la biblioteca de red Basalt Wire',
        ],
        [
            'Backends',
            'Distintos tipos de servidor, con forwarding para cada uno',
        ],
        [
            'Rutas',
            'Fallback ordenado, forced hosts y grupos de servidores',
        ],
        [
            'Plugins',
            'WASM, paquetes .bppkg',
        ],
        [
            'Configuración',
            'Archivos TOML con comentarios en config/',
        ],
        [
            'Gestión',
            'Comandos de consola y API HTTP opcional',
        ],
        [
            'Licencia',
            'GPL-3.0',
        ],
    ],

    'wasm' => [
        'title' => 'Plugins WASM para toda la red',
        'body' => 'Escribe plugins en C++, Rust, Zig u otro lenguaje que compile a WebAssembly. Kiln los crea, compila, comprueba y empaqueta en archivos .bppkg, con un manifiesto, un módulo y recursos. El mismo módulo sirve para todas las plataformas de Basalt. Se compila en tu máquina y el resultado se guarda en caché.',
        'api' => 'Tus plugins pueden reaccionar a inicios de sesión, cambios de servidor, mensajes del chat y comandos. También pueden elegir o rechazar un destino, registrar backends, mover jugadores, enviar mensajes de plugin y crear interfaces para toda la red. El identificador de cada jugador pertenece a su sesión en el proxy, así que sigue siendo válido aunque cambie de backend.',
        'limits' => 'El código de los plugins se ejecuta en un hilo dedicado a ellos, con límites de ejecución y de sandbox. Tú decides de forma explícita si un plugin puede usar comandos de consola, hacer operaciones de red o interceptar paquetes. Si un plugin supera su límite de tiempo o falla varias veces, queda desactivado hasta que lo recargues.',
    ],

    'cards' => [
        'api' => [
            'title' => 'Una API para la red',
            'body' => 'Eventos, comandos, tareas programadas, configuración y datos persistentes de jugadores. También permite administrar backends y jugadores.',
        ],
        'client' => [
            'title' => 'Comunícate con el cliente',
            'body' => 'Títulos, boss bars, listas de jugadores y sidebars. También diálogos, resource packs, cookies y transferencias, si el protocolo del cliente los admite.',
        ],
        'packages' => [
            'title' => 'Paquetes separados',
            'body' => 'Los plugins del proxy usan .bppkg y los del servidor, .bspkg. La jugabilidad, los mundos y las entidades se quedan en el servidor.',
        ],
    ],

    'adapters' => [
        'pill' => 'Otros tipos de plugins',
        'title' => 'Adaptadores para BungeeCord y Velocity',
        'body' => 'Si ya tienes plugins de Java, puedes probarlos con Stratum, los adaptadores de compatibilidad que funcionan sobre Basalt Shim. Es opcional. Shim viene dentro del binario y arranca cuando hay un jar de un plugin de Java. No hay que instalar un JDK externo.',
        'early' => 'Estos adaptadores están en una fase temprana y solo cubren partes de las API de BungeeCord y Velocity. La compatibilidad depende de cada plugin, y no prometemos que todos los jar funcionen sin cambios. La API nativa de plugins es WASM.',
    ],

    'routing' => [
        'pill' => 'Rutas',
        'title' => 'Un dominio puede llevar directo a su modalidad',
        'body' => 'Deja la ruta por defecto para la dirección principal y envía el dominio de survival directamente a survival. Si una ruta incluye un grupo, se prueban sus servidores en el orden en que los escribiste, sin repetir ningún backend.',
        'scope' => 'Todos los destinos se definen en este mismo archivo, cada uno en su tabla servers.<name>. Si cambias las rutas, el cambio afecta a las conexiones nuevas. Los jugadores que ya están dentro siguen en su backend.',
        'example' => 'Ejemplo de rutas. Para usarlo, define lobby-1, lobby-2 y survival en [servers].',
    ],

    'forwarding' => [
        'pill' => 'Forwarding de identidad',
        'title' => 'Cada backend recibe la identidad a su manera',
        'body' => 'El proxy autentica a los jugadores de Java con Mojang y después envía su identidad al backend. Para cada servidor eliges el método que espera recibir: Basalt, Velocity, BungeeCord, BungeeGuard, SafeNet o ninguno.',
        'security' => 'El forwarding de Basalt firma la identidad con una clave Ed25519. El de Velocity usa su sistema de secreto compartido. Si la autenticación falla, el proxy no lo intenta con un método más débil. Con el forwarding de tipo BungeeCord y con backends en modo offline sigues necesitando una red privada o un firewall que impida a los jugadores conectarse directamente.',
        'match' => 'El backend debe usar el mismo método de forwarding y la misma credencial.',
    ],

    'clients' => [
        'pill' => 'Compatibilidad de clientes',
        'title' => 'Java y Bedrock a través del mismo proxy',
        'body' => 'El núcleo sigue la versión actual de Minecraft Java, y los clientes antiguos se traducen al entrar. El proxy comprueba si cada cliente es compatible con cada backend. Al seguir una ruta, se salta los backends que no pueden atender a ese jugador. Si alguien intenta cambiar a un servidor incompatible, se queda donde está.',
        'translation' => 'Si el backend es Basalt Server, puedes dejar que traduzca el servidor. Con los demás backends, se usan las traducciones que admite el proxy. Esto no significa que cualquier versión del cliente funcione con cualquier backend, y la compatibilidad con modpacks no está garantizada.',
        'bedrock' => 'Activa el listener de Bedrock integrado para conectar a esos jugadores con backends de Java, o deja sus sesiones en manos de Basalt Server. Los jugadores de Bedrock entran por la ruta por defecto, no por los forced hosts. La traducción y las funciones del cliente tienen límites. En la documentación están las combinaciones admitidas.',
        'java' => 'Protocolo actual nativo. Las versiones anteriores se admiten mediante rutas compatibles.',
        'listener' => 'Listener integrado, desactivado por defecto. Transportes NetherNet y RakNet.',
        'link' => 'Compatibilidad entre clientes y backends',
    ],

    'protection' => [
        'pill' => 'Protección integrada',
        'title' => 'Comprueba las conexiones sospechosas antes de que lleguen a un backend',
        'body' => 'El antibot guarda la reputación de cada origen y detecta oleadas de conexiones, inicios de sesión fallidos y direcciones nuevas. Durante un ataque, los jugadores pasan primero por un limbo, un pequeño mundo dentro del proxy. Allí se comprueba cómo se comporta el cliente antes de dejarlo llegar a un backend. Los orígenes de confianza y los ya verificados no repiten las comprobaciones.',
        'checks' => 'Puedes combinar las comprobaciones de gravedad, movimiento, keep-alive e información del cliente con un captcha de bloques o de mapa. En antibot.toml configuras las IP o rangos CIDR de confianza y bloqueados, las listas de bloqueo y los avisos de ataque. Todo esto filtra conexiones de Minecraft. No sustituye a la protección contra ataques que saturan la red.',
    ],

    'limits' => [
        'admission' => [
            'title' => 'Entradas con límite',
            'body' => 'Hay límites de frecuencia globales y por origen, cupos aparte para las consultas de estado, un máximo de sesiones y plazos de conexión. Así se limita el trabajo que puede causar un inicio de sesión.',
        ],
        'backpressure' => [
            'title' => 'Control de flujo',
            'body' => 'La memoria de los búferes de red tiene un límite por sesión y otro global. Si el otro extremo no da abasto, el proxy deja de leer hasta que se recupere.',
        ],
        'balancer' => [
            'title' => 'Detrás de un balanceador de carga',
            'body' => 'El protocolo PROXY de HAProxy, v1 y v2, permite conservar la dirección del jugador. Solo se acepta desde las IP o rangos CIDR que marques como de confianza.',
        ],
    ],

    'ui' => [
        'pill' => 'Interfaz de la red',
        'title' => 'La misma imagen en todos tus servidores',
        'body' => 'Configura la lista de servidores, la cabecera y el pie de la lista de jugadores, la sidebar y la boss bar. En todas usas MiniMessage, placeholders, animaciones y perfiles con condiciones. Un perfil puede cambiar lo que se ve según el dominio, la versión del cliente o una condición del jugador.',
        'relay' => 'En la lista de servidores, un perfil puede mostrar los datos del proxy o algunos campos de un backend o una ruta. Las respuestas se guardan en caché y, si un backend no está disponible, se muestran los valores locales. La lista de jugadores, la sidebar y la boss bar vienen desactivadas. Si el proxy y el backend muestran su propia interfaz, tú eliges cuál tiene prioridad. La decoración de la lista de jugadores es solo para Java.',
    ],

    'access' => [
        'pill' => 'Acceso y comandos',
        'title' => 'Gestiona a los jugadores en toda la red',
        'groups' => 'Los permisos son nombres separados por puntos. Un grupo puede concederlos, usar comodines o denegarlos de forma explícita. Los grupos heredan unos de otros y gana la regla más específica. Los miembros de cada grupo, los baneos y la whitelist son estado de los jugadores y se guardan en .basalt/players.db, aparte de los archivos que definen tus grupos.',
        'commands' => 'Usa /glist para ver la red, /server para elegir un backend y /send para mover a un jugador. Desde el proxy, el staff puede banear, desbanear, expulsar y gestionar la whitelist. En commands.toml cambias los permisos y los alias de los comandos, y decides cuáles están disponibles. En messages.toml cambias las respuestas.',
        'custom' => 'Los comandos que solo muestran un texto, como /discord o /rules, se pueden crear en la configuración. Los comandos del proxy también funcionan con el prefijo basalt:, así que siguen disponibles aunque un backend tenga otro con el mismo nombre.',
    ],

    'operations' => [
        'pill' => 'Administración',
        'title' => 'Una consola para ti y una API para tu panel',
        'body' => 'En la consola puedes ver las sesiones, el tráfico, los inicios de sesión completados y los cambios de backend. Los registros salen en la terminal y se guardan en archivos que van rotando. Los antiguos se comprimen, y tú decides cuánto tiempo se conservan.',
        'api' => 'La API HTTP es opcional y usa un token bearer que se genera automáticamente. Permite consultar el estado del proxy, mover y expulsar jugadores y recargar la configuración. Puedes desactivar cada acción por separado, por ejemplo si tu panel solo debe consultar el estado. La API viene desactivada y, por defecto, solo escucha en loopback.',
        'reload' => 'Desde la consola puedes recargar los plugins y la configuración que lo permita. También puedes activar la recarga automática al cambiar los archivos. Si la configuración no es válida, se rechaza y el proxy sigue con la que tenía. Los cambios en los listeners y en el runtime necesitan un reinicio.',
        'token' => 'El token está en .basalt/api.token. Si expones la API fuera de una red privada, ponle TLS delante.',
    ],

    'config' => [
        'title' => 'Un archivo para cada parte de la red',
        'body' => 'En el primer arranque, el proxy genera archivos TOML con comentarios. Los listeners de red, las rutas, la protección, los permisos y el aspecto tienen cada uno su sitio. Así, para cambiar el MOTD no tienes que buscar entre los secretos de forwarding.',
        'files' => [
            'proxy' => 'listeners, autenticación, runtime, plugins',
            'servers' => 'backends, rutas, comprobaciones de estado',
            'antibot' => 'reputación, limbo, captcha, listas de bloqueo',
            'limits' => 'límites de paquetes y tráfico',
            'remote' => 'API HTTP de administración',
            'groups' => 'grupos de permisos',
            'commands' => 'permisos, alias, comandos propios',
            'messages' => 'mensajes para jugadores y de comandos',
            'server_list' => 'MOTD, perfiles, datos del backend',
            'tab_list' => 'cabecera y pie de la lista de jugadores',
            'scoreboard' => 'sidebar',
            'boss_bar' => 'boss bar',
            'animations' => 'animaciones de texto compartidas',
        ],
    ],

    'cta' => [
        'title' => 'Pon tu red detrás de una sola dirección.',
        'body' => 'Un solo binario nativo, archivos de configuración con comentarios y una API de plugins pensada para toda la red. Basalt Proxy está en desarrollo temprano. Prueba tus backends y plugins antes de abrir la red al público.',
    ],

];
