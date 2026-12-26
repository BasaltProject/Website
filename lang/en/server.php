<?php

return [

    'hero' => [
        'title_highlight' => 'rebuilt.',
        'title' => 'The Minecraft server, :highlight',
        'body' => 'A complete reimplementation of the Minecraft server for Java and Bedrock players, written entirely in C++ and shipped as a native binary for each platform. It aims to play exactly like vanilla, and it has no garbage collector to pause the tick.',
    ],

    'download' => 'One binary, nothing else to install. Download it, make it executable (chmod +x on Linux and macOS) and run it: the server asks you to accept the EULA and writes its own configuration next to itself on first start.',

    'parity' => [
        'title' => 'Parity is the requirement',
        'body' => 'Basalt Server is built to behave exactly like the official one with no plugins: same seed, same world, same drops, same damage, same redstone, same mobs, bugs included. Parity is the acceptance criterion for every system, and it is not finished: some mechanics are still missing.',
        'opt_in' => 'Anything that makes the server behave differently from vanilla is opt-in and labelled as such in the generated configuration comments. The default path is always the vanilla one.',
    ],

    'clients' => [
        'title' => 'Every client, one server',
        'body' => 'Basalt tracks the newest Minecraft release rather than pinning a version. The core speaks one protocol, the current one, and every other client is normalised before it reaches it. Gameplay code never learns that older clients exist.',
        'list' => [
            ['Current Java Edition', 'Direct, no translation'],
            ['Older Java Edition', 'Translated at the edge'],
            ['Bedrock Edition', 'Built in, no proxy or extra plugin needed'],
        ],
    ],

    'specs' => [
        [
            'Language',
            'C++',
        ],
        [
            'Java Edition',
            ':java native, older versions supported',
        ],
        [
            'Bedrock Edition',
            ':bedrock, on the same worlds as Java',
        ],
        [
            'Distribution',
            'Native binaries for Linux, macOS, Windows, Android and FreeBSD',
        ],
        [
            'World storage',
            'bsw regions by default; Anvil and Linear worlds are read and converted',
        ],
        [
            'Plugin API',
            'WASM, .bspkg packages',
        ],
        [
            'Bukkit plugins',
            'Optional, through Basalt Shim',
        ],
        [
            'Configuration',
            'config/, one TOML file per domain',
        ],
        [
            'Management',
            'REST and WebSocket API, and vanilla\'s management protocol, with token auth',
        ],
        [
            'License',
            'GPL-3.0',
        ],
    ],

    'wasm' => [
        'title' => 'WASM, sandboxed, packaged',
        'body' => 'Plugins are WASM modules, written in the language you prefer (C++, Rust and Zig are the recommended ones) and packaged as :bspkg files, each with a manifest, the module and its resources. They run inside a sandbox with a time budget and a memory ceiling, so a broken plugin is stopped without taking the server down.',
        'kiln' => 'Kiln, the plugin command line, creates, builds, checks and packs them, and downloads the compiler it needs the first time. A module is portable: the same file runs on every platform Basalt runs on, and each server compiles it once and caches the result.',
    ],

    'bukkit' => [
        'title' => 'Keep your plugins',
        'info_label' => 'Bukkit support: how it works',
        'info' => 'Powered by Basalt Shim, a Java machine embedded in the server binary. Nothing Java starts until a jar is in plugins/, and no JDK is needed on the host.',
        'body' => 'Most of the ecosystem is Bukkit, Spigot and Paper plugins that will never be rewritten. Basalt runs them through Basalt Shim, without an external JVM. Compatibility is still growing: the documentation lists what is known to work.',
        'no_java' => 'There is no host Java path to configure and no JDK to install. With no jar in plugins/, no Java machine starts at all.',
        'how' => 'How it works',
        'choices' => [
            ['Maximum performance, no JVM at all', 'WASM plugins'],
            ['A plugin that already exists', 'A Bukkit jar'],
            ['Both at once', 'They run side by side'],
        ],
    ],

    'worlds' => [
        'pill' => 'Worlds',
        'title' => 'Multi-world from the first line',
        'is' => 'is',
        'body' => 'Not a plugin bolted onto a server that assumes one save. A world here :is a dimension, so there is no folder with three dimensions buried inside it and no machinery pretending otherwise.',
        'file' => ':file declares what to load, and only that. It never deletes anything.',
        'points' => [
            'Add a table and the world is created, or imported if its directory is already there.',
            'Remove a table and it stops loading. The files stay put, and putting the table back loads it exactly as it was.',
            'linked_to gives one server several complete sets of dimensions, each with its own Nether and End, portals included, with nothing rewriting portal travel.',
            'Every world carries its own settings.toml inside its directory, so it is copied, moved and deleted along with the world it describes.',
            'Anvil and Linear worlds are converted to bsw, Basalt\'s own region format, on start, checking every chunk and keeping the original. Migrating a world is copy the folder and start, never run a converter first.',
        ],
        'example' => 'Four worlds, one file. :normal, :flat and :void for the hub that should not generate terrain it will never show.',
    ],

    'players' => [
        'pill' => 'Player data',
        'title' => 'Your worlds are not your player database',
        'body' => 'Vanilla keeps :dat inside the world folder, which is why resetting a map has always been more dangerous than it sounds. Basalt keeps :db beside :worlds, never inside one.',
        'reset' => 'Reset the map, copy a world to a test server, delete a dimension outright: nobody loses their group, their whitelist entry or anything else the server knows about them.',
        'rule_label' => 'The rule that decides it',
        'rule' => 'Configuration is what the operator writes. State is what the server writes.',
        'points' => [
            'Configuration lives in config/. State lives in players.db or in the world directory. Nothing sits in both.',
            'There is no operator list in a configuration file. /op writes to the database, so no command ever rewrites a file you are editing.',
            'groups.toml says what a group is. players.db says who is in it.',
        ],
    ],

    'ui' => [
        'pill' => 'Server UI',
        'title' => 'Tab list, scoreboard and boss bar, out of the box',
        'body' => 'The things every server ends up installing three plugins for are files in :config, and they all speak the same language.',
        'profiles' => 'Profiles work the same way in every file that draws something: the highest priority whose conditions hold wins, and whatever it leaves out it takes from the default.',
        'cards' => [
            ['One placeholder vocabulary', 'The same %basalt_server_*% and %basalt_player_*% names work in the server list, the tab list, the scoreboard, the boss bar and the messages. Plugins register theirs into the same registry, so a plugin\'s placeholders work everywhere the built-in ones do, with nothing to install in between.'],
            ['Animations, defined once', 'A list of frames in animations.toml becomes %basalt_animation_<name>% everywhere. The frame comes from the clock, not a per-player counter, so everyone online sees the same one and a player joining halfway through does not restart it.'],
            ['It only sends what changed', 'A redraw becomes a packet when the text it produced is actually different. A static panel costs nothing however often it is drawn.'],
        ],
        'defaults_title' => 'The defaults have an opinion.',
        'defaults' => 'The tab list ships on, because a header and a footer are decoration and cannot get in the way. The scoreboard and the boss bar ship off, because they cover part of the screen and that is the operator\'s call to make, not a default to inherit. The tab list is also Java only, and the file says so: a Bedrock player is not missing something that failed to send, their game has nowhere to put it.',
    ],

    'permissions' => [
        'pill' => 'Permissions',
        'title' => 'Groups that do what they read like',
        'body' => 'Dotted names, a trailing :star to match everything below, a leading :minus to deny. The most specific rule wins no matter what order they are written in, and anything nobody grants is denied.',
        'ranking' => 'There is no hidden ranking behind the groups and no permission a group gets for being called something. What one can do is exactly what is written, and groups inherit from each other to add or take away from what they got.',
    ],

    'commands' => [
        'pill' => 'Commands',
        'title' => 'Rename it, retire it, reword it',
        'body' => 'One file decides what a command asks for, what it is called, whether it exists at all and what it answers.',
        'points' => [
            ['Point it at a permission', 'Aim a command at one your moderators already hold instead of granting a new one. commands.toml names the permission; groups.toml decides who has it, and the two read in one direction only.'],
            ['Turn it off', 'A disabled command is not registered, so it does not exist rather than refusing when someone runs it.'],
            ['Give it other names', 'Aliases on anything, including commands that already shipped with their own.'],
            ['Rewrite what it says', 'Replace any answer the server sends, keyed by the translation key it normally uses, with %1% and %2% for the values it was going to fill in.'],
        ],
        'note_title' => 'Worth knowing before you reword anything.',
        'note' => 'By default the server sends the translation key and every client renders it in its own language. Override one and it becomes literal text, the same for everyone, in whatever language you wrote it. That is the trade, and it is why there are no per-language tables: a server is normally aimed at one community rather than being multilingual.',
    ],

    'config' => [
        'pill' => 'Configuration',
        'title' => 'One file per domain, not one file for everything',
        'files' => [
            'server' => 'network, logging, performance',
            'worlds' => 'which worlds load, and how',
            'groups' => 'permission groups',
            'commands' => 'permissions, aliases, wording',
            'server_list' => 'how the server looks in the list',
            'tab_list' => 'the panel behind Tab',
            'scoreboard' => 'the panel down the side',
            'boss_bar' => 'the bar across the top',
            'animations' => 'text that moves, shared by the rest',
        ],
        'body' => 'Generated with comments and vanilla defaults on first start. A :properties found on first start is imported once, so moving an existing server across is a copy.',
    ],

    'port' => [
        'pill' => 'Not a port',
        'title' => 'Nothing here is inherited by accident',
        'body' => 'Parity governs how the game behaves. It does not govern the shape of the software around it, and Basalt carries none of the fifteen years of accumulated decisions that a fork inherits whether it wants them or not.',
        'defaults' => 'The slot count ships at 80 rather than 20, because 20 is a number from 2010 and nothing in the server cares. What the list advertises is a separate setting, since a profile can show whatever it likes without changing who actually gets in. A world is a dimension. Player state is not filed under a map. None of these are fixes applied on top of something older: there was nothing older.',
    ],

    'assets' => [
        'pill' => 'Game assets',
        'title' => 'Nothing proprietary ships with it',
        'body' => 'Basalt Server does not contain or distribute any proprietary Minecraft content: no structures, no loot tables, no datapacks, no textures, no jars.',
        'eula' => 'Once you accept the :eula, the server downloads the official server archive from Mojang, verifies its SHA-1 and unpacks only the data it needs into a local cache. That happens once per version; later starts touch neither the network nor the archive.',
    ],

    'cta' => [
        'title' => 'Ready when you are.',
        'body' => 'One binary, no runtime to install beside it, and a config folder that explains itself on the first start.',
    ],

];
