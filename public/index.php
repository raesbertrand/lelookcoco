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
    <meta name="theme-color" content="#f8fafc">
    <title>Rejoindre l'aventure</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        :focus-visible { outline: 3px solid #2563eb; outline-offset: 3px; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
<main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:py-16">
    <header class="mx-auto mb-10 max-w-3xl text-center sm:mb-12">
        <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-4 py-1.5 text-sm font-semibold text-blue-700">
            <span aria-hidden="true" class="text-lg">🎭</span> Une aventure à partager
        </span>
        <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
            Et si on jouait <span class="text-blue-600">ensemble&nbsp;?</span>
        </h1>
        <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">
            Imagine un personnage, découvre une situation inattendue et participe à une histoire qui se construit avec les autres.
        </p>
    </header>

    <div class="grid items-start gap-6 lg:grid-cols-2 lg:gap-8">
        <!-- Carte d'inscription : le traitement PHP reste inchangé. -->
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8" aria-labelledby="registration-title">
            <div class="flex items-center gap-3">
                <span class="flex size-11 items-center justify-center rounded-2xl bg-blue-100 text-xl text-blue-700" aria-hidden="true">✉</span>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-600">Participer</p>
                    <h2 id="registration-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Rejoindre l'aventure</h2>
                </div>
            </div>
            <p class="mt-5 leading-7 text-slate-600">Laisse-nous ton adresse e-mail et quelques mots. Tu recevras un message pour confirmer ton inscription.</p>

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
                        class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                <div class="mt-5">
                    <label for="message" class="mb-2 block text-sm font-semibold text-slate-800">Quelques mots sur vous</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        maxlength="75"
                        aria-describedby="message-help"
                        required
                        placeholder="Un personnage qui vous inspire, une idée, une envie…"
                        class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-base leading-6 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-100"
                    ></textarea>
                    <div class="mt-2 flex items-center justify-between gap-3 text-sm">
                        <p id="message-help" class="text-slate-500">75 caractères maximum.</p>
                        <p class="shrink-0 font-semibold tabular-nums text-slate-600" aria-live="polite" aria-atomic="true"><span id="message-count">0</span> / 75</p>
                    </div>
                </div>

                <button type="submit" class="mt-7 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 text-base font-semibold text-white shadow-sm transition hover:bg-blue-700 active:bg-blue-800">
                    Je m'inscris <span aria-hidden="true">→</span>
                </button>
                <p class="mt-4 text-center text-xs leading-5 text-slate-500">Ton inscription sera prise en compte après confirmation par e-mail.</p>
            </form>
        </section>

        <!-- Présentation du jeu -->
        <section class="overflow-hidden rounded-3xl bg-slate-900 p-6 text-white shadow-sm sm:p-8" aria-labelledby="game-title">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-blue-300">Le principe du jeu</span>
                <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-medium text-slate-200">Simple & collectif</span>
            </div>
            <h2 id="game-title" class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">Une histoire, plusieurs façons de la vivre.</h2>
            <p class="mt-4 leading-7 text-slate-300">Chaque joueur imagine un personnage. Une personne décrit le décor et les événements, puis chacun décide comment son personnage réagit. Pas besoin d'être comédien ou spécialiste : l'idée est de créer ensemble.</p>

            <div class="mt-8 space-y-5">
                <div class="flex gap-4">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/15 font-bold text-blue-200">01</span>
                    <div>
                        <h3 class="font-semibold text-white">Imagine ton personnage</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Une journaliste curieuse, un étudiant débrouillard, une médecin, un voisin plein de ressources…</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/15 font-bold text-blue-200">02</span>
                    <div>
                        <h3 class="font-semibold text-white">Écoute la situation</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Le groupe découvre un lieu, un problème ou un événement inattendu.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/15 font-bold text-blue-200">03</span>
                    <div>
                        <h3 class="font-semibold text-white">Dis ce que tu fais</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-300">Tu proposes une action. Le groupe échange et l'histoire avance selon les décisions de chacun.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-5 sm:p-6">
                <div class="flex items-center gap-2 text-sm font-semibold text-amber-300"><span aria-hidden="true" class="text-lg">🎭</span> Exemple de situation</div>
                <p class="mt-3 text-lg font-semibold leading-7 text-white">Le dernier métro vient de partir.</p>
                <p class="mt-2 text-sm leading-6 text-slate-300">Sur le quai presque vide, un téléphone abandonné se met à sonner. Une annonce étrange retentit dans les haut-parleurs. Que fait ton personnage&nbsp;?</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs text-slate-200">Répondre au téléphone</span>
                    <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs text-slate-200">Chercher le propriétaire</span>
                    <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs text-slate-200">Prévenir la sécurité</span>
                </div>
            </div>
        </section>
    </div>

    <footer class="mt-9 text-center text-sm text-slate-500">
        Une bonne histoire commence souvent par une simple idée.
    </footer>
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
