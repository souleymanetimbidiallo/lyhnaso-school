# Lyhnaso-School

Site web du groupe scolaire Hadjan Nankolan Souare (« Lyhnaso »), situé à Kobayah. Le projet présente l’établissement, ses niveaux d’enseignement, les admissions, la vie scolaire, les actualités, les galeries et les réussites.

Le site est développé en PHP natif avec MySQL, sans framework ni gestionnaire de dépendances.

## Fonctionnalités

- navigation responsive avec sous-menus accessibles ;
- pages de présentation structurées par rubrique ;
- inscription des membres ;
- connexion, session et déconnexion sécurisées ;
- formulaire de contact enregistré en base ;
- galerie de photos et vidéo optimisées ;
- liste de l’administration ;
- maquette de bulletin scolaire ;
- protection CSRF et requêtes SQL préparées ;
- pages adaptées aux écrans mobiles.

## Prérequis

- PHP 8.1 ou supérieur ;
- extension PHP `pdo_mysql` ;
- extension PHP `mbstring` ;
- MySQL 8 ou MariaDB 10.4+ ;
- un serveur web comme Apache ou Nginx, ou le serveur local de PHP.

Vérifier les extensions PHP :

```bash
php -m | grep -E 'PDO|pdo_mysql|mbstring'
```

## Installation

### 1. Récupérer le projet

```bash
git clone <url-du-depot>
cd lyhnaso-school
```

### 2. Créer la base de données

Le fichier `school.sql` crée la base `school`, ses tables et quelques données de démonstration.

> Attention : ce fichier contient des instructions `DROP TABLE`. Le réimporter supprime les données existantes des tables concernées. Il est prévu pour une installation initiale ou une réinitialisation de développement, pas comme migration de production.

```bash
mysql -u root -p < school.sql
```

Tables créées :

- `membres` : comptes et profils ;
- `administration_ecole` : membres de l’administration ;
- `messages_contact` : messages envoyés depuis le formulaire Contact.

### 3. Configurer la connexion MySQL

L’application lit les variables d’environnement suivantes :

| Variable | Description | Valeur locale par défaut |
| --- | --- | --- |
| `SCHOOL_DB_HOST` | Hôte MySQL | `localhost` |
| `SCHOOL_DB_PORT` | Port MySQL | `3306` |
| `SCHOOL_DB_NAME` | Base de données | `school` |
| `SCHOOL_DB_USER` | Utilisateur MySQL | `root` |
| `SCHOOL_DB_PASSWORD` | Mot de passe MySQL | vide |
| `SCHOOL_ADDRESS` | Adresse affichée dans le pied de page | Kobayah, Ratoma, Conakry |
| `SCHOOL_PHONE` | Téléphone officiel | vide |
| `SCHOOL_EMAIL` | Adresse e-mail officielle | vide |
| `SCHOOL_HOURS` | Horaires d’accueil | invitation à contacter l’administration |
| `SCHOOL_FACEBOOK_URL` | Page Facebook officielle | vide |
| `SCHOOL_YOUTUBE_URL` | Chaîne YouTube officielle | vide |
| `SCHOOL_X_URL` | Compte X officiel | vide |

Exemple pour un environnement local :

```bash
export SCHOOL_DB_HOST=localhost
export SCHOOL_DB_PORT=3306
export SCHOOL_DB_NAME=school
export SCHOOL_DB_USER=school_app
export SCHOOL_DB_PASSWORD='mot-de-passe-local'
```

En production, utiliser un compte MySQL dédié avec des droits limités. Ne pas utiliser `root` et ne pas placer les secrets directement dans les fichiers du projet.

### 4. Lancer le site en local

```bash
php -S 127.0.0.1:8080
```

Puis ouvrir :

```text
http://127.0.0.1:8080
```

## Structure du projet

```text
.
├── index.php              # Page d’accueil
├── page.php               # Rendu des pages éditoriales
├── site_content.php       # Contenus et arborescence des rubriques
├── menus.php              # Navigation principale
├── en_tete.php            # En-tête partagé
├── footer.php             # Pied de page global et coordonnées
├── site_style.css         # Styles globaux et responsive
├── site_javascript.js     # Comportement des sous-menus
├── auth.php               # Sessions, utilisateur courant et CSRF
├── config.php             # Connexion PDO à MySQL
├── connexion.php          # Inscription
├── login.php              # Connexion utilisateur
├── logout.php             # Déconnexion
├── contact.php            # Formulaire de contact
├── articles.php           # Actualités
├── images.php             # Galerie photo
├── videos.php             # Galerie vidéo
├── listes.php             # Administration de l’école
├── bulletin.php           # Bulletin scolaire
├── cne.php                # Concours national d’épellation
├── school.sql             # Schéma et données de démonstration
├── images/                # Images utilisées par le site
├── videos/                # Vidéos et affiches
└── polices/               # Polices locales
```

## Gestion des contenus

Les rubriques institutionnelles sont déclarées dans `site_content.php`. Chaque entrée contient un libellé, des paragraphes et éventuellement une liste d’éléments.

`page.php` affiche automatiquement :

- les pages parentes sous forme de cartes ;
- les sous-pages avec un fil d’Ariane ;
- les boutons d’inscription et de contact quand ils sont pertinents ;
- une réponse HTTP 404 lorsqu’un slug est inconnu.

Les tarifs, calendriers et résultats ne doivent être publiés qu’après validation par l’administration.

## Authentification et sécurité

Le projet inclut actuellement :

- `password_hash()` et `password_verify()` ;
- renouvellement de l’identifiant de session après connexion ;
- cookies de session `HttpOnly` et `SameSite=Lax` ;
- jetons CSRF sur les formulaires sensibles ;
- requêtes PDO préparées ;
- échappement HTML des données dynamiques ;
- limitation simple des tentatives de connexion par session.

Limites connues avant une mise en production :

- les rôles ne constituent pas encore un système d’autorisation ;
- l’utilisateur peut encore déclarer sa fonction pendant l’inscription ;
- aucune interface d’administration n’est disponible ;
- aucune vérification d’adresse e-mail ni récupération de mot de passe ;
- la limitation des connexions doit être renforcée côté serveur ;
- les en-têtes HTTP de sécurité restent à configurer ;
- `school.sql` doit être placé hors du répertoire public ou bloqué par le serveur web.

## Vérifications

Vérifier la syntaxe de tous les fichiers PHP :

```bash
for file in *.php; do php -l "$file" || exit 1; done
```

Vérifier le JavaScript :

```bash
node --check site_javascript.js
```

Vérifier que MySQL contient les tables attendues :

```bash
mysql -u root -p -D school -e 'SHOW TABLES;'
```

Le projet ne possède pas encore de suite de tests automatisés. Les parcours essentiels à vérifier manuellement sont :

1. inscription d’un membre ;
2. connexion et déconnexion ;
3. navigation bureau et mobile ;
4. envoi d’un message Contact ;
5. affichage des galeries ;
6. affichage de la liste de l’administration.

## État actuel et prochaines étapes

Priorités recommandées :

1. finaliser le design mobile, la bannière et le pied de page ;
2. sécuriser les rôles et créer les autorisations ;
3. ajouter un tableau de bord pour les messages, membres et contenus ;
4. rendre le bulletin calculable, sauvegardable et imprimable ;
5. ajouter des migrations, des tests automatisés et une configuration de production.

## Licence

Aucune licence n’est actuellement définie. Ajouter un fichier `LICENSE` avant toute diffusion publique ou réutilisation externe.
