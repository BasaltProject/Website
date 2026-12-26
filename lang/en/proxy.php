<?php

return [

    'intro' => 'A Minecraft proxy for Java and Bedrock players, written from scratch in C++. It gives your network one address, signs players in and moves them between your servers. It runs as one native binary, with no Java to install.',

    'download' => 'Download the executable for your platform and run it once to generate config/. Add your backends to servers.toml, choose their forwarding schemes and start the proxy again. No runtime to install beside it.',

    'routing' => [
        'title' => 'Send each player to the right server',
        'body' => 'Players join one address and the proxy picks a server from an ordered list. If one does not answer, it tries the next. A domain can lead straight to a game mode, and several servers can share one name as a group.',
        'move' => 'Players change server with /server, and staff move them with /send.',
        'health' => 'Optional health checks find servers that are down before a player is sent there. They are off by default.',
        'docs' => 'Routing documentation',
    ],

    'forwarding' => [
        'title' => 'Keep the servers you already have',
        'body' => 'You can mix vanilla, Paper, Spigot, Fabric and Basalt servers. The proxy signs players in with Mojang and passes their identity on, using the scheme you choose for each server.',
        'columns' => [
            'scheme' => 'Scheme',
            'proof' => 'How the server knows it is the proxy',
            'servers' => 'Works with',
        ],
        'schemes' => [
            ['Basalt', 'Ed25519 signature, valid once', 'Basalt Server'],
            ['Velocity', 'Signature with a shared secret', 'Basalt Server, Paper and forks, Fabric with a mod'],
            ['BungeeGuard', 'Shared token', 'Basalt Server, servers with the BungeeGuard plugin'],
            ['SafeNet', 'Shared passphrase', 'Basalt Server'],
            ['BungeeCord', 'It cannot tell', 'Basalt Server, any server with BungeeCord support'],
        ],
        'warning' => 'With any scheme, keep your servers behind a firewall or on a private network, so that players can only reach them through the proxy.',
        'docs' => 'Forwarding documentation',
    ],

    'clients' => [
        'title' => 'Java and Bedrock on the same network',
        'java' => 'The proxy speaks :version and translates older clients. Not every version works with every server: if a server cannot take a player, the proxy skips it, and a failed change leaves the player where they were. Modpacks are not guaranteed to work.',
        'bedrock' => 'Up to :version. Turn on the built-in listener, which is off by default, to let Bedrock players into Java servers or to hand them over to Basalt Server. They use the default route, without forced hosts, and some features have limits.',
        'docs' => 'Client and server compatibility',
    ],

    'protection' => [
        'title' => 'Stop bots before they reach your servers',
        'body' => 'The antibot is on by default and remembers how each address behaves. During an attack, new players first pass through a small empty world on the proxy, where it checks that they move and respond like a real client. It can also show a captcha.',
        'limits' => 'Connection, login and memory limits keep a flood from exhausting the proxy. It does not replace network protection: if the attack fills your connection, it has to be filtered before it reaches your machine.',
        'docs' => 'Antibot documentation',
    ],

    'plugins' => [
        'title' => 'Plugins for the whole network',
        'body' => 'They can react to logins, chat, commands and server changes, choose where a player goes and show menus, titles and boss bars. Lua and WebAssembly plugins run in a sandbox, and you decide which ones may run console commands, use the network or read packets.',
        'lua' => [
            'title' => 'Lua',
            'body' => 'Scripts that run as they are, with nothing to compile. The easiest way to start.',
            'link' => 'Write a plugin in Lua',
        ],
        'wasm' => [
            'title' => 'WebAssembly',
            'body' => 'Compiled and faster, from C, C++, Rust, Zig, Go, Kotlin, C#, Java or AssemblyScript.',
            'link' => 'Choose a language',
        ],
        'java' => [
            'title' => 'Velocity and BungeeCord',
            'body' => 'Existing jars run on Basalt Shim, a Java machine inside the proxy. This support is early and covers only part of both APIs, so test your plugins before relying on it.',
            'link' => 'Java plugins on the proxy',
        ],
    ],

    'config' => [
        'title' => 'What you can configure',
        'body' => 'The proxy writes these files to config/ on first start, with comments. Most changes apply with the reload command, and an invalid file is rejected without stopping the proxy.',
        'files' => [
            'proxy' => 'Listeners, sign-in, performance and plugins.',
            'servers' => 'Your servers, routes, groups and health checks.',
            'antibot' => 'Checks, captcha, and trusted or blocked addresses.',
            'limits' => 'Packet and spam limits.',
            'groups' => 'Permission groups for the whole network.',
            'commands' => 'Permissions, aliases and your own text commands, such as /discord.',
            'interface' => 'The server list entry, the tab list, the scoreboard, the boss bar and their animations.',
            'messages' => 'Kick messages and command replies.',
            'remote' => 'An HTTP API for your panel, off by default.',
        ],
    ],

];
