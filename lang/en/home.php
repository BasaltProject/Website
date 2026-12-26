<?php

return [

    'title' => 'A Minecraft server rewritten from scratch',

    'hero' => [
        'title' => 'A Minecraft server in C++ for Java and Bedrock',
        'body' => 'Basalt implements Minecraft :version from scratch and aims to match vanilla, bugs included. It ships as one native binary per platform, so there is no Java to install and no garbage collector to pause the tick.',
    ],

    'download' => 'Download Basalt',
    'read_docs' => 'Read the docs',

    'stats' => [
        'minecraft_note' => 'Native, older versions supported',
        'crossplay_value' => 'Built in',
        'crossplay_note' => 'Java and Bedrock',
        'platforms' => 'Platforms',
        'license' => 'License',
        'license_note' => 'Open source',
    ],

    'editions' => [
        'title' => 'Java and Bedrock players join the same world',
        'body' => 'Both editions connect directly to the server and share worlds, players and chat. Older Java clients are translated as they connect.',
        'columns' => [
            'client' => 'Client',
            'versions' => 'Versions',
            'port' => 'Default port',
            'how' => 'How it connects',
        ],
        'rows' => [
            'java' => [
                'client' => 'Java, current',
                'how' => 'Natively. This is the version the server itself runs.',
            ],
            'older' => [
                'client' => 'Java, older',
                'versions' => ':oldest and later',
                'how' => 'Translated one version at a time. Blocks and items the client lacks are shown as something similar.',
            ],
            'bedrock' => [
                'client' => 'Bedrock',
                'versions' => 'Up to :version',
                'how' => 'Built into the server and on by default.',
            ],
        ],
        'limits' => 'Bedrock support is newer. Player identities are not verified with Xbox Live, and the whitelist, bans and player limit do not apply to Bedrock players yet.',
        'docs' => 'Client versions and Bedrock',
    ],

    'plugins' => [
        'title' => 'Write plugins in Lua or compile them to WebAssembly',
        'lua_title' => 'Lua for most plugins',
        'lua' => 'This is a complete plugin. Put it in plugins/ next to its manifest, and reload it with a command after each change.',
        'wasm_title' => 'WebAssembly for heavy work',
        'wasm' => 'Use the same API from C, C++, Rust, Zig, Go, Kotlin, C#, Java or AssemblyScript. Kiln, the build tool, downloads the compiler if you do not have one.',
        'bukkit_title' => 'Bukkit, Spigot and Paper jars',
        'bukkit' => 'Put the jar in the same folder. Basalt runs it on Shim, a Java machine built into the server. Compatibility is still growing, so check your plugins first.',
        'bukkit_docs' => 'What works today',
        'limits' => 'Lua and WebAssembly plugins run in a sandbox with time and memory limits. If one fails, the server keeps running.',
        // Shown on the server page.
        'text' => 'Text is authored in MiniMessage and rendered through the component model, never through legacy colour codes.',
        'docs' => 'Plugin documentation',
    ],

    'timings' => [
        'title' => 'See what each tick spends its time on',
        'body' => 'The profiler is part of the server. Run /timings start, wait, then /timings report: you get a link to a report that breaks the tick down by system, entity type and plugin.',
        'share' => 'Share of the tick',
        'caption' => 'Part of a real report: :seconds seconds on an :cpu, with :players player and :entities entities. Basalt :version, a development build.',
        'docs' => 'Profiling documentation',
    ],

    'projects' => [
        'title' => 'Basalt Server and Basalt Proxy',
        'intro' => 'Run the server on its own, or put the proxy in front of several. Both are open source, and so is :wire, the network layer they share.',
        'get' => 'Get :name',
        'source' => 'Source',
    ],

    'products' => [
        'server' => [
            'tagline' => 'The Minecraft server itself.',
            'body' => 'The goal is vanilla parity in every system: same seed, same world, same drops, same redstone, same mobs. Parity is not complete yet.',
            'points' => [
                'One binary and a config folder',
                'Anvil and Linear worlds are converted to its own bsw format',
                'Lua, WebAssembly and Bukkit plugins side by side',
            ],
        ],
        'proxy' => [
            'tagline' => 'One address in front of many servers.',
            'body' => 'It takes Java and Bedrock players and sends them to your servers, with forced hosts and a fallback when one goes down.',
            'points' => [
                'Velocity, BungeeCord, BungeeGuard and Basalt forwarding',
                'Its own plugins, in .bppkg packages',
                'Velocity and BungeeCord plugin adapters, early',
            ],
        ],
    ],

    'open_source' => [
        // Shown on the donations page.
        'browse' => 'Browse the source',
    ],

];
