# Mini-site d'inscription événement (PHP 8.5)

## Fonctionnement

- Formulaire e-mail + texte (255 caractères maximum).
- Validation côté serveur et jeton CSRF.
- Enregistrement des demandes en attente dans `data/pending.csv`.
- Envoi d'un e-mail de confirmation via SMTP / PHPMailer.
- Jeton de confirmation aléatoire, à usage unique et valable 24 heures.
- Après confirmation, remplacement de la ligne existante dans `data/registrations.csv`.
- Les adresses e-mail ne sont jamais stockées en clair : la clé est un HMAC-SHA-256.

Une nouvelle demande ne modifie pas une inscription déjà confirmée avant que le propriétaire de l'adresse e-mail confirme la nouvelle demande.

## Prérequis

- PHP 8.5 avec extensions `mbstring`, `openssl` et `fileinfo`.
- Composer.
- Un serveur SMTP.
- HTTPS en production.

## Installation

1. Placez le projet sur le serveur, avec `public/` comme DocumentRoot.
2. Depuis la racine du projet, exécutez `composer install --no-dev --optimize-autoloader`.
3. Définissez les variables d'environnement listées dans `.env.example` dans la configuration de l'hébergement.
4. Générez `EMAIL_HASH_SECRET` avec :

   ```sh
   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
   ```

5. Donnez à PHP les droits d'écriture sur `data/`. Le code tente de limiter les permissions à 0700 pour le répertoire et 0600 pour les fichiers.
6. Configurez `APP_BASE_URL` avec l'URL publique exacte, sans slash final.
7. Testez l'envoi SMTP et la confirmation avant ouverture au public.

## DocumentRoot

Le DocumentRoot doit pointer vers le dossier `public/`, et non vers la racine du projet.

Ainsi, `src/`, `config/`, `vendor/` et `data/` ne sont pas directement accessibles par HTTP.

## CSV

`data/pending.csv` et `data/registrations.csv` sont créés automatiquement.

Colonnes :

- `email_hash` : HMAC-SHA-256 de l'adresse normalisée.
- `message` : texte saisi.
- `token_hash` : hash SHA-256 du jeton (vide après confirmation).
- `created_at` : date de la demande.
- `confirmed_at` : date de confirmation (vide en attente).

Le CSV est écrit en UTF-8, avec séparateur virgule et échappement standard. Les écritures sont protégées par un verrou commun et effectuées via un fichier temporaire puis renommage.

## SMTP

`SMTP_ENCRYPTION` accepte `tls` (STARTTLS, généralement port 587) ou `ssl` (TLS implicite, généralement port 465).

Ne désactivez pas la vérification des certificats TLS. En cas d'échec, vérifiez l'hôte, le port, les identifiants et les restrictions réseau de l'hébergeur.

## Tests manuels conseillés

1. Soumettre une adresse et un texte de moins de 255 caractères.
2. Vérifier la réception du mail et la présence du texte dans celui-ci.
3. Vérifier que `pending.csv` ne contient ni adresse en clair ni jeton en clair.
4. Cliquer sur le lien : la ligne doit apparaître dans `registrations.csv`.
5. Réutiliser la même adresse avec un autre texte : l'ancienne ligne confirmée doit rester jusqu'au clic sur le nouveau lien.
6. Confirmer le nouveau lien : la ligne confirmée doit être remplacée.
7. Vérifier qu'un lien expiré, modifié ou déjà utilisé est refusé.
8. Tester les textes contenant accents, apostrophes, virgules, guillemets, retours à la ligne et caractères emoji.

## Points à compléter avant production

- Ajouter une limitation de fréquence des demandes (au niveau reverse proxy ou application), idéalement par IP et par adresse hashée.
- Ajouter une politique de conservation et une procédure de suppression des données.
- Ajouter une page d'information RGPD et un contact responsable du traitement.
- Prévoir sauvegardes chiffrées et supervision de l'envoi SMTP.
- Ne pas afficher les exceptions techniques aux visiteurs ; les détails sont réservés aux journaux serveur.
- Selon le niveau de trafic et l'importance des inscriptions, envisager SQLite plutôt que CSV. Le CSV est adapté à un faible volume et à un usage simple, mais ne fournit pas de transactions multi-fichiers.
