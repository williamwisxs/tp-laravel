# TP Final - Application MVC Laravel

Application interne de gestion d'utilisateurs pour le module PHP Avance.

## Fonctionnalites

- Authentification session: `GET /login`, `POST /login`, `POST /logout`
- Liste des utilisateurs: `GET /user/index`
- Creation d'un utilisateur (admin seulement): `GET /user/create`, `POST /user/store`
- Detail d'un utilisateur: `GET /user/show/{id}`
- Suppression d'un utilisateur (admin seulement): `POST /user/delete/{id}`
- Modification de role (admin seulement): `POST /user/role/{id}`

## Securite

- Protection CSRF sur tous les formulaires mutateurs (`@csrf`)
- Actions sensibles en POST uniquement
- Echappement XSS par Blade (`{{ }}`)
- Controle d'acces par role (`admin` / `collaborateur`)

## Installation rapide

1. Installer les dependances Composer.
2. Configurer `.env` et la base de donnees.
3. Lancer migrations et seeding.
4. Demarrer le serveur local.

Commandes:

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```

Acces principal:

- `http://127.0.0.1:8000/user/index`

## Comptes seedes

- Admin: `admin@example.com` (role `admin`)
- Collaborateur: `collab@example.com` (role `collaborateur`)
- Mot de passe seed par defaut: `supersecret`

