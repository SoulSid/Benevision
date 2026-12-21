# Bene Vision — site vitrine + administration

Site vitrine de photographie (PHP / MySQL) avec espace d'administration
pour gérer les galeries, les photos, les tarifs, les textes et les messages.
Conçu pour un hébergement mutualisé classique (le même type que WordPress).

## Contenu

```
benevision-site/          ← à téléverser dans public_html/
├── index.php             Contrôleur frontal (routage des pages)
├── install.php           Installateur guidé (À SUPPRIMER après installation)
├── sitemap.php           Plan du site XML dynamique
├── robots.txt
├── .htaccess             URLs propres + sécurité + cache
├── admin/                Espace d'administration (/admin)
├── includes/             Config, base de données, fonctions (protégé)
├── views/                Gabarits des pages publiques
├── assets/               CSS, JS, images (logo, favicon, og)
├── uploads/              Photos (vignettes + grands formats) — inscriptible
└── sql/schema.sql        Schéma de la base
```

## Prérequis hébergement

- PHP 7.4+ (idéalement 8.x) avec les extensions **PDO_MySQL**, **GD** et **EXIF**
- MySQL 5.7+ ou MariaDB 10.3+
- Apache avec **mod_rewrite** (activé par défaut chez la plupart des hébergeurs)

## Installation

1. **Créez une base de données MySQL** depuis votre panneau d'hébergement
   (cPanel / Plesk…) et notez : hôte, nom de base, utilisateur, mot de passe.
2. **Téléversez** tout le contenu de `benevision-site/` dans `public_html/`
   (ou le dossier de votre domaine).
3. Assurez-vous que le dossier `uploads/` est **inscriptible** (permissions 755
   ou 775 selon l'hébergeur).
4. Ouvrez `https://votre-domaine/install.php` dans le navigateur et suivez le
   formulaire (identifiants MySQL + création du compte admin).
5. À la fin, **supprimez `install.php`** du serveur.
6. Connectez-vous sur `https://votre-domaine/admin/`.

L'installation crée les tables, un jeu de galeries de démonstration (vos photos
déjà optimisées, dans `uploads/seed/`) et les textes par défaut. Vous pouvez
tout modifier depuis l'admin.

## Administration (`/admin`)

- **Tableau de bord** : statistiques et raccourcis.
- **Galeries** : créer / éditer / publier / mettre en avant / réordonner /
  supprimer. Dans une galerie : téléverser des photos (vignettes générées
  automatiquement), légender, réordonner, définir la couverture.
- **Catégories** : gérer les filtres du portfolio.
- **Tarifs** : formules affichées sur la page Tarifs.
- **Messages** : demandes reçues via le formulaire de contact.
- **Réglages** : tous les textes, coordonnées, réseaux sociaux, SEO + mot de passe.

## SEO

- URLs propres (`/portfolio`, `/galerie/aicha-moussa`, `/tarifs`…)
- `<title>`, meta description et canonical uniques par page
- Open Graph + Twitter Cards
- Données structurées JSON-LD (ProfessionalService, ImageGallery, BreadcrumbList)
- `sitemap.xml` dynamique + `robots.txt`
- Images en `lazy-loading` avec dimensions (évite les décalages de mise en page)

## Développement local (facultatif)

Avec PHP installé :

```bash
php -S localhost:8000
```

puis ouvrez http://localhost:8000/install.php

## Sécurité

- Mots de passe hachés (`password_hash`)
- Jetons CSRF sur tous les formulaires
- `includes/` et `config.php` protégés par `.htaccess`
- Exécution PHP désactivée dans `uploads/`
- Anti-spam (honeypot) sur le formulaire de contact
