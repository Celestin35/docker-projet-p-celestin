# Docker - Band Names Generator

## Table des matières

- [Docker - Band Names Generator](#docker---band-names-generator)
  - [Table des matières](#table-des-matières)
  - [Objectif](#objectif)
  - [Architecture du projet](#architecture-du-projet)
    - [Ports utilisés](#ports-utilisés)
  - [Structure du projet](#structure-du-projet)
  - [Installation et lancement](#installation-et-lancement)
    - [1. Cloner le projet](#1-cloner-le-projet)
    - [2. Créer le fichier d'environnement](#2-créer-le-fichier-denvironnement)
    - [3. Lancer le projet](#3-lancer-le-projet)
  - [Accès aux services](#accès-aux-services)
  - [Construction de l'image finale](#construction-de-limage-finale)
  - [Initialisation de la base de données](#initialisation-de-la-base-de-données)
  - [Fonctionnement de l’application](#fonctionnement-de-lapplication)
  - [Différences Dev / Production](#différences-dev--production)
  - [Conformité](#conformité)
  - [Remarques](#remarques)

## Objectif

Conteneurisation d'une application web multi-conteneurs permettant de générer automatiquement des noms de groupes à partir d'adjectifs et de noms stockés en base de données MySQL.

---

## Architecture du projet

* **web** : Application PHP générant 10 noms de groupes aléatoires
* **db** : Base de données MySQL initialisée automatiquement
* **admin** : Interface phpM>yAdmin pour gérer la BDD

### Ports utilisés

| Service    | Port hôte  | Port conteneur |
| ---------- | ---------- | -------------- |
| Web        | 8085       | 80             |
| phpMyAdmin | 8086       | 80             |
| MySQL      | non exposé | 3306           |

---

## Structure du projet

```
docker-projet-p-celestin/
├── web/
│   ├── app/
│   │   └── index.php
│   └── Dockerfile
├── db/
│   └── init/
│       └── 01_init.sql
├── .env.dist
├── docker-compose.yml
└── README.md
```

---

## Installation et lancement

### 1. Cloner le projet

```bash
git clone https://github.com/Celestin35/docker-projet-p-celestin.git
cd docker-projet-p-celestin
```

### 2. Créer le fichier d'environnement

```bash
copy .env.dist .env
```

### 3. Lancer le projet

```bash
docker compose up -d --build
```

---

## Accès aux services

* Application web : [http://localhost:8085](http://localhost:8085)
* phpMyAdmin : [http://localhost:8086](http://localhost:8086)

Identifiants phpMyAdmin :

* Serveur : db
* Utilisateur : banduser
* Mot de passe : bandpass

---

## Construction de l'image finale

Image demandée par le sujet : `bandnamesgenerator:1.0.0`

Commande :

```bash
docker build -t bandnamesgenerator:1.0.0 ./web
```

---

## Initialisation de la base de données

Le fichier `db/init/01_init.sql` est automatiquement exécuté au premier démarrage du conteneur MySQL via le dossier :

```
/docker-entrypoint-initdb.d
```

Il crée :

* la base `bandnames`
* les tables `adjectives` et `nouns`
* 10 entrées chacune contenant de vrais mots anglais

---

## Fonctionnement de l’application

À chaque rechargement de la page :

* 10 noms de groupes sont générés aléatoirement
* Format : `The {Adjective} {Noun}`

Exemples :

* The Golden Wolves
* The Silent Kings
* The Electric Tigers

---

## Différences Dev / Production

| Dev                           | Production               |
| ----------------------------- | ------------------------ |
| Variables dans .env local     | Secrets sécurisés        |
| Initialisation BDD par script | BDD externe managée      |
| Ports exposés                 | Reverse proxy / firewall |
| Build local                   | Build CI/CD              |

---

## Conformité

- Multi-conteneurs
- Script SQL auto-exécuté
- Ports respectés
- Image finale nommée correctement
- Génération dynamique

---

## Remarques

Tout d'abord, je tiens à m'excuser pour le retard de rendu. 
Pour moi le sujet était clair même si le devoir m'a pris un peu plus de temps que je n'avais prévu.

---

Auteur : Célestin Piaton B3 DEV
Projet Docker - Évaluation conteneurisation
