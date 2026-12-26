<?php

return [

    'hero' => [
        'title_highlight' => 'every server.',
        'title' => 'One address, :highlight',
        'body' => 'A Minecraft proxy rewritten from scratch in C++. Give your network one address, authenticate players and move them between servers, with built-in Java and Bedrock support. One native binary, no external JVM required.',
    ],

    'download' => 'Download the executable for your platform and run it once to generate config/. Add your backends to servers.toml, choose their forwarding schemes and start the proxy again. No runtime to install beside it.',

    'network' => [
        'pill' => 'Your network',
        'title' => 'One front door, your choice of servers',
        'body' => 'Put vanilla, Paper, Spigot, Fabric or Basalt Server behind the same proxy. Players join one public address; the proxy handles login and routes them to a backend. Each backend has its own address, protocol and forwarding scheme, so a network can mix server implementations.',
        'routes' => 'Routes are ordered lists. Forced hosts send a domain straight to a game mode, server groups collect several backends under one name, and fallback tries another eligible server when a connection fails. Players can use /server, and staff can use /send to move them between backends.',
        'health' => 'Optional TCP or Minecraft status checks spot unavailable servers before a player is sent there. They ship off; when enabled, routing skips servers marked down, but tries them anyway if every server in the route is down.',
    ],

    'specs' => [
        ['Core', 'C++, native binary, shared Basalt Wire network library'],
        ['Backends', 'Mixed server software, per-server forwarding'],
        ['Routing', 'Ordered fallback, forced hosts and server groups'],
        ['Plugins', 'WASM, .bppkg packages'],
        ['Configuration', 'Commented TOML files in config/'],
        ['Management', 'Console commands and optional HTTP API'],
        ['License', 'GPL-3.0'],
    ],

    'wasm' => [
        'title' => 'WASM plugins for the whole network',
        'body' => 'Write plugins in C++, Rust, Zig or another language that targets WebAssembly. Kiln creates, builds, checks and packs them as .bppkg files, with a manifest, a module and resources. The module is portable across Basalt platforms and compiled locally into a cache.',
        'api' => 'React to logins, server changes, chat and commands. Choose or refuse a destination, register backends, move players, send plugin messages and build network-wide interfaces. Player handles belong to the proxy session, so changing backend does not invalidate them.',
        'limits' => 'Callbacks run on a dedicated plugin thread, with execution budgets and sandbox limits. The operator grants access to console commands, network operations and packet interception explicitly. A plugin that overruns its time budget or repeatedly fails is disabled until reload.',
    ],

    'cards' => [
        'api' => [
            'title' => 'A network API',
            'body' => 'Events, commands, scheduled tasks, configuration and persistent player data, plus backend and player administration.',
        ],
        'client' => [
            'title' => 'Talk to the client',
            'body' => 'Titles, boss bars, tab lists and sidebars, plus dialogs, resource packs, cookies and transfers where the client protocol supports them.',
        ],
        'packages' => [
            'title' => 'Separate packages',
            'body' => 'Proxy plugins use .bppkg; server plugins use .bspkg. Gameplay, worlds and entities stay on the server.',
        ],
    ],

    'adapters' => [
        'pill' => 'Other plugin runtimes',
        'title' => 'BungeeCord and Velocity adapters',
        'body' => 'Existing Java plugins have an optional path through Stratum, the compatibility adapters running on Basalt Shim. Shim is embedded in the binary and starts when a Java plugin jar is present, with no external JDK to install.',
        'early' => 'These adapters are early. They implement parts of the BungeeCord and Velocity APIs; compatibility depends on the plugin and is not a promise that every jar will run unchanged. The native plugin API is WASM.',
    ],

    'routing' => [
        'pill' => 'Routing',
        'title' => 'A domain can lead straight to its game mode',
        'body' => 'Keep the default route for the main address and send a survival domain directly to survival. A server group expands into its members in the order you wrote them, without trying the same backend twice.',
        'scope' => 'All destinations are defined in this same file, each under a servers.<name> table. Changing the routes applies to new connections; players already online stay on their current backend.',
        'example' => 'Route example: define lobby-1, lobby-2 and survival under [servers] to use it.',
    ],

    'forwarding' => [
        'pill' => 'Identity forwarding',
        'title' => 'Match the backend, keep the identity',
        'body' => 'Authenticate Java players with Mojang at the proxy, then forward their identity using the scheme each backend expects. Choose Basalt, Velocity, BungeeCord, BungeeGuard, SafeNet or none per server.',
        'security' => 'Basalt forwarding signs the identity with an Ed25519 key; Velocity uses its shared-secret scheme. The proxy does not retry with a weaker scheme when authentication fails. BungeeCord-style forwarding and offline backends still need a private network or firewall that prevents direct player connections.',
        'match' => 'The backend must use the same forwarding scheme and credential.',
    ],

    'clients' => [
        'pill' => 'Client support',
        'title' => 'Java and Bedrock, through the same proxy',
        'body' => 'The core follows the current Minecraft Java release, with older clients translated at the edge. Compatibility is checked for each client and backend pair: a route skips backends that cannot serve that player, and an incompatible server change leaves the player where they are.',
        'translation' => 'With Basalt Server backends, translation can be delegated to the server. Other backends use the proxy\'s supported translation routes. This does not make every client version compatible with every backend, and modpack compatibility is not guaranteed.',
        'bedrock' => 'Enable the built-in Bedrock listener to bridge Bedrock players to Java backends, or delegate their sessions to Basalt Server. Bedrock joins the default route rather than forced hosts. Translation and client features have limits; the documentation lists the supported combinations.',
        'java' => 'Current protocol native, older versions supported through compatible routes.',
        'listener' => 'Built-in listener, off by default. NetherNet and RakNet transports.',
        'link' => 'Client and backend compatibility',
    ],

    'protection' => [
        'pill' => 'Built-in protection',
        'title' => 'Check suspicious connections before they reach a backend',
        'body' => 'The antibot tracks origin reputation and detects bursts of connections, failed logins and new addresses. During an attack, a small limbo world on the proxy checks client behaviour before letting a login reach a backend. Trusted and already verified origins avoid repeated checks.',
        'checks' => 'Gravity, movement, keep-alives and client information checks can be combined with a block or map captcha. Configure trusted and blocked IPs or CIDR ranges, blocklists and attack notifications in antibot.toml. This filters Minecraft connections; it does not replace protection against a saturated network link.',
    ],

    'limits' => [
        'admission' => [
            'title' => 'Bounded admission',
            'body' => 'Global and per-origin rate limits, separate status-request budgets, session caps and connection deadlines bound the work a login can create.',
        ],
        'backpressure' => [
            'title' => 'Backpressure',
            'body' => 'Per-session and global network-buffer budgets limit retained memory. Reads pause when the other end cannot keep up.',
        ],
        'balancer' => [
            'title' => 'Behind a load balancer',
            'body' => 'HAProxy PROXY protocol v1 and v2 can preserve the player address, accepted only from explicitly trusted IPs or CIDR ranges.',
        ],
    ],

    'ui' => [
        'pill' => 'Network UI',
        'title' => 'One look across your servers',
        'body' => 'Configure the server list, tab header and footer, sidebar and boss bar with the same MiniMessage text, placeholders, animations and conditional profiles. Profiles can change the presentation for a domain, client version or matching player condition.',
        'relay' => 'Server-list profiles can show the proxy\'s own values or relay selected fields from a backend or route, with cached responses and local values while a backend is unavailable. Tab list, sidebar and boss bar ship off; choose whether the proxy or the backend has priority when both draw UI. Tab decoration is Java only.',
    ],

    'access' => [
        'pill' => 'Access and commands',
        'title' => 'Manage players across the network',
        'groups' => 'Groups grant dotted permissions, wildcard rules and explicit denials, with inheritance and the most specific rule winning. Group membership, bans and whitelist entries are player state in .basalt/players.db, separate from the files that define your groups.',
        'commands' => 'Use /glist for the network, /server to choose a backend, and /send to move a player. Staff can ban, pardon, whitelist and kick at the proxy. Change command permissions, aliases and availability in commands.toml, and rewrite replies in messages.toml.',
        'custom' => 'Simple text commands such as /discord or /rules can live in configuration. Proxy commands also have a basalt: prefix so a backend command with the same name does not make them unreachable.',
    ],

    'operations' => [
        'pill' => 'Operations',
        'title' => 'A console for you, an API for your panel',
        'body' => 'Inspect sessions, traffic, completed logins and backend changes from the console. Logs go to the terminal and rotating files, with compressed archives and configurable retention.',
        'api' => 'The optional HTTP API uses a generated bearer token and exposes proxy state plus player send, kick and configuration reload actions. Each action can be disabled for a panel that should only read state. It ships off and binds to loopback by default.',
        'reload' => 'Reload supported configuration and plugins from the console, or opt into file watching. Invalid configuration is rejected while the running settings remain in place; listener and runtime changes need a restart.',
        'token' => 'The token lives in .basalt/api.token. Put TLS in front of the API when exposing it beyond a private network.',
    ],

    'config' => [
        'title' => 'A file for each part of the network',
        'body' => 'The proxy generates commented TOML files on first start. Network listeners, routing, protection, permissions and presentation each have their own place, so changing the MOTD does not mean searching through forwarding secrets.',
        'files' => [
            'proxy' => 'listeners, authentication, runtime, plugins',
            'servers' => 'backends, routes, health checks',
            'antibot' => 'reputation, limbo, captcha, blocklists',
            'limits' => 'packet and traffic limits',
            'remote' => 'HTTP administration API',
            'groups' => 'permission groups',
            'commands' => 'permissions, aliases, custom commands',
            'messages' => 'player and command messages',
            'server_list' => 'MOTD, profiles, backend status relay',
            'tab_list' => 'tab header and footer',
            'scoreboard' => 'sidebar',
            'boss_bar' => 'boss bar',
            'animations' => 'shared text animations',
        ],
    ],

    'cta' => [
        'title' => 'Put your network behind one address.',
        'body' => 'One native binary, commented configuration and a plugin API built for the whole network. Basalt Proxy is in early development; test your backends and plugins before a public rollout.',
    ],

];
