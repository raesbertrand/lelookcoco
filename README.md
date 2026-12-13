# Mini-site d'inscription événement — PHP 8.6

Application sans framework et sans dépendance externe : aucun Composer, aucun `vendor/`.

## Fonctionnement
- Formulaire e-mail + texte (255 caractères maximum), validation côté serveur.
- Protection CSRF et honeypot.
- Demandes en attente dans `data/pending.csv`.
- E-mail envoyé avec la fonction native PHP `mail()`.
- Jeton de confirmation aléatoire, à usage unique, valable 24 heures.
- Confirmation en POST pour limiter les validations automatiques par robots d'analyse de liens.
- Après confirmation, remplacement de la ligne existante dans `data/registrations.csv`.
- Adresse e-mail stockée sous forme de HMAC-SHA-256, jamais en clair.

Une nouvelle demande ne remplace pas l'inscription confirmée avant que le propriétaire de l'adresse confirme la nouvelle demande.

## Prérequis
- PHP 8.6.
- Extensions `mbstring` et `openssl`.
- Fonction PHP `mail()` opérationnelle.
- HTTPS en production.

Aucune installation de dépendance n'est nécessaire.

## Installation
1. Placez le projet sur le serveur, avec `public/` comme DocumentRoot.
2. Définissez les variables de `.env.example` dans l'environnement du serveur (le fichier exemple n'est pas chargé automatiquement).
3. Générez `EMAIL_HASH_SECRET` avec `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`.
4. Définissez `APP_BASE_URL` avec l'URL publique exacte, sans slash final.
5. Donnez à PHP les droits d'écriture sur `data/`.
6. Utilisez une adresse `MAIL_FROM` appartenant à votre domaine et testez l'envoi réel.

## DocumentRoot
Le DocumentRoot doit pointer vers `public/`, pas vers la racine du projet. Les répertoires `src/`, `config/` et `data/` ne doivent pas être accessibles directement depuis le web.

## Envoi des e-mails
`mail()` remet le message au système d'envoi configuré par l'hébergeur ; la fonction ne réalise pas elle-même une connexion SMTP. Un retour `true` signifie que le message a été accepté pour traitement, pas qu'il est arrivé en boîte de réception.

Vérifiez les quotas et journaux d'envoi de votre offre OVH. Utilisez une adresse expéditrice de votre domaine et configurez SPF, DKIM et idéalement DMARC.

## CSV
Les fichiers sont créés automatiquement. Colonnes : `email_hash`, `message`, `token_hash`, `created_at`, `confirmed_at`. Le verrouillage `flock()` protège les accès concurrents au stockage ; les écritures passent par un fichier temporaire puis renommage.

## Tests avant production
- Soumettre une inscription et vérifier le mail (HTML et texte).
- Vérifier l'absence d'e-mail en clair et de jeton en clair dans le CSV.
- Ouvrir le lien, puis cliquer sur le bouton de confirmation.
- Tester le remplacement d'une inscription existante après confirmation.
- Tester un jeton expiré, modifié et déjà utilisé.
- Tester accents, apostrophes, virgules, guillemets, retours à la ligne et emoji.

## À compléter avant production
- Ajouter une limitation de fréquence par IP et par adresse hashée.
- Définir une durée de conservation et une procédure de suppression.
- Ajouter une information RGPD.
- Prévoir sauvegardes chiffrées et supervision des envois.
- Pour un trafic plus important, préférer SQLite : le CSV ne fournit pas de transactions multi-fichiers.
