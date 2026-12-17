---
title: About
description: Senior Full-Stack Engineer with 7+ years building multi-tenant B2B SaaS products, billing systems, and public APIs with Laravel and Vue.js.
---
@extends('_layouts.main')

@section('body')
    <h1 class="text-3xl mb-2">About</h1>
    <p class="text-sm text-gray-400 mt-0 mb-6">
        Senior Full-Stack Engineer · Laravel, Vue.js &amp; Multi-Tenant SaaS · Remote, Venezuela (UTC-4 / US Eastern)
    </p>

    <div class="md:flow-root mb-8">
        <img src="/assets/images/me2.jpg"
            alt="Eduar Bastidas"
            class="block rounded-full h-56 w-56 object-cover mx-auto md:float-right my-4 md:my-0 md:ml-10">

        <p class="mt-0 mb-4">
            Hello! I'm <strong>Eduar Bastidas</strong>, a Senior Full-Stack Engineer with 7+ years
            building multi-tenant B2B SaaS products, billing systems, and public APIs with
            <strong>Laravel</strong>, <strong>Vue.js</strong>, and <strong>Inertia.js</strong>.
        </p>

        <p class="mb-4">
            I've been shipping for the web since 2017, mostly as technical owner of production
            rewrites, database-per-tenant architectures, high-volume queue pipelines, and practical
            AI integrations. I focus on writing scalable, maintainable code that follows the best
            practices of the Laravel and PHP community.
        </p>

        <p class="text-sm text-gray-400 my-0">
            <a href="https://github.com/mreduar" target="_blank" rel="noopener noreferrer">GitHub</a>
            <span class="mx-2">·</span>
            <a href="https://www.linkedin.com/in/mreduar/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            <span class="mx-2">·</span>
            <a href="mailto:eduarbastidas10@gmail.com">eduarbastidas10@gmail.com</a>
            <span class="mx-2">·</span>
            <a href="/contact">Contact</a>
        </p>
    </div>

    <section id="experience" class="mt-10">
        <h2 class="text-2xl group">
            <a href="#experience" class="text-white hover:text-white">Experience<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <div class="mb-8">
            <h3 class="text-lg mb-1">Software Development Engineer at <a href="https://manyrequests.com" target="_blank" rel="noopener noreferrer">ManyRequests</a></h3>
            <p class="text-sm text-gray-400 mt-0 mb-3">Mar 2022 – Present · Remote</p>
            <ul class="list-disc pl-6 space-y-2">
                <li>Led the v1-to-v2 rewrite of a multi-tenant B2B client-portal SaaS (Laravel, Vue 3, Inertia.js, MySQL), authoring <strong>~90% of the production codebase</strong> and migrating legacy tenant data while resolving N+1 and slow SQL bottlenecks (<strong>~10x speedup</strong>). Served as sole full-time engineer owning architecture, code reviews, and production operations directly with the co-founder.</li>
                <li>Engineered <strong>database-per-tenant isolation</strong> with custom agency domains (<code>stancl/tenancy</code>, Cloudflare API), granular RBAC, and <strong>Stripe + Stripe Connect</strong> billing for thousands of agencies, <strong>$1M+ processed billing</strong>, and <strong>~215K monthly emails</strong> via Postmark and Horizon.</li>
                <li>Maintained <strong>~8,000 Pest tests (~42K assertions)</strong> and re-engineered GitHub Actions CI by parallelizing 24 workers on tuned MySQL 8 containers with Vite, PHPStan, and Pint caches, cutting full suite runtime from <strong>~3 hours to ~3 minutes (~60x faster)</strong>.</li>
                <li>Built and shipped a production multi-tenant <strong>Model Context Protocol (MCP) server</strong> (Laravel MCP) exposing 19 workspace tools behind OAuth 2.0 protected-resource discovery and tenant-scoped tokens.</li>
                <li>Conceived and deployed a real-time <strong>outgoing-email phishing classifier</strong> (Laravel AI SDK + Jev) hooked into <code>MessageSending</code> with a fail-open safeguard and feature flag, stopping paying-account phishing abuse without hurting transactional deliverability (<a href="/blog/screening-outgoing-email-for-phishing-with-jev">read the write-up</a>).</li>
                <li>Built tenant-scoped public REST APIs, Zapier integrations, OpenAPI docs (Scramble), outgoing webhooks, real-time updates (Reverb), and multi-GB AWS S3 uploads; solo-architecting the modular <strong>v3 successor</strong> (Billing, CRM, Work) on Laravel 13, Inertia 3, and Vue 3 (<strong>1,100+ test files</strong>).</li>
            </ul>
        </div>

        <div class="mb-8">
            <h3 class="text-lg mb-1">Full-Stack Developer at <a href="https://blockshift.us/" target="_blank" rel="noopener noreferrer">Blockshift</a></h3>
            <p class="text-sm text-gray-400 mt-0 mb-3">Sep 2019 – Mar 2022 · Remote</p>
            <ul class="list-disc pl-6 space-y-2">
                <li>Built a <strong>multi-tenant telemedicine and home-healthcare platform</strong> (Laravel, Vue.js, <code>stancl/tenancy</code>) supporting in-home nurse visits and remote doctor video calls, isolating each country as a tenant and powering live iOS and Android apps still in production.</li>
                <li>Owned <strong>3–5 concurrent custom client web apps</strong> end to end (scoping, database design, backend, frontend, deployment) with Laravel, Vue.js, and REST APIs, alongside custom WordPress and PrestaShop e-commerce extensions.</li>
            </ul>
        </div>

        <div class="mb-8">
            <h3 class="text-lg mb-1">PHP Web Developer at Jak Ideas &amp; Soluciones</h3>
            <p class="text-sm text-gray-400 mt-0 mb-3">Dec 2018 – Jul 2019 · Barquisimeto, Venezuela</p>
            <ul class="list-disc pl-6 space-y-2">
                <li>Built and deployed <strong>3–5 parallel client web apps</strong> using Laravel, PHP, Blade, and MySQL across backend and frontend.</li>
            </ul>
        </div>
    </section>

    <section id="open-source" class="mt-10">
        <h2 class="text-2xl group">
            <a href="#open-source" class="text-white hover:text-white">Open Source<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <div class="space-y-4 my-4">
            <div class="border border-gray-700 rounded-lg p-4 bg-pre/40">
                <div class="flex flex-wrap items-baseline justify-between gap-2 mb-1">
                    <a href="https://github.com/mreduar/s3m" target="_blank" rel="noopener noreferrer" class="text-lg font-bold">mreduar/s3m</a>
                    <span class="text-xs text-gray-400">PHP / Laravel</span>
                </div>
                <p class="my-0 text-sm text-gray-300">
                    Multipart upload package streaming multi-GB files directly to AWS S3 in stateless Laravel apps; used in production at ManyRequests (<a href="/blog/stream-large-file-uploads-aws-s3-laravel-s3m">read the guide</a>).
                </p>
            </div>

            <div class="border border-gray-700 rounded-lg p-4 bg-pre/40">
                <div class="flex flex-wrap items-baseline justify-between gap-2 mb-1">
                    <a href="https://github.com/mreduar/laravel-phpcs" target="_blank" rel="noopener noreferrer" class="text-lg font-bold">mreduar/laravel-phpcs</a>
                    <span class="text-xs text-gray-400">Tooling</span>
                </div>
                <p class="my-0 text-sm text-gray-300">
                    PHP_CodeSniffer ruleset enforcing official Laravel coding style across PHP codebases.
                </p>
            </div>

            <div class="border border-gray-700 rounded-lg p-4 bg-pre/40">
                <div class="flex flex-wrap items-baseline justify-between gap-2 mb-1">
                    <a href="https://github.com/mreduar/laravel-balance" target="_blank" rel="noopener noreferrer" class="text-lg font-bold">mreduar/laravel-balance</a>
                    <span class="text-xs text-gray-400">PHP / Laravel</span>
                </div>
                <p class="my-0 text-sm text-gray-300">
                    Eloquent package for tracking ledger-style balance movements and audit history on Laravel models.
                </p>
            </div>
        </div>
    </section>

    <section id="skills" class="mt-10">
        <h2 class="text-2xl group">
            <a href="#skills" class="text-white hover:text-white">Technical Skills<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-4">
            <div class="border border-gray-700 rounded-lg p-4 bg-pre/40">
                <h3 class="text-base font-bold text-white mt-0 mb-2">Backend &amp; Architecture</h3>
                <p class="my-0 text-sm text-gray-300">
                    PHP 8.x, Laravel (12/13), Multi-Tenancy (stancl/tenancy), REST APIs, OpenAPI (Scramble), Laravel Horizon &amp; Queues, Laravel Reverb, Stripe &amp; Stripe Connect, Webhooks, Pest &amp; PHPUnit, Larastan
                </p>
            </div>

            <div class="border border-gray-700 rounded-lg p-4 bg-pre/40">
                <h3 class="text-base font-bold text-white mt-0 mb-2">Frontend</h3>
                <p class="my-0 text-sm text-gray-300">
                    Vue 3 (Composition API), Inertia.js, Pinia, Vite, JavaScript, Tailwind CSS, Blade
                </p>
            </div>

            <div class="border border-gray-700 rounded-lg p-4 bg-pre/40">
                <h3 class="text-base font-bold text-white mt-0 mb-2">Data, AI &amp; Integrations</h3>
                <p class="my-0 text-sm text-gray-300">
                    MySQL, Redis, AWS S3 (Multipart Uploads), Postmark, OAuth 2.0 (Passport, Sanctum), Laravel AI SDK, Model Context Protocol (MCP)
                </p>
            </div>

            <div class="border border-gray-700 rounded-lg p-4 bg-pre/40">
                <h3 class="text-base font-bold text-white mt-0 mb-2">CI/CD &amp; Tooling</h3>
                <p class="my-0 text-sm text-gray-300">
                    GitHub Actions, Automated Deployments, Laravel Forge, Docker (Laravel Sail), Git, Flare
                </p>
            </div>
        </div>

        <p class="mt-4 mb-6 text-sm text-gray-300">
            For the full list of tools, editor setup, hardware, and what I use day-to-day, check out
            the <a href="/uses">Uses</a> page.
        </p>
    </section>

    <section id="education" class="mt-10">
        <h2 class="text-2xl group">
            <a href="#education" class="text-white hover:text-white">Education<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <p class="mt-0 mb-1 font-bold text-white">B.S. in Systems Engineering</p>
        <p class="mt-0 mb-6 text-gray-300">
            UNEFA (Universidad Nacional Experimental Politécnica de la Fuerza Armada Nacional) · Venezuela · 2011 – 2017
        </p>
    </section>

    <section id="beyond-code" class="mt-10">
        <h2 class="text-2xl group">
            <a href="#beyond-code" class="text-white hover:text-white">Beyond code<span
                    class="ml-3 text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity"
                    aria-hidden="true">#</span></a>
        </h2>

        <p>
            When I'm not coding, I'm usually playing video games with co-workers and friends, or
            planning the next weekend day trip. I like to protect my weekends so I can start each
            work week with full energy.
        </p>
    </section>
@endsection
