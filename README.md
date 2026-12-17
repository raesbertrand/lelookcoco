# Mini-site d'inscription à un événement

Application PHP sans framework ni dépendance PHP externe, compatible avec PHP 8.6.

## Présentation

- Formulaire d'inscription avec adresse e-mail et texte limité à 75 caractères.
- Double confirmation par e-mail.
- Confirmation automatique à l’ouverture du lien GET reçu par e-mail (aucun clic supplémentaire sur la page).
- Stockage CSV avec verrouillage des écritures.
- Adresse e-mail représentée par un HMAC-SHA-256 dans les fichiers CSV.
- Nouvelle inscription en attente sans écraser une inscription déjà confirmée.
- Envoi des e-mails avec la fonction native PHP `mail()`.
- Interface responsive utilisant Tailwind CSS via CDN (aucun Node.js, npm ou compilation requis).

## Configuration

1. Copier `.env.example` vers `.env` à la racine du projet.
2. Renseigner `APP_BASE_URL`, `EMAIL_HASH_SECRET`, `MAIL_FROM` et les autres paramètres.
3. Le fichier `config/config.php` charge explicitement le fichier `.env` situé à la racine.
4. Le répertoire `data/` est créé par l'application à la racine du projet ; il doit rester hors du répertoire public et être accessible en écriture par PHP.
5. Configurer le DocumentRoot du sous-domaine sur le répertoire `public/` lorsque l'hébergement le permet. Ne pas modifier une entrée Multisite liée à Git sans avoir vérifié son association.

## Développement local

Utiliser WAMP ou un serveur PHP avec les extensions `mbstring` et `fileinfo` nécessaires selon la configuration. Le CDN Tailwind et la police Google nécessitent une connexion Internet dans le navigateur.

## Déploiement

Aucune installation Node.js ou npm n'est nécessaire sur OVH. Le navigateur charge Tailwind CSS depuis le CDN. Le site requiert PHP 8.6 et un système d'envoi de courriel fonctionnel (`mail()` ou configuration locale équivalente).

Attention : le Play CDN Tailwind est prévu pour le développement et le prototypage ; pour une production durable, préférer ultérieurement un fichier CSS compilé et versionné.


### Fond graphique

Le fond de scène fourni pour la soirée est intégré dans `public/images/fond-carnaval.webp` et utilisé sur la page d’inscription ainsi que sur la page de confirmation.


## Téléchargement privé des inscriptions

La page `public/data.php` est accessible à l'adresse `/data.php` (aucun lien n'est ajouté au site). Elle demande un mot de passe administrateur configuré dans `.env` avec `ADMIN_PASSWORD_HASH`.

Pour générer le hash du mot de passe avec PHP :

```bash
php -r "echo password_hash('VotreMotDePasseLong', PASSWORD_DEFAULT), PHP_EOL;"
```

Copier le résultat dans `.env` : `ADMIN_PASSWORD_HASH="..."`. Ne jamais publier le mot de passe ni le hash. Utiliser un mot de passe unique et long, et accéder à cette page uniquement en HTTPS.

L'export contient les inscriptions confirmées uniquement. Les adresses e-mail étant stockées sous forme d'empreinte HMAC dans l'application, l'export fournit cette empreinte, la punchline et les dates ; il ne peut pas restituer les adresses e-mail originales.
