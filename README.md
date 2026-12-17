# Fenou Higbé — site web (Laravel)

Site du Fenou Higbé, le marché international des jeunes entrepreneurs.

- **Laravel** (pages en Blade) + **Vite**, **Tailwind CSS 4** et **Alpine.js**.
- **Supabase** garde toutes les données (éditions, galerie, textes des pages,
  partenaires, chiffres, messages, newsletter) : aucune base MySQL n'est
  nécessaire sur l'hébergement.
- Les pages publiques sont mises en cache 5 minutes ; chaque modification
  faite dans l'admin vide ce cache immédiatement.

## Pages

| Adresse | Contenu |
| --- | --- |
| `/` | Accueil (chapitres réordonnables depuis l'admin) |
| `/tour-2026` | Les étapes du Tour 2026 |
| `/a-venir` | L'affiche du Tour 2027 |
| `/galerie`, `/galerie/{id}` | Photos, édition par édition |
| `/initiatives` | L'écosystème Fenou (fiches + photos) |
| `/contact` | WhatsApp, coordonnées et formulaire « carte postale » |
| `/admin` | Administration (connexion avec un compte Supabase admin) |

## Mise en ligne sur un hébergement mutualisé cPanel

Prérequis : **PHP 8.3 ou plus** (cPanel → *Sélectionner une version de PHP*)
avec les extensions `curl`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`,
`xml`, `ctype` et `zip`.

### 1. Préparer l'archive (sur ton ordinateur)

```bash
./deploy/package.sh
```

Le script compile le CSS/JS, installe les dépendances PHP de production et
crée `fenou-higbe-deploiement.zip`.

### 2. Envoyer les fichiers

1. cPanel → **Gestionnaire de fichiers** : crée un dossier `fenou-higbe` à
   côté de `public_html` (pas dedans), envoie l'archive dans ce dossier et
   **extrais-la**.
2. Fais pointer le site vers le dossier `fenou-higbe/public` :
   - pour un domaine supplémentaire ou un sous-domaine : cPanel → *Domaines*
     → *Gérer* → racine du document = `fenou-higbe/public` ;
   - pour le domaine principal : renomme `public_html` en `public_html_ancien`,
     puis dans cPanel → *Terminal* :
     ```bash
     ln -s ~/fenou-higbe/public ~/public_html
     ```

Ainsi, seul le dossier `public` est visible depuis le web ; le code et le
fichier `.env` restent hors de portée.

### 3. Configurer le fichier `.env`

Dans `fenou-higbe`, copie `.env.example` en `.env` puis renseigne :

- `APP_URL` : l'adresse du site (`https://…`) ;
- `SUPABASE_URL` et `SUPABASE_ANON_KEY` : Supabase → *Project Settings* →
  *API* (URL du projet et clé **anon public**, jamais la clé `service_role`).

Puis génère la clé de l'application, dans cPanel → *Terminal* :

```bash
cd ~/fenou-higbe
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Sans accès Terminal : génère la clé sur ton ordinateur (`php artisan
key:generate --show`) et colle-la dans `APP_KEY=`.

Les dossiers `storage` et `bootstrap/cache` doivent être accessibles en
écriture (droits `755`, c'est le cas par défaut sur cPanel).

### 4. Mettre à jour le site plus tard

Relance `./deploy/package.sh`, envoie la nouvelle archive et extrais-la par
dessus (le fichier `.env` n'est pas dans l'archive, il est conservé), puis :

```bash
cd ~/fenou-higbe
php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## Supabase

Le schéma est dans `supabase/schema.sql`. Exécute aussi
`supabase/migrations/2026-11-23_securite.sql` (SQL Editor) : il réserve
l'admin aux comptes de la table `admins` et limite le spam des formulaires.
Les images envoyées depuis l'admin vont dans le bucket public `site-content`
(elles sont redimensionnées et débarrassées de leurs données EXIF dans le
navigateur avant l'envoi).

## Développement local

```bash
composer install
npm install
cp .env.example .env   # puis APP_ENV=local, APP_DEBUG=true, SESSION_SECURE_COOKIE=false
php artisan key:generate
npm run build          # ou « npm run dev » pendant le développement
php artisan serve
```
