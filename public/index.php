<?php
declare(strict_types=1);

require_once __DIR__ . '/_init.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#650006">
    <title>Rejoindre l'aventure</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            background-color: #650006;
            background-image: linear-gradient(rgba(35, 0, 0, .22), rgba(35, 0, 0, .22)), url("images/fond-carnaval.webp");
            background-size: cover;
            background-position: center top;
            background-attachment: fixed;
        }
        :focus-visible { outline: 3px solid #d6a84b; outline-offset: 3px; }
    </style>
</head>
<body class="min-h-screen text-slate-900 antialiased">
<main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:py-16">
    <header class="mx-auto mb-10 flex max-w-3xl justify-center sm:mb-12">
        <h1 class="sr-only">T'as le look coco ?</h1>
        <img
            src="images/logo-look-coco.webp"
            alt="T'as le look coco ? Avez-vous vraiment le look de vos idées ?"
            width="889"
            height="826"
            fetchpriority="high"
            class="h-auto w-full max-w-[min(100%,560px)] drop-shadow-2xl"
        >
    </header>

    <aside class="mx-auto mb-7 flex max-w-3xl items-center gap-3 rounded-2xl border border-amber-300/70 bg-[#fff8df]/95 px-4 py-3 text-[#5b1017] shadow-lg backdrop-blur-sm sm:mb-9 sm:px-5 sm:py-4" aria-label="Information sur les règles du jeu">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#8f1824] text-xl text-amber-100" aria-hidden="true">↓</span>
        <p class="text-sm font-semibold leading-6 sm:text-base">Le rappel des règles du jeu se trouve en bas de page. Pense à faire défiler pour le retrouver !</p>
    </aside>

    <div class="grid items-start gap-6 lg:grid-cols-2 lg:gap-8">
        <!-- Carte d'inscription : le traitement PHP reste inchangé. -->
        <section class="rounded-3xl border border-amber-200/80 bg-[#fffdf8]/95 p-6 shadow-xl backdrop-blur-sm sm:p-8" aria-labelledby="registration-title">
            <div class="flex items-center gap-3">
                <span class="flex size-11 items-center justify-center rounded-2xl bg-[#7b1720]/10 text-xl text-[#7b1720]" aria-hidden="true">✉</span>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#9b2630]">Participer</p>
                    <h2 id="registration-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Ta punchline</h2>
                </div>
            </div>
            <p class="mt-5 leading-7 text-slate-600">Le mail est obligatoire pour la validation de ta punchline et te permettra de la modifier plus tard.</p>

            <?php if (is_array($flash)): ?>
                <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm leading-6 text-blue-900" role="status" aria-live="polite">
                    <?= e((string) $flash['message']) ?>
                </div>
            <?php endif; ?>

            <form class="mt-7" method="post" action="inscription.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                <!-- Honeypot anti-robot : ce champ doit rester invisible pour les humains. -->
                <div class="absolute -left-[10000px] h-px w-px overflow-hidden" aria-hidden="true">
                    <label for="website">Ne pas remplir</label>
                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-800">Adresse e-mail</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        maxlength="254"
                        required
                        placeholder="vous@exemple.fr"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#9b2630] focus:outline-none focus:ring-4 focus:ring-amber-100"
                    >
                </div>

                <div class="mt-5">
                    <label for="message" class="mb-2 block text-sm font-semibold text-slate-800">Ta punchline</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        maxlength="75"
                        aria-describedby="message-help"
                        required
                        placeholder="Une phrase courte sur le caractère de ton personnage ou un indice le concernant"
                        class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-base leading-6 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-[#9b2630] focus:outline-none focus:ring-4 focus:ring-amber-100"
                    ></textarea>
                    <div class="mt-2 flex items-center justify-between gap-3 text-sm">
                        <p id="message-help" class="text-slate-500">75 caractères maximum.</p>
                        <p class="shrink-0 font-semibold tabular-nums text-slate-600" aria-live="polite" aria-atomic="true"><span id="message-count">0</span> / 75</p>
                    </div>
                </div>

                <button type="submit" class="mt-7 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#8f1824] px-5 py-3.5 text-base font-semibold text-white shadow-sm transition hover:bg-[#70111b] active:bg-[#560c14]">
                    Je m'inscris <span aria-hidden="true">→</span>
                </button>
                <p class="mt-4 text-center text-xs leading-5 text-slate-500">Ton inscription sera prise en compte après confirmation par e-mail.</p>
            </form>
        </section>

        <!-- Présentation du jeu -->
        <section class="overflow-hidden rounded-3xl border border-amber-300/30 bg-[#3b070d]/95 p-6 text-white shadow-xl backdrop-blur-sm sm:p-8" aria-labelledby="game-title">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-amber-300">Le principe du déguisement</span>
                <!-- <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Simple & collectif</span> -->
            </div>
            <h2 id="game-title" class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">Un look, un perso</h2>
            <p class="mt-4 leading-7 text-slate-300">C'est un genre de secret story, quelque part entre le carnaval et le jeu de rôle.</p>

            <div class="mt-8 space-y-5">
                <div class="flex gap-4">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-300/15 font-bold text-amber-200">01</span>
                    <div>
                        <h3 class="font-semibold text-white">Trouve un déguisement</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Un métier, un personnage célèbre, un cliché...</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300"><span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Exemple 1 : tu te déguise en pompier</span></p>
                        <p class="mt-1 text-sm leading-6 text-slate-300"><span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Exemple 2 : tu te déguise en Jordan Bardella</span></p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-300/15 font-bold text-amber-200">01</span>
                    <div>
                        <h3 class="font-semibold text-white">Imagine ton personnage ou un trait de caractère particulier.</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Droitard, gaucho, maladroit... Tu peux ajouter un détail à ton déguisement pour trahir un peu ton perso ou pimenter ton costume.</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300"><span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Exemple 1 : tu as le vertige</span></p>
                        <p class="mt-1 text-sm leading-6 text-slate-300"><span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Exemple 2 : tu es quelqu'un d'ouvert sur le monde et profondément humaniste.</span></p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-300/15 font-bold text-amber-200">02</span>
                    <div>
                        <h3 class="font-semibold text-white">Donne une punchline</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Résume en une phrase ton personnage.</p>
                        <p class="mt-1 text-sm leading-6 text-slate-300"><span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Exemple 1 : "Je ne suis jamais monté sur une échelle"</span></p>
                        <p class="mt-1 text-sm leading-6 text-slate-300"><span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Exemple 2 : "We are the world"</span></p>
                    </div>
                </div>
            </div>

            <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-5 sm:p-6">
                <div class="flex items-center gap-2 text-sm font-semibold text-amber-300"><span aria-hidden="true" class="text-lg">🎭</span> But du jeu</div>
                <p class="mt-3 text-lg font-semibold leading-7 text-white">Trouvons les persos !</p>
                <p class="mt-2 text-sm leading-6 text-slate-300">Toutes les punchlines seront imprimées sur des étiquettes. Au fil des discussions dans la soirée, quand tu penses avoir trouvé le propriétaire de l'une d'elles, donne la lui et la personne l'accrochera à son déguisement.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs text-slate-200">Les étiquettes sont redistribuables à volonté</span>
                    <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs text-slate-200">A minuit, on révèle tout !</span>
                </div>
            </div>
        </section>
    </div>
<!-- 
    <footer class="mt-9 text-center text-sm font-medium text-white drop-shadow">
        Une bonne histoire commence souvent par une simple idée.
    </footer> -->
</main>
<script>
    (() => {
        const message = document.getElementById('message');
        const counter = document.getElementById('message-count');
        if (!message || !counter) return;

        const updateCounter = () => {
            counter.textContent = String(Array.from(message.value).length);
        };

        message.addEventListener('input', updateCounter);
        updateCounter();
    })();
</script>
</body>
</html>
