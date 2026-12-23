---
title: Uses
description: The AI coding workflow, software, tools, hardware, and desk setup I use every day.
---
@extends('_layouts.main')

@section('body')

    <h1 class="text-3xl mb-2">Uses</h1>
    <p class="mt-0 mb-4 text-gray-300">
        A living list of the AI workflow, software, tools, hardware, and desk setup I use to build and ship software.
    </p>
    <p class="text-sm text-gray-400 mt-0 mb-0">
        <a href="#ai-workflow">AI Workflow</a>
        <span class="mx-2">·</span>
        <a href="#terminal-editor">Terminal &amp; Editor</a>
        <span class="mx-2">·</span>
        <a href="#software">Tech Stack</a>
        <span class="mx-2">·</span>
        <a href="#tools">Tools</a>
        <span class="mx-2">·</span>
        <a href="#hardware">Hardware</a>
        <span class="mx-2">·</span>
        <a href="#peripherals">Peripherals</a>
    </p>

    <section id="ai-workflow" class="border-t border-gray-700/60 pt-10 mt-10">
        <h2 class="text-2xl mt-0 mb-4 group">
            <a href="#ai-workflow" class="text-white hover:text-white">AI &amp; Agentic Workflow<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <p class="mt-0 mb-8 text-gray-300">
            Most of my day-to-day coding now happens through AI coding agents running in parallel across repositories and git worktrees, rather than spending hours inside a traditional IDE.
        </p>

        <div class="space-y-8">
            <div>
                <h3 class="text-lg mt-0 mb-2">
                    <a href="https://antigravity.google" target="_blank" rel="noopener noreferrer">Google Antigravity (agy)</a>
                </h3>
                <p class="mt-0 mb-4 text-gray-300">
                    My main coding agent right now. I run it both from the terminal and through T3 Code, backed by custom skills and per-repo rules for feature work, PR reviews, debugging, and QA workflows.
                </p>
                <figure class="my-0">
                    <img src="/assets/images/antigravity.png" alt="Google Antigravity CLI session in the terminal"
                        class="w-full rounded-lg shadow-xl">
                    <figcaption class="text-xs text-gray-400 text-center mt-2">
                        Running Google Antigravity in the terminal to plan tasks, edit code, and coordinate work across repos.
                    </figcaption>
                </figure>
            </div>

            <div>
                <h3 class="text-lg mt-0 mb-2">
                    <a href="https://t3.codes" target="_blank" rel="noopener noreferrer">T3 Code</a>
                </h3>
                <p class="mt-0 mb-4 text-gray-300">
                    My desktop interface for orchestrating coding agents across projects running on WSL2. It keeps threads, branches, PR status, diffs, and reusable skills in one place, and lets me switch models or providers depending on the task.
                </p>
                <figure class="my-0">
                    <img src="/assets/images/t3-code.png" alt="T3 Code orchestrating agent threads on WSL2"
                        class="w-full rounded-lg shadow-xl">
                    <figcaption class="text-xs text-gray-400 text-center mt-2">
                        T3 Code connected to WSL2, managing project threads, git branches, and PR checks.
                    </figcaption>
                </figure>
            </div>

            <div>
                <h3 class="text-lg mt-0 mb-2">
                    <a href="https://herdr.dev" target="_blank" rel="noopener noreferrer">herdr</a>
                </h3>
                <p class="mt-0 mb-4 text-gray-300">
                    A terminal workspace manager for AI coding agents that I run inside Windows Terminal. It lets me keep multiple repositories, git worktrees, and live agents running side by side, and its built-in <code>review</code> tab lets me inspect diffs, file trees, and PR changes without leaving the terminal.
                </p>
                <figure class="my-0">
                    <img src="/assets/images/herdr-review.png" alt="herdr built-in git diff and PR review tab"
                        class="w-full rounded-lg shadow-xl">
                    <figcaption class="text-xs text-gray-400 text-center mt-2">
                        Reviewing branch diffs and changed files right inside herdr's review tab.
                    </figcaption>
                </figure>
            </div>

            <div>
                <h3 class="text-lg mt-0 mb-2">
                    <a href="https://claude.com/product/claude-code" target="_blank" rel="noopener noreferrer">Claude Code</a>
                    <span class="text-gray-400 font-normal mx-1">&amp;</span>
                    <a href="https://openai.com/codex/" target="_blank" rel="noopener noreferrer">Codex</a>
                </h3>
                <p class="mt-0 mb-0 text-gray-300">
                    Other CLI coding agents I keep in rotation alongside Antigravity whenever I want a second opinion, a different model, or to delegate parallel tasks.
                </p>
            </div>
        </div>
    </section>

    <section id="terminal-editor" class="border-t border-gray-700/60 pt-10 mt-12">
        <h2 class="text-2xl mt-0 mb-6 group">
            <a href="#terminal-editor" class="text-white hover:text-white">Terminal &amp; Editor<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <div class="space-y-6">
            <div>
                <h3 class="text-lg mt-0 mb-1">
                    <a href="https://github.com/microsoft/terminal" target="_blank" rel="noopener noreferrer">Windows Terminal</a>
                    <span class="text-gray-400 font-normal">+ WSL2 (Ubuntu) + Zsh</span>
                </h3>
                <p class="mt-0 mb-0 text-gray-300">
                    Configured with Oh My Zsh, Powerlevel10k, zsh-autosuggestions, zsh-syntax-highlighting, and MesloLGS NF, all synced through my dotfiles with GNU Stow. This is where <code>herdr</code> and my CLI agents live all day.
                </p>
            </div>

            <div>
                <h3 class="text-lg mt-0 mb-1">
                    <a href="https://code.visualstudio.com" target="_blank" rel="noopener noreferrer">VS Code</a>
                </h3>
                <p class="mt-0 mb-2 text-gray-300">
                    Still my editor whenever I need to jump into files manually, though I barely open it these days since most of my editing and code review happens through coding agents, <code>herdr</code>, and T3 Code. Running
                    <a href="https://marketplace.visualstudio.com/items?itemName=Equinusocio.vsc-community-material-theme"
                        target="_blank" rel="noopener noreferrer">Community Material Theme</a>
                    (previously <a class="line-through" href="https://www.sublimetext.com" target="_blank" rel="noopener noreferrer">Sublime Text</a>).
                </p>
                <details class="mt-3">
                    <summary class="cursor-pointer">
                        <span class="text-indigo-500 font-semibold">
                            VS Code Screenshot &amp; Extensions
                        </span>
                        <span class="text-sm text-gray-400 ml-2">My VS Code setup and installed extensions</span>
                    </summary>
                    <div class="mt-4">
                        <img src="/assets/images/vscode.png" alt="VSCode" class="md:w-2/3 mx-auto my-4 rounded-lg shadow-lg">
                        <ul class="pl-6 space-y-1 text-sm">
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=austenc.laravel-docs">Laravel Docs</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=cjhowe7.laravel-blade">Laravel Blade Snippets</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=porifa.laravel-intelephense">Laravel Intelephense</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=bmewburn.vscode-intelephense-client">PHP Intelephense</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=neilbrayfield.php-docblocker">PHP DocBlocker</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=m1guelpf.better-pest">Better Pest</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=liamhammett.temphpest">TempHPest</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=bradlc.vscode-tailwindcss">Tailwind CSS IntelliSense</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=esbenp.prettier-vscode">Prettier</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=dbaeumer.vscode-eslint">ESLint</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=mikestead.dotenv">DotENV</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=redhat.vscode-yaml">YAML</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=adpyke.codesnap">CodeSnap</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=formulahendry.auto-rename-tag">Auto Rename Tag</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=cardinal90.multi-cursor-case-preserve">Multi Cursor Case Preserve</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=chunsen.bracket-select">Bracket Select</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=github.copilot-chat">GitHub Copilot Chat</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=eamodio.gitlens">GitLens</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=Vue.volar">Vue - Official</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=Wscats.vue">Vue 3 Support - All In One</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=t3dotgg.vsc-material-theme-but-i-wont-sue-you">Material Theme</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=vscode-icons-team.vscode-icons">vscode-icons</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=ms-vscode-remote.remote-containers">Dev Containers</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=ms-vscode-remote.remote-wsl">WSL</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=ms-vscode-remote.remote-ssh">Remote - SSH</a>
                            </li>
                            <li>
                                <a href="https://marketplace.visualstudio.com/items?itemName=ms-vscode.remote-explorer">Remote Explorer</a>
                            </li>
                        </ul>
                    </div>
                </details>
            </div>

            <div>
                <h3 class="text-lg mt-0 mb-1">
                    <a href="https://tinkerwell.app/" target="_blank" rel="noopener noreferrer">Tinkerwell</a>
                </h3>
                <p class="mt-0 mb-3 text-gray-300">
                    A great tool for quickly testing ideas or isolating a method for debugging, all within the context of a real application.
                </p>
                <div class="overflow-hidden rounded-lg shadow-xl md:mx-20"
                    style="-webkit-mask-image: -webkit-gradient(linear, left 75%, left bottom, from(rgba(0,0,0,1)), to(rgba(0,0,0,0)))">
                    <video playsinline="" autoplay="" muted="" loop=""
                        class="max-w-130 md:max-w-full">
                        <source src="/assets/videos/tip-top-tinker-tool.mp4" type="video/mp4">
                    </video>
                </div>
            </div>
        </div>
    </section>

    <section id="software" class="border-t border-gray-700/60 pt-10 mt-12">
        <h2 class="text-2xl mt-0 mb-6 group">
            <a href="#software" class="text-white hover:text-white">Programming &amp; Technologies<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <ul class="list-none pl-0 space-y-2">
            <li>
                <span class="text-gray-400">Backend:</span>
                <a href="https://laravel.com" target="_blank" rel="noopener noreferrer">Laravel</a> (Horizon, Reverb, AI SDK, MCP),
                <a href="https://www.php.net" target="_blank" rel="noopener noreferrer">PHP 8.x</a>,
                <a href="https://inertiajs.com/" target="_blank" rel="noopener noreferrer">Inertia.js</a>,
                <a class="line-through" href="https://laravel-livewire.com" target="_blank" rel="noopener noreferrer">Livewire</a>
            </li>
            <li>
                <span class="text-gray-400">Frontend:</span>
                <a href="https://vuejs.org/" target="_blank" rel="noopener noreferrer">Vue 3</a>,
                <a href="https://pinia.vuejs.org/" target="_blank" rel="noopener noreferrer">Pinia</a>,
                <a href="https://vite.dev/" target="_blank" rel="noopener noreferrer">Vite</a>,
                JavaScript, HTML5, CSS3,
                <a href="https://tailwindcss.com/" target="_blank" rel="noopener noreferrer">Tailwind CSS</a>,
                <span class="line-through">SASS</span>,
                <a class="line-through" href="https://getbootstrap.com" target="_blank" rel="noopener noreferrer">Bootstrap 4</a>
            </li>
            <li>
                <span class="text-gray-400">Data &amp; Testing:</span>
                <a href="https://www.mysql.com" target="_blank" rel="noopener noreferrer">MySQL</a>,
                <a href="https://redis.io" target="_blank" rel="noopener noreferrer">Redis</a>,
                <a href="https://pestphp.com/" target="_blank" rel="noopener noreferrer">Pest</a>,
                <a href="https://phpunit.de" target="_blank" rel="noopener noreferrer">PHPUnit</a>,
                <a href="https://github.com/larastan/larastan" target="_blank" rel="noopener noreferrer">Larastan</a>
            </li>
            <li>
                <span class="text-gray-400">Infra &amp; Tooling:</span>
                <a href="https://laravel.com/docs/sail" target="_blank" rel="noopener noreferrer">Docker (Laravel Sail)</a>,
                <a href="https://forge.laravel.com/" target="_blank" rel="noopener noreferrer">Laravel Forge</a>,
                GitHub Actions,
                <a href="https://getcomposer.org" target="_blank" rel="noopener noreferrer">Composer</a> &amp;
                <a href="https://www.npmjs.com" target="_blank" rel="noopener noreferrer">npm</a>
            </li>
        </ul>
    </section>

    <section id="tools" class="border-t border-gray-700/60 pt-10 mt-12">
        <h2 class="text-2xl mt-0 mb-6 group">
            <a href="#tools" class="text-white hover:text-white">Tools, Communication &amp; Productivity<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <div class="mt-0">
            <h3 class="text-lg text-gray-200 mt-0 mb-3">
                Tools &amp; Browsers
            </h3>
            <ul class="pl-0 list-none space-y-3">
                <li>
                    <a href="https://tableplus.com/" target="_blank" rel="noopener noreferrer">TablePlus</a>:
                    <span class="text-gray-300">My favorite database client. Database management made easy.</span>
                    <img src="/assets/images/tableplus.webp" alt="TablePlus" class="md:w-2/3 mx-auto my-4 rounded-lg shadow-lg">
                </li>
                <li>
                    <a href="https://www.google.com/chrome/" target="_blank" rel="noopener noreferrer">Chrome</a>:
                    <span class="text-gray-300">My main browser for personal use and development/testing, with <a href="https://www.firefox.com/" target="_blank" rel="noopener noreferrer">Firefox</a> occasionally as a backup.</span>
                </li>
                <li>
                    <a href="https://git-scm.com/" target="_blank" rel="noopener noreferrer">Git</a>:
                    <span class="text-gray-300">Duh.</span>
                </li>
                <li class="line-through text-gray-400">
                    <a href="https://insomnia.rest" target="_blank" rel="noopener noreferrer">Insomnia</a>:
                    <span>My favorite API client to create, share, test and document APIs.</span>
                </li>
                <li>
                    <a href="https://navicat.com/en/products/navicat-premium" target="_blank" rel="noopener noreferrer">Navicat Premium</a>:
                    <span class="text-gray-300">I especially use Navicat to have a mental model of the database, to see the relationships between tables and to see the data in a more visual way.</span>
                    <img src="/assets/images/navicat.png" alt="Navicat Premium" class="md:w-2/3 mx-auto my-4 rounded-lg shadow-lg">
                </li>
            </ul>
        </div>

        <div class="mt-8">
            <h3 class="text-lg text-gray-200 mt-0 mb-3">
                Communication
            </h3>
            <ul class="pl-0 list-none space-y-2">
                <li>
                    <a href="https://meet.google.com/" target="_blank" rel="noopener noreferrer">Google Meet</a>:
                    <span class="text-gray-300">For team meetings.</span>
                </li>
                <li>
                    <a href="https://telegram.org" target="_blank" rel="noopener noreferrer">Telegram</a>:
                    <span class="text-gray-300">For talking with friends and colleagues, in groups of developers and so on. Primary means of communication.</span>
                </li>
                <li>
                    <a href="https://discord.com" target="_blank" rel="noopener noreferrer">Discord</a>:
                    <span class="text-gray-300">For gaming.</span>
                </li>
                <li>
                    <a href="https://messenger.com" target="_blank" rel="noopener noreferrer">Messenger</a>:
                    <span class="text-gray-300">For family.</span>
                </li>
            </ul>
        </div>

        <div class="mt-8">
            <h3 class="text-lg text-gray-200 mt-0 mb-3">
                Productivity &amp; Others
            </h3>
            <ul class="pl-0 list-none space-y-2">
                <li>
                    <a href="https://spotify.com/" target="_blank" rel="noopener noreferrer">Spotify</a>:
                    <span class="text-gray-300">I listen to music every day to reach a state of maximum concentration.</span>
                </li>
                <li>
                    <a href="https://clickup.com/" target="_blank" rel="noopener noreferrer">ClickUp</a>:
                    <span class="text-gray-300">To organize my work tasks with the whole team.</span>
                </li>
                <li>
                    <a href="https://trello.com/" target="_blank" rel="noopener noreferrer">Trello</a>:
                    <span class="text-gray-300">To create personal tasks and goals that I want to accomplish.</span>
                </li>
                <li class="line-through text-gray-400">
                    <a href="https://www.atlassian.com/software/jira" target="_blank" rel="noopener noreferrer">Jira</a>:
                    <span>To organize my work tasks with the whole team.</span>
                </li>
                <li>
                    <a href="https://github.com/microsoft/PowerToys" target="_blank" rel="noopener noreferrer">Microsoft PowerToys</a>:
                    <span class="text-gray-300">A pack of tools that improve my productivity, including an <a
                            href="https://www.alfredapp.com/" target="_blank" rel="noopener noreferrer">Alfred</a>-style launcher and a color picker I use very often to grab any color on screen.</span>
                </li>
                <li>
                    <a href="https://www.figma.com" target="_blank" rel="noopener noreferrer">Figma</a>:
                    <span class="text-gray-300">To view designs created by customers.</span>
                </li>
                <li>
                    <a href="https://flareapp.io/" target="_blank" rel="noopener noreferrer">Flare</a>:
                    <span class="text-gray-300">Built specifically for Laravel error tracking. Think of Ignition (your local error page) in production, tracking PHP and JavaScript errors in one place.</span>
                </li>
                <li class="line-through text-gray-400">
                    <a href="https://www.adobe.com/products/xd.html" target="_blank" rel="noopener noreferrer">Adobe XD</a>:
                    <span>To view designs created by customers.</span>
                </li>
            </ul>
        </div>
    </section>

    <section id="hardware" class="border-t border-gray-700/60 pt-10 mt-12">
        <h2 class="text-2xl mt-0 mb-6 group">
            <a href="#hardware" class="text-white hover:text-white">Hardware<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>
        <video playsinline autoplay muted loop preload="metadata" aria-label="My PC"
            class="block md:w-2/3 mx-auto my-3 rounded-lg">
            <source src="/assets/videos/pc-2026.mp4" type="video/mp4">
        </video>
        <ul class="list-none">
            <li>
                CPU:
                <a href="https://www.amd.com/en/products/processors/desktops/ryzen/9000-series/amd-ryzen-9-9950x3d.html"
                    target="_blank" rel="noopener noreferrer">
                    AMD Ryzen 9 9950X3D
                </a>
                16 cores / 32 threads
            </li>
            <li>
                GPU:
                <a href="https://www.gigabyte.com/Graphics-Card/GV-N5090AORUSM-ICE-32GD" target="_blank" rel="noopener noreferrer">
                    AORUS GeForce RTX 5090 MASTER ICE
                </a>
                32 GB
            </li>
            <li>
                RAM:
                <a href="https://www.corsair.com/us/en/p/memory/cmp96gx5m2b6600c32/dominator-titanium-rgb-2x48gb-ddr5-dram-6600mt-s-cl32-intel-xmp-memory-kit-cmp96gx5m2b6600c32"
                    target="_blank" rel="noopener noreferrer">
                    Corsair Dominator Titanium RGB DDR5 6600 CL32
                </a>
                96 GB (2 x 48 GB)
            </li>
            <li>
                CPU Cooler:
                <a href="https://shop.tryx.com/products/tryx-panorama-se-360-argb-white" target="_blank" rel="noopener noreferrer">
                    TRYX Panorama SE 360 ARGB
                </a>
            </li>
            <li>
                Storage:
                <ul class="list-none">
                    <li>
                        2 x
                        <a href="https://www.samsung.com/us/computing/memory-storage/solid-state-drives/990-pro-pcie-4-0-nvme-ssd-4tb-mz-v9p4t0b-am/"
                            target="_blank" rel="noopener noreferrer">
                            Samsung 990 PRO NVMe SSD
                        </a>
                        4TB
                    </li>
                </ul>
            </li>
            <li>
                Motherboard:
                <a href="https://www.gigabyte.com/Motherboard/X870E-AORUS-PRO-ICE" target="_blank" rel="noopener noreferrer">
                    Gigabyte X870E AORUS PRO ICE
                </a>
            </li>
            <li>
                PSU:
                <a href="https://lian-li.com/product/edge/" target="_blank" rel="noopener noreferrer">
                    Lian Li EDGE 1300W, 80 Plus Platinum, Fully Modular
                </a>
            </li>
            <li>
                Case:
                <a href="https://hyte.com/store/y70/cs-hyte-y70tti-ww" target="_blank" rel="noopener noreferrer">
                    HYTE Y70 Touch Infinite
                </a>
                Snow White
            </li>
            <li>
                Fans:
                <a href="https://lian-li.com/product/uni-fan-sl-infinity/" target="_blank" rel="noopener noreferrer">
                    Lian Li UNI FAN SL Infinity
                </a>
            </li>
            <li>
                RGB Cables:
                <ul class="list-none">
                    <li>
                        <a href="https://lian-li.com/product/strimer-wireless/" target="_blank" rel="noopener noreferrer">
                            Lian Li Strimer Wireless 24-Pin
                        </a>
                        (PW24-1W-T)
                    </li>
                    <li>
                        <a href="https://lian-li.com/product/strimer-wireless/" target="_blank" rel="noopener noreferrer">
                            Lian Li Strimer Wireless 16-Pin GPU
                        </a>
                        (PW16-121W) 370mm
                    </li>
                </ul>
            </li>
        </ul>
    </section>

    <section id="peripherals" class="border-t border-gray-700/60 pt-10 mt-12">
        <h2 class="text-2xl mt-0 mb-6 group">
            <a href="#peripherals" class="text-white hover:text-white">Audio + Video + Peripherals<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>
        <video playsinline autoplay muted loop preload="metadata" aria-label="My setup"
            class="block md:w-2/3 mx-auto my-3 rounded-lg">
            <source src="/assets/videos/setup-2026.mp4" type="video/mp4">
        </video>
        <ul class="list-none">
            <li>
                My system audio still revolves around a <a href="https://www.geniusnet.com/en/support/view/257"
                    target="_blank" rel="noopener noreferrer">
                    Genius SW-G2.1 1250
                </a>
                home theater. It survived the whole PC upgrade and I still have no reason to replace it.
            </li>
            <li>
                I have a
                <a href="https://www.samsung.com/us/monitors/gaming/57-inch-odyssey-neo-g9-dual-4k-uhd-quantum-mini-led-240hz-1ms-hdr-1000-curved-gaming-monitor-sku-ls57cg952nnxza/"
                    target="_blank" rel="noopener noreferrer">
                    Samsung Odyssey Neo G9 (G95NC)</a>, a 57-inch Dual UHD 240Hz curved monitor. Two 4K panels with no
                bezel in the middle, so I usually split it in two or three.
            </li>
            <li>
                It hangs from a
                <a href="https://bewiserdesign.com/products/bewiser-heavy-duty-monitor-arm-ultrawide-monitor-mount-for-34-57-inches-screens-weight-capacity-up-to-44-lbs-full-motion-height-swivel-adjustable-monitor-arms1020-ps"
                    target="_blank" rel="noopener noreferrer">
                    BEWISER Heavy Duty Monitor Arm</a>, which keeps the whole desk free underneath.
            </li>
            <li>
                When I need to isolate myself I switch to a <a href="https://www.razer.com/gaming-headsets/razer-kraken-v3-hypersense"
                    target="_blank" rel="noopener noreferrer">Razer Kraken V3 HyperSense</a>, whose built-in mic also
                doubles as my microphone for calls.
            </li>
            <li>
                I write with a <a href="https://redragonshop.com/products/devarajas-k556" target="_blank" rel="noopener noreferrer">Redragon K556 RGB Mechanical
                    Gaming Keyboard</a> with which I feel very comfortable while programming or playing.
            </li>
            <li>
                To move the pointer I use a <a href="https://www.razer.com/gaming-mice/razer-basilisk-v3" target="_blank" rel="noopener noreferrer">Razer
                    Basilisk V3</a> with 26,000 dpi precision, so that I don't miss any of the few clicks I make with
                it while programming.
            </li>
            <li>
                The keyboard and the mouse share a single <a href="https://www.razer.com/gaming-mouse-mats/razer-strider-chroma"
                    target="_blank" rel="noopener noreferrer">Razer Strider Chroma</a> hybrid mouse mat, which I think
                gives the desk a nice gaming touch.
            </li>
            <li>
                Finally, the wall behind the desk is covered with
                <a href="https://us.govee.com/products/govee-glide-hexagon-light-panels-ultra" target="_blank" rel="noopener noreferrer">
                    Govee Glide Hexagon Light Panels Ultra
                </a>
                RGBIC 3D wall lights. They sync with whatever is on screen, which is either great for immersion or a
                terrible idea at 2 AM.
            </li>
        </ul>

        <details class="my-5 ml-8">
            <summary class="cursor-pointer">
                <span class="text-indigo-600 font-bold">
                    My previous setup
                </span>
                <p class="m-0">The rig I used until 2025</p>
            </summary>
            <div>
                <h3 class="text-xl">Hardware</h3>
                <img src="/assets/images/cpu.png" alt="My previous PC" class="md:w-2/3 mx-auto my-3">
                <ul class="list-none">
                    <li>
                        CPU:
                        <a href="https://ark.intel.com/content/www/us/en/ark/products/199271/intel-core-i5-10400-processor-12m-cache-up-to-4-30-ghz.html"
                            target="_blank" rel="noopener noreferrer">
                            Intel Core i5-10400
                        </a>
                    </li>
                    <li>
                        GPU:
                        <a href="https://www.gigabyte.com/Graphics-Card/GV-R56XTGAMING-OC-6GD" target="_blank" rel="noopener noreferrer">
                            Gigabyte Radeon RX 5600 XT GAMING OC 6G
                        </a>
                    </li>
                    <li>
                        RAM:
                        <a href="https://www.corsair.com/us/en/s/vengeance-rgb-pro-memory" target="_blank" rel="noopener noreferrer">
                            Corsair Vengeance RGB Pro DDR4 3600
                        </a>
                        32 GB (2 x 16 GB)
                    </li>
                    <li>
                        CPU Cooler:
                        <a href="https://nzxt.com/products/kraken-m22" target="_blank" rel="noopener noreferrer">Kraken M22 Liquid Cooler</a>
                    </li>
                    <li>
                        Storage:
                        <ul class="list-none">
                            <li>
                                <a href="https://www.westerndigital.com/products/internal-drives/wd-blue-sn550-nvme-ssd"
                                    target="_blank" rel="noopener noreferrer">
                                    Western Digital Blue SN550 NVMe SSD
                                </a>
                                500GB
                            </li>
                            <li>
                                <a href="https://www.seagate.com/products/hard-drives/barracuda-hard-drive/" target="_blank" rel="noopener noreferrer">
                                    Seagate BarraCuda Internal Hard Drive HDD
                                </a>
                                2TB
                            </li>
                        </ul>
                    </li>
                    <li>
                        Motherboard:
                        <a href="https://www.msi.com/Motherboard/MPG-Z490-GAMING-PLUS" target="_blank" rel="noopener noreferrer">
                            MSI MPG Z490 Gaming Plus
                        </a>
                    </li>
                    <li>
                        PSU:
                        <a href="https://www.evga.com/products/product.aspx?pn=220-GA-0650-X1" target="_blank" rel="noopener noreferrer">
                            EVGA SuperNOVA 650 GA, 80 Plus Gold, Fully Modular
                        </a>
                        650W
                    </li>
                    <li>
                        Case:
                        <a href="https://nzxt.com/products/h510" target="_blank" rel="noopener noreferrer">NZXT H510 Matte Black/Red</a>
                    </li>
                </ul>

                <h3 class="text-xl mt-10">Audio + Video + Peripherals</h3>
                <img src="/assets/images/setup.png" alt="My previous setup" class="md:w-2/3 mx-auto my-3">
                <ul class="list-none">
                    <li>
                        A <a href="https://www.sceptre.com/Monitors/UltraWide/C305B-200UN-30-Curved-Monitor-product1134category12category95.html"
                            target="_blank" rel="noopener noreferrer">
                            Sceptre 30-inch Curved Gaming Monitor
                        </a>
                        Ultra Wide 200Hz, which I usually split in two or three depending on what I was doing.
                    </li>
                    <li>
                        An HP Gaming Headset H300 whenever I needed to concentrate.
                    </li>
                    <li>
                        A <a href="https://support.razer.com/gaming-mice/razer-deathadder-elite/" target="_blank" rel="noopener noreferrer">
                            Razer Deathadder Elite
                        </a>
                        with 16,000 dpi precision to move the pointer.
                    </li>
                    <li>
                        A <a href="https://www.razer.com/gaming-mouse-mats/razer-goliathus-extended-chroma" target="_blank" rel="noopener noreferrer">
                            Razer Goliathus Extended Chroma Gaming Mouse Mat
                        </a>
                        big enough to hold the keyboard and the mouse on the same pad.
                    </li>
                </ul>
            </div>
        </details>
    </section>

@stop
