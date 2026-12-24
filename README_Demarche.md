# CivLink -- Module Gestion des Démarches Administratives

## 1. Présentation du module

Le module **Gestion des Démarches Administratives** fait partie du
projet CivLink, une plateforme web destinée à faciliter l'accès des
citoyens aux services administratifs.

Il permet aux citoyens de consulter les différentes démarches
administratives, de rechercher les informations nécessaires et de
connaître les documents à fournir pour effectuer chaque procédure.

Il permet également aux administrateurs de gérer les démarches et leurs
documents requis à travers une interface Back Office.

## 2. Entités gérées

Ce module repose sur deux entités liées :

### 2.1. Demarche

Représente une procédure administrative proposée aux citoyens.

Principaux attributs : - `idDemarche` : Identifiant de la démarche. -
`idAdministration` : Administration associée. - `titre` : Nom de la
démarche. - `description` : Description détaillée. - `categorie` :
Catégorie administrative. - `delai` : Délai de traitement. - `etapes` :
Étapes à suivre. - `actif` : État de disponibilité de la démarche.

### 2.2. DocumentRequis

Représente les documents nécessaires à la réalisation d'une démarche
administrative.

Principaux attributs : - Identifiant du document. - Identifiant de la
démarche associée. - `nom` : Nom du document. - `description` :
Description du document. - Fichier PDF associé. - `actif` : État du
document.

**Relation entre les entités :**

Une démarche peut être associée à plusieurs documents requis (relation
One-to-Many).

## 3. Fonctionnalités principales

### 3.1. Front Office -- Espace citoyen

Le Front Office permet aux citoyens de :

-   Consulter la liste des démarches administratives actives.
-   Rechercher une démarche par titre ou mot-clé.
-   Filtrer les démarches par catégorie.
-   Consulter les détails d'une démarche.
-   Consulter les délais et les coûts lorsqu'ils sont disponibles.
-   Visualiser les étapes de réalisation.
-   Consulter la liste des documents requis.
-   Consulter les descriptions et les fichiers PDF associés aux
    documents.

### 3.2. Back Office -- Espace administrateur

Le Back Office permet aux administrateurs de réaliser les opérations
CRUD sur les deux entités.

**Gestion des démarches :** - Ajouter une nouvelle démarche. - Consulter
les démarches existantes. - Modifier les informations d'une démarche. -
Supprimer une démarche. - Gérer son état d'activation.

**Gestion des documents requis :** - Ajouter un document à une
démarche. - Consulter les documents associés. - Modifier les
informations d'un document. - Supprimer un document. - Gérer les
fichiers PDF associés. - Activer ou désactiver un document.

## 4. Architecture technique

Le module utilise une architecture MVC (Model -- View -- Controller).

  Composant    Responsabilité
  ------------ --------------------------------------------------------------
  Model        Gestion des données et interactions avec la base de données.
  View         Affichage des interfaces Front Office et Back Office.
  Controller   Gestion des requêtes, traitements et opérations CRUD.

Technologies utilisées :

-   **PHP** : logique serveur et traitement des données.
-   **MySQL** : gestion de la base de données.
-   **HTML5** : structure des pages.
-   **CSS3** : mise en forme et design.
-   **JavaScript** : validation et interactions côté client.
-   **XAMPP Lite** : environnement de développement local.

## 5. Sécurité et validation

Le module intègre plusieurs mécanismes de sécurité :

-   Vérification des autorisations administrateur.
-   Gestion des sessions utilisateur.
-   Validation des données côté serveur avec PHP.
-   Validation des formulaires côté client avec JavaScript.
-   Utilisation de requêtes préparées pour limiter les risques
    d'injection SQL.
-   Vérification des identifiants avant les opérations de modification
    et de suppression.
-   Contrôle des fichiers PDF envoyés.
-   Gestion des erreurs et des données invalides.

## 6. Installation et configuration

### Prérequis

-   XAMPP Lite ou un environnement PHP équivalent.
-   PHP.
-   MySQL.
-   Navigateur web.

### Étape 1 : Récupération du projet

Placer le projet dans le répertoire :

`C:\xampp_lite_8_5\www\Demarche\`

### Étape 2 : Configuration de la base de données

1.  Démarrer Apache et MySQL.
2.  Ouvrir phpMyAdmin.
3.  Créer la base de données `civlink_auth`.
4.  Importer les fichiers SQL dans l'ordre suivant :
    -   `database_administrations.sql`
    -   `database_demarches.sql`

### Étape 3 : Configuration de la connexion

Vérifier les paramètres de connexion à la base de données dans les
fichiers de configuration PHP du projet.

### Étape 4 : Lancement

Accéder au projet depuis le navigateur :

`http://localhost/Demarche/`

## 7. Structure du module

Organisation générale du projet :

``` text
Demarche/
│
├── Controllers/
│   ├── Controller.php
│   └── DemarchesController.php
│
├── Models/
│   ├── Demarche.php
│   └── DocumentRequis.php
│
├── Views/
│   ├── FrontOffice/
│   │   └── assets/
│   │
│   └── BackOffice/
│       └── assets/
│
├── database_administrations.sql
├── database_demarches.sql
└── README.md
```

*Remarque : adapter les noms et les chemins des fichiers à
l'arborescence réelle du projet.*

## 8. Objectif final

L'objectif de ce module est de centraliser les informations relatives
aux démarches administratives, de simplifier leur consultation par les
citoyens et de faciliter leur gestion par les administrateurs.

Il contribue ainsi à rendre les services administratifs plus
accessibles, organisés et transparents.

------------------------------------------------------------------------

**Projet :** CivLink\
**Module :** Gestion des Démarches Administratives\
**Entités :** Demarche et DocumentRequis\
**Architecture :** MVC\
**Développement :** PHP / MySQL / JavaScript
