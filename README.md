# Mon Portfolio - Adama Traoré

Portfolio web personnel présentant mes compétences, expériences professionnelles et réalisations en génie logiciel et développement d'applications full-stack (Web, Mobile & APIs).

## 🛠️ Stack Technique

- **Backend** : Laravel 12 (PHP 8.2+)
- **Frontend & UI** : Blade Templates, TailwindCSS v4, Vite (JS modulaire)
- **Conteneurisation** : Docker, Docker Compose
- **Qualité & Tests** : PHPUnit, Laravel Pint

## 📂 Structure & Fonctionnalités

- **Accueil (`/`)** :
  - **Hero & À Propos** : Positionnement Full-Stack, sécurité applicative (OWASP) et image optimisée WebP/PNG.
  - **Réalisations (`projects`)** : Catalogue filtrable avec pagination réactive (dont *Social Publisher (TikTok & Facebook)*, *Auto-Recap*, *Safrimat Immo*, *Fruits & Légumes*, *SecureProtocol*).
  - **Compétences & Certifications** : Données centralisées dans `config/portfolio.php` via `PortfolioService`.
  - **Expérience** : Parcours professionnel (Safrimat Burkina, ETP4A).
  - **Contact** : Formulaire AJAX via FormSubmit avec validation HTML5, champ honeypot (`_honey`) et vérification HTTP stricte (`response.ok`).
- **Études de cas (`/projects/{id}`)** : Page dédiée par projet avec contexte métier (`context_key`), contribution exacte (`role_key`), capacités produit (`features`), flux d'architecture sur les projets open-source et section captures commentée prête à activer.
- **Internationalisation (`GET /lang/{locale}`)** : Support complet FR/EN (`lang/fr.json`, `lang/en.json`) avec validation stricte de la locale.
- **SEO, Résilience & Sécurité** : Meta descriptions bornées, Open Graph / Twitter Cards (`alt`, `site_name`), JSON-LD `@graph` (`Person`, `WebSite`, `BreadcrumbList`, `CreativeWork`), `/sitemap.xml` dynamique avec `<lastmod>`, `robots.txt` absolu, pages d'erreur `404`/`500` personnalisées et middleware `SecurityHeaders` (CSP, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`).
- **CI/CD** : Workflow GitHub Actions (`.github/workflows/ci.yml`) exécutant build Vite, contrôle Pint et tests PHPUnit.

## 🚀 Installation & Lancement

```bash
# Cloner le dépôt et installer les dépendances
composer install
npm ci

# Configuration de l'environnement
cp .env.example .env
php artisan key:generate

# Build des assets et démarrage en local
npm run build
php artisan serve
```

## ✅ Tests & Qualité

```bash
php artisan test
./vendor/bin/pint --test
```
