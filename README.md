# KAYSOLU SHOP

Petit guide pour préparer et déployer le projet (local / GitHub / hébergement).

## Pré-requis locaux
- XAMPP (Apache + MySQL) pour tester localement
- PHP 7.4+ (selon configuration)
- Composer (optionnel, pour PHPMailer)

## Ne pas committer vos secrets
- `config.php` contient la connexion MySQL — ne le poussez pas sur GitHub.
- `mail_settings.php` (si vous remplissez des identifiants SMTP) ne doit pas être poussé.
- Utilisez `.env` ou variables d'environnement en production.

## Fichiers ajoutés
- `.gitignore` — ignore les fichiers sensibles et dossiers (vendor, config, .env...)
- `.env.example` — exemple de variables d'environnement (DB et SMTP)
- `mail_settings.php.example` — exemple de configuration SMTP pour PHPMailer
- `subscribe.php` — endpoint pour l'inscription newsletter (renvoie JSON)

## Installation locale (XAMPP)
1. Copier le dossier dans `C:\xampp\htdocs\kaysolou_shop` ou cloner le repo dans `htdocs`.
2. Créer la base de données et les tables via `sql/kaysolou_bd.sql` (phpMyAdmin ou mysql client).
3. Démarrer Apache et MySQL dans XAMPP.
4. Ouvrir `http://localhost/kaysolou_shop`.

## Mise en place PHPMailer (optionnel)
1. Installer Composer (https://getcomposer.org/).
2. Dans le dossier du projet exécuter :
   ```powershell
   cd C:\xampp\htdocs\kaysolou_shop
   composer require phpmailer/phpmailer
   ```
3. Copier `mail_settings.php.example` en `mail_settings.php` et renseigner les paramètres SMTP.

## Déployer sur GitHub
1. Initialiser git dans le dossier : `git init`.
2. Créer `.gitignore` (déjà inclus) pour éviter d'envoyer les secrets.
3. Ajouter, commit et pousser vers un repo GitHub distant :
   ```powershell
   git add .
   git commit -m "Initial commit"
   git remote add origin https://github.com/<votre-user>/kaysolou_shop.git
   git branch -M main
   git push -u origin main
   ```

## Déploiement en ligne (options)
- Render / Railway / Heroku (avec une base MySQL) — adaptez `config.php` pour lire les variables d'environnement.
- Hébergement mutualisé (FTP) — poussez via GitHub ou FTP, créez la base et importez `sql/kaysolou_bd.sql`.

## Variables d'environnement utiles
Utilisez `.env` ou variables d'environnement réelles :
- DB_HOST, DB_USER, DB_PASS, DB_NAME
- MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_ENCRYPTION

## Bonnes pratiques
- Ne stockez jamais de mots de passe en clair dans le repo public.
- Testez d'abord localement avant d'exposer en ligne.

Si vous voulez, je peux :
- préparer une branche de déploiement ou un workflow GitHub Actions pour déployer automatiquement,
- ou adapter `config.php`/`subscribe.php` pour lire exclusivement des variables d'environnement (sans fallback),
- ou créer un `README` plus détaillé (installation développeur, scripts composer, etc.).
