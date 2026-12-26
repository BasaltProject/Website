<?php

return [

    'title' => 'A Minecraft server rewritten from scratch',

    'hero' => [
        'pill' => 'C++, no external JVM',
        'title_first' => 'A Minecraft server',
        'title_second' => 'rewritten :highlight',
        'title_highlight' => 'from scratch.',
        'body' => 'Written entirely in C++ and shipped as one native binary per platform. No bundled JRE and no hidden Java process. It has no garbage collector to pause, and Java and Bedrock players share the same world.',
    ],

    'download' => 'Download Basalt',
    'read_docs' => 'Read the docs',

    'terminal' => [
        'verify' => 'verify the download (SHA256SUMS comes with each release)',
        'start' => 'make it executable and start it',
    ],

    'stats' => [
        'minecraft_note' => 'Native, older versions supported',
        'crossplay_value' => 'Built in',
        'crossplay_note' => 'Java and Bedrock',
        'platforms' => 'Platforms',
        'license' => 'License',
        'license_note' => 'Open source',
    ],

    'projects' => [
        'pill' => 'Two projects',
        'title' => 'The :server and the :proxy',
        'title_server' => 'server',
        'title_proxy' => 'proxy.',
        'intro' => 'They share their entire network layer through :wire: one implementation of the protocol, used by both sides.',
        'get' => 'Get :name',
        'source' => 'Source',
    ],

    'products' => [
        'server' => [
            'tagline' => 'The Minecraft server itself.',
            'body' => 'Vanilla parity is the goal for every system: same seed, same world, same drops, same redstone, same mobs, bugs included. Then a plugin platform on top of it.',
            'points' => [
                'WASM plugins in .bspkg packages, in any language, sandboxed',
                'Bukkit plugins through Basalt Shim, no Java on the host',
                'bsw regions by default; Anvil and Linear worlds are converted',
            ],
        ],
        'proxy' => [
            'tagline' => 'One address in front of many servers.',
            'body' => 'A native proxy sharing Wire with the server: backends, forced hosts, fallback, forwarding and Java and Bedrock clients.',
            'points' => [
                'WASM plugins in .bppkg packages',
                'Velocity, BungeeCord, BungeeGuard and Basalt forwarding',
                'Velocity and BungeeCord plugin adapters, early',
            ],
        ],
    ],

    'features' => [
        'pill' => 'What you get',
        'title' => 'Native first, and :highlight',
        'title_highlight' => 'nothing left behind.',
        'intro' => 'Plugins are WASM and they are the fast path. Everything else is here so that moving to Basalt does not cost you what your server already runs on.',
        'details' => ':title: details',
        'items' => [
            'plugins' => [
                'title' => 'Plugins in any language, natively',
                'body' => 'Plugins are WASM modules, written in C++, Rust, Zig, Go, Kotlin, C#, Java or AssemblyScript, packaged and versioned, running in a sandbox with a time budget and a memory ceiling. No process boundary and no second heap.',
                'info' => 'This is the fast path and the official API. The module is compiled to machine code and a call between it and the server costs nanoseconds, so anything performance sensitive belongs here.',
            ],
            'editions' => [
                'title' => 'Java and Bedrock together',
                'body' => 'Both editions join the same world. Bedrock (:bedrock) is built in and older Java clients are translated at the edge, with no proxy and no plugins to add. Bedrock support is newer and has known limits, listed in the documentation.',
            ],
            'parity' => [
                'title' => 'Vanilla parity, bugs included',
                'body' => 'The goal is the same seed, the same world, the same drops, damage, redstone and mobs. Where vanilla does something strange, Basalt aims to do the same strange thing. Parity is not complete yet.',
            ],
            'gc' => [
                'title' => 'No garbage collector',
                'body' => 'There is no JVM heap to size and no collector that can pause the tick. Memory is managed directly, so a stutter has a cause you can profile.',
            ],
            'bukkit' => [
                'title' => 'Bukkit plugins, without Java',
                'body' => 'Drop a Bukkit, Spigot or Paper jar into plugins/ and the server runs it on Basalt Shim, a Java machine embedded in the binary. Velocity and BungeeCord adapters for the proxy are in early development.',
                'info' => 'Shim executes Java bytecode and is built into the server. It starts only when a jar is present, and compatibility is still growing, so check the documentation for what is known to work.',
            ],
            'binary' => [
                'title' => 'One binary to deploy',
                'body' => 'A binary and a config folder. Nothing to install on the host and no runtime version to keep matched.',
            ],
        ],
    ],

    'plugins' => [
        'title' => 'Written in :highlight sandboxed by default.',
        'title_highlight' => 'any language,',
        'body' => 'Plugins are WASM modules, packaged with a manifest, resources and metadata, and run inside a sandbox with a time budget and a memory ceiling. A broken plugin is stopped without taking the server down.',
        'text' => 'Text is authored in MiniMessage and rendered through the component model, never through legacy colour codes.',
        'docs' => 'Plugin documentation',
    ],

    'open_source' => [
        'title' => 'Open source, :highlight',
        'title_highlight' => 'all of it.',
        'body' => 'The server, the proxy, the network layer they share and this site are all public. Read the code, file an issue, send a patch, or fork it and take it somewhere else.',
        'browse' => 'Browse the source',
    ],

];
