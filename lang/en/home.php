<?php

return [

    'title' => 'A Minecraft server rewritten from scratch',

    'hero' => [
        'title' => 'One Minecraft world for Java and Bedrock',
        'body' => 'Basalt is a server written from scratch in C++. It is a single file, and you do not need to install Java.',
        'facts' => 'Minecraft :version, open source, for Linux, macOS, Windows, Android and FreeBSD.',
    ],

    'download' => 'Download Basalt',
    'read_docs' => 'Read the docs',

    'worlds' => [
        'title' => 'One house, three versions of the game',
        'body' => 'Three players are building the same house, each from a different version. Choose a block and click the ground to join in.',
        'choose' => 'Block',
        'blocks' => [
            'basalt' => 'Basalt',
            'cherry' => 'Cherry planks',
            'glowstone' => 'Glowstone',
            'stone' => 'Stone',
            'birch' => 'Birch planks',
        ],
        'clients' => [
            'java' => 'Java :version',
            'legacy' => 'Java 1.8',
            'bedrock' => 'Bedrock :version',
        ],
        'sees' => 'Sees: :block',
        'place' => 'Place a block',
        'look' => 'Watch from here',
        'placed' => ':client placed: :block',
        'reset' => 'Start over',
        'canvas' => 'The shared world as :client sees it',
        'note' => 'Java 1.8 does not have basalt or cherry wood, so Basalt sends it the closest blocks it knows: stone and birch. This is a drawing, but the replacements are the real ones.',
        'limits' => 'Bedrock support is newer: player identities are not enforced through Xbox Live yet.',
        'docs' => 'Supported versions',
    ],

    'bring' => [
        'title' => 'Bring the server you already have',
        'body' => 'Choose a file to see what Basalt does with it.',
        'tree' => 'Server files',
        'items' => [
            'world' => [
                'title' => 'Your world is converted when the server starts',
                'body' => 'Basalt checks every chunk and keeps the original files. The Nether and the End are added as separate worlds.',
                'link' => 'Import a world',
            ],
            'properties' => [
                'title' => 'Your settings are imported once',
                'body' => 'The first start turns them into config/server.toml, with a comment for each option.',
                'link' => 'First start',
            ],
            'jar' => [
                'title' => 'Bukkit, Spigot and Paper plugins run without installing Java',
                'body' => 'Basalt has its own Java machine for them. Not every plugin works yet, so check yours first.',
                'link' => 'What works today',
            ],
            'lua' => [
                'title' => 'Write your own in Lua',
                'body' => 'There is nothing to compile. Save the file, run the reload command and it is live.',
                'link' => 'Write a plugin in Lua',
            ],
            'wasm' => [
                'title' => 'Use WebAssembly when speed matters',
                'body' => 'Write it in Rust, C++, Go or another of the nine languages. The same package runs on every platform.',
                'link' => 'Lua or WebAssembly',
            ],
        ],
    ],

    'projects' => [
        'title' => 'One server, or a whole network',
        'server' => 'The game itself. Start here.',
        'proxy' => 'Joins several servers under one address and moves players between them.',
        'get' => 'Get :name',
        // Shown on the projects page.
        'source' => 'Source',
    ],

    'editions' => [
        // Shown on the server page.
        'docs' => 'Client versions and Bedrock',
    ],

    // Shown on the projects page.
    'products' => [
        'server' => [
            'tagline' => 'The Minecraft server itself.',
        ],
        'proxy' => [
            'tagline' => 'One address in front of many servers.',
        ],
    ],

    'open_source' => [
        // Shown on the donations page.
        'browse' => 'Browse the source',
    ],

];
