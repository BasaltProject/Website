<?php

return [

    'intro' => 'A Minecraft server for Java and Bedrock players, written from scratch in C++. It aims to play exactly like vanilla and runs as one native binary, with no garbage collector to pause the tick.',

    'download' => 'One binary, nothing else to install. Download it, make it executable (chmod +x on Linux and macOS) and run it: the server asks you to accept the EULA and writes its own configuration next to itself on first start.',

    'parity' => [
        'title' => 'It aims to behave like vanilla, bugs included',
        'body' => 'With no plugins, Basalt Server is meant to match the official server: same seed, same world, same drops, same damage, same redstone, same mobs. Every system is accepted only when it matches. That work is not finished, and some mechanics are still missing.',
        'opt_in' => 'Anything that changes how the game plays is off by default, and the comments in the generated configuration say so.',
    ],

    'specs' => [
        [
            'Java Edition',
            ':java, and older versions from 1.8',
        ],
        [
            'Bedrock Edition',
            'Up to :bedrock, in the same worlds as Java',
        ],
        [
            'Platforms',
            'Linux, macOS, Windows, Android and FreeBSD',
        ],
        [
            'Management',
            'Console, REST and WebSocket API, and vanilla\'s management protocol',
        ],
        [
            'License',
            'GPL-3.0',
        ],
    ],

    'worlds' => [
        'title' => 'Run several worlds on one server',
        'body' => 'List your worlds in :file. Add an entry and the world is created, or imported if its folder is already there. Remove it and the world stops loading, but its files are never deleted.',
        'convert_title' => 'Bring your current world',
        'convert' => 'Copy the folder and start the server. Anvil and Linear worlds are converted to bsw, Basalt\'s own format. Every chunk is checked, and the original is kept.',
        'players_title' => 'Reset a map without losing players',
        'players' => 'Groups, the whitelist and player data live in :db, outside the world folders. You can delete or replace a world and nobody loses their rank.',
        'docs' => 'Worlds documentation',
    ],

    'plugins' => [
        'title' => 'Three kinds of plugins, side by side',
        'body' => 'Put them all in the same plugins/ folder. Lua and WebAssembly plugins share one API and run in a sandbox with time and memory limits.',
        'lua' => [
            'title' => 'Lua',
            'body' => 'The best choice for most plugins: commands, menus, messages and small game modes. There is nothing to compile, and changes load without restarting the server.',
            'link' => 'Write a plugin in Lua',
        ],
        'wasm' => [
            'title' => 'WebAssembly',
            'body' => 'For plugins that do heavy work on every tick. Write them in C, C++, Rust, Zig, Go, Kotlin, C#, Java or AssemblyScript. The same file runs on every platform.',
            'link' => 'Lua or WebAssembly',
        ],
        'bukkit' => [
            'title' => 'Bukkit, Spigot and Paper',
            'body' => 'For plugins you already use. They run on Basalt Shim, a Java machine inside the server, so there is no Java to install. Compatibility is still growing.',
            'link' => 'What is known to work',
        ],
    ],

    'config' => [
        'title' => 'What you can configure',
        'body' => 'The server writes these files to config/ on first start, with comments and vanilla defaults. If it finds a :properties, it imports it once.',
        'files' => [
            'server' => 'Network, performance, logging and plugins.',
            'worlds' => 'Which worlds load, and the settings they share.',
            'groups' => 'Permission groups, which can inherit from each other.',
            'commands' => 'The permission, aliases and replies of each command. You can also turn commands off.',
            'interface' => 'The server list entry, the tab list, the scoreboard, the boss bar and their animations.',
            'messages' => 'What players read when they are turned away or removed.',
            'limits' => 'Packet limits and spam kicks.',
        ],
    ],

    'assets' => [
        'title' => 'Minecraft\'s own files come from Mojang',
        'body' => 'Basalt Server does not include any proprietary Minecraft content. Once you accept the :eula, it downloads the official server file from Mojang, verifies it and extracts only the data it needs. This happens once per version.',
    ],

];
