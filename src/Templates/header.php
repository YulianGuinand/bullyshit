<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'BULLYSHIT - Some people deserve to be roasted'; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,800&family=Hanken+Grotesk:wght@400;500;700&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @import "tailwindcss";

        @theme {
            /* Palette de ton Design System */
            --color-bg-main: #131313;
            --color-surface: #201f1f;
            --color-surface-card: #1c1b1b;
            --color-primary: #ff5167;        /* Neon Pink */
            --color-primary-light: #ffb3b5;  /* Soft Pink */
            --color-accent: #c5f400;         /* Volt Yellow */
            --color-info: #00daf8;           /* Electric Blue */

            /* Typographies */
            --font-display: "Bricolage Grotesque", sans-serif;
            --font-body: "Hanken Grotesk", sans-serif;
            --font-mono: "JetBrains Mono", monospace;
        }

        /* Style global pour les boutons Neo-Brutalistes (effet de clic physique) */
        .btn-brutal-pink {
            @apply font-mono font-bold text-black bg-primary border-2 border-black rounded-sm shadow-[4px_4px_0px_0px_#ffffff] transition-all active:translate-x-[4px] active:translate-y-[4px] active:shadow-none cursor-pointer;
        }
        .btn-brutal-white {
            @apply font-mono font-bold text-white bg-transparent border-2 border-white rounded-sm shadow-[4px_4px_0px_0px_#ff5167] transition-all active:translate-x-[4px] active:translate-y-[4px] active:shadow-none cursor-pointer;
        }
        .btn-brutal-accent {
            @apply font-mono font-bold text-black bg-accent border-2 border-black rounded-sm shadow-[4px_4px_0px_0px_#ffffff] transition-all active:translate-x-[4px] active:translate-y-[4px] active:shadow-none cursor-pointer;
        }
    </style>
</head>

<body class="bg-bg-main text-white font-body min-h-screen flex flex-col antialiased">
    <?php if ($public): ?>
        <header class="fixed top-0 left-0 w-screen border-b-2 border-zinc-800 px-6 py-4 bg-bg-main">
            <div class="container mx-auto flex justify-between items-center">
                <div class="font-display text-2xl font-extrabold tracking-tighter text-primary">
                    BULLYSHIT
                </div>
                <nav class="hidden md:flex gap-6 font-mono text-xs uppercase tracking-wider text-zinc-400">
                    <a href="#" class="hover:text-white">The Pit</a>
                    <a href="#" class="hover:text-white">Hall of Shame</a>
                    <a href="#" class="hover:text-white">Log a Clash</a>
                    <a href="#" class="hover:text-white">Leaderboard</a>
                </nav>
                <?php if (isset($_SESSION["user"])): ?>
                    <div class="flex flex-row gap-2">
                        <a href="/dashboard" class="font-mono cursor-pointer text-xs border border-white px-4 py-1.5 rounded-sm hover:bg-white hover:text-black transition-colors">
                            Dashboard
                        </a>
                        <form action="/log-out" method="POST">
                            <button type="submit" class="font-mono cursor-pointer text-primary text-xs border border-primary px-4 py-1.5 rounded-sm hover:bg-primary hover:text-black transition-colors">
                                Log Out
                            </button>
                        </form>
                    </div>
                <?php else : ?>
                    <a href="/sign-in" class="font-mono cursor-pointer text-xs border border-white px-4 py-1.5 rounded-sm hover:bg-white hover:text-black transition-colors">
                        Start Roasting
                    </a>
                <?php endif ?>
            </div>
        </header>
    <?php else : ?>
        <header class="fixed top-0 left-0 w-screen border-b border-primary-light px-6 py-4 bg-bg-main z-10">
            <div class="flex justify-between items-center">
                <div class="font-display text-2xl font-extrabold tracking-tighter text-primary">
                    BULLYSHIT
                </div>

                <div class="flex items-center gap-4">
                    <!-- <form>
                        <label class="flex flex-row relative border-2 border-white p-2 gap-2 items-center">
                            <input type="text" placeholder="SEARCH CLASHES..." class="focus-visible:outline-none font-mono text-sm md:w-md" />
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffb3b5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                                <path d="m21 21-4.34-4.34" />
                                <circle cx="11" cy="11" r="8" />
                            </svg>
                        </label>
                    </form> -->

                    <a href="/dashboard/my-burns" class="cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffb3b5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flame-icon lucide-flame">
                            <path d="M12 3q1 4 4 6.5t3 5.5a1 1 0 0 1-14 0 5 5 0 0 1 1-3 1 1 0 0 0 5 0c0-2-1.5-3-1.5-5q0-2 2.5-4" />
                        </svg>
                    </a>

                    <a href="/dashboard/hall-of-shame" class="cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffb3b5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-podium-icon lucide-podium" class="cursor-pointer">
                            <path d="M12 6V2h-1" />
                            <path d="M9 15a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1" />
                            <path d="M9 21V11a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v10" />
                        </svg>
                    </a>
                </div>
            </div>
        </header>
    <?php endif ?>