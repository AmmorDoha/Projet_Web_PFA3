# 📦 Application Web de Gestion de Stock

##  Description du projet

Ce projet consiste en le développement d’une **application web de gestion de stock** destinée à optimiser la gestion des produits, fournisseurs, clients, commandes et ventes au sein d’une entreprise de grande distribution.

Réalisée dans le cadre d’un **Projet de Fin d’Année (PFA)** en **3ᵉ année d’Ingénierie Informatique et Réseaux**, cette application a été conçue pour répondre à des besoins réels observés durant un stage professionnel au sein de **Marjane Holding**.

L’objectif principal est de proposer une solution **simple, sécurisée et intuitive**, permettant :

* un suivi en temps réel des stocks,
* une meilleure organisation des données,
* une automatisation partielle des processus,
* et une amélioration de la prise de décision grâce aux tableaux de bord et rapports.

---

##  Objectifs du projet

* Centraliser la gestion des stocks
* Réduire les erreurs humaines liées à la saisie manuelle
* Améliorer la visibilité sur les produits et les mouvements de stock
* Faciliter la gestion des ventes via un module de caisse
* Sécuriser l’accès aux données par une gestion des sessions et des rôles

---

## ⚙️ Fonctionnalités principales

### 🔐 Authentification & Sécurité

* Gestion des sessions
* Accès sécurisé par rôles (Administrateur, Client)

### 📦 Gestion des produits

* Ajouter / modifier / supprimer des produits
* Gestion des catégories
* Suivi des quantités en stock

### 👥 Gestion des clients

* Ajout, modification et suppression des clients
* Recherche par nom ou téléphone

### 🚚 Gestion des fournisseurs

* Gestion complète des fournisseurs
* Association fournisseurs ↔ produits

### 🛒 Gestion des commandes & approvisionnements

* Création et suivi des commandes
* Gestion des réapprovisionnements

### 💰 Module caisse

* Interface de vente intuitive
* Ajout de produits au ticket
* Calcul automatique du total
* Gestion des paiements

---

## 🧱 Architecture & Conception

* Méthode de conception : **MERISE**
* Modélisation des données : **MCD**
* Diagrammes : cas d’utilisation, classes
* Architecture web **client / serveur**

---

## 🛠️ Technologies utilisées

### 🔹 Frontend

* HTML5
* <img width="92" height="128" alt="image" src="https://github.com/user-attachments/assets/bf98528a-f1e3-4fda-bea1-9ff232a90ea8" />

* CSS3
* <img width="99" height="137" alt="image" src="https://github.com/user-attachments/assets/7632b955-66ba-488b-b579-502d03d8d4f1" />

* JavaScript
* <img width="104" height="103" alt="image" src="https://github.com/user-attachments/assets/a9248a92-62f3-4d96-b3b2-f80147f2df35" />

* Bootstrap

### 🔹 Backend

* PHP 7.4
* <img width="134" height="70" alt="image" src="https://github.com/user-attachments/assets/8432f5c0-9125-4c70-bc1d-826d676e8c1c" />


### 🔹 Base de données

* MySQL
<img width="116" height="121" alt="image" src="https://github.com/user-attachments/assets/de263d62-3b44-4b41-9651-80c63e9116cb" />

### 🔹 Outils

* Visual Studio Code
* <img width="92" height="92" alt="image" src="https://github.com/user-attachments/assets/4106b968-d0fd-4491-9693-dd7e5b89ecda" />

* Laragon
* <img width="93" height="69" alt="image" src="https://github.com/user-attachments/assets/f41fc9fc-6c60-47d0-a75c-936f6f8142b9" />

* HeidiSQL
* <img width="106" height="83" alt="image" src="https://github.com/user-attachments/assets/2090b561-d909-4993-8619-59073502f5a4" />


---

##  Installation & Exécution

1. Cloner le projet :

```bash
git clone https://github.com/votre-username/gestion-stock.git
```

2. Lancer **Laragon**

3. Copier le projet dans le dossier :

```
www/
```

4. Importer la base de données MySQL via **HeidiSQL**

5. Configurer la connexion à la base de données dans le fichier de configuration PHP

6. Accéder à l’application via :

```
http://localhost/gestion-stock
```

---

## 🖼️ Captures d’écran

<img width="605" height="347" alt="image" src="https://github.com/user-attachments/assets/d3408c18-b6be-4a8f-8f9f-71fc59651f95" />

MCD (modèle conceptuel de données) : 
Les modèles conceptuels de données (MCD) sont un outil de modélisation de données qui permet de décrire de manière structurée et précise les données d'un système. Ils sont utilisés pour représenter les différentes données qui seront manipulées par l'application, ainsi que les relations qui existent entre ces données.


<img width="817" height="970" alt="image" src="https://github.com/user-attachments/assets/ee6a0407-bb95-4b42-9287-a378d3e3986b" />

Relations
•	Client et Commande :

o	Un Client peut passer plusieurs Commandes .

•	Commande et Produit :

o	Une Commande peut contenir plusieurs Produits, et un Produit peut être dans plusieurs Commandes .

•	Produit et Approvisionnement :

o	Un Produit peut apparaître dans plusieurs Approvisionnements, et un Approvisionnement peut contenir plusieurs Produits .

•	Fournisseur et Approvisionnement :

o	Un Fournisseur peut faire plusieurs Approvisionnements .

•	Administrateur :

o	L'Administrateur gère toutes les entités, ce qui peut être représenté par des méthodes ou des fonctions pour créer, lire, mettre à jour et supprimer des objets de chaque classe.


## Page d’accueil
<img width="715" height="408" alt="image" src="https://github.com/user-attachments/assets/dbfd9b62-991e-42c5-ac1c-307188dbabb9" />

La page d'accueil de notre application de gestion de stock présente les principales fonctionnalités de l'application et offre un accès rapide aux différentes pages de l'application grâce à un menu de navigation. Nous avons mis en avant les fonctionnalités de gestion des produits, des fournisseurs et des clients, ainsi que la gestion des commandes et des approvisionnements. Un lien vers l'interface de gestion de la caisse est également disponible. Nous espérons que cette page d'accueil sera agréable et intuitive pour nos utilisateurs.

## Menu
<img width="295" height="718" alt="image" src="https://github.com/user-attachments/assets/06c3052b-484d-43e1-b44d-52e6f549944c" />

Le menu de navigation latéral de notre application de gestion de stock est situé sur la gauche de la page et permet d'accéder rapidement aux différentes fonctionnalités de l'application. Nous avons mis en place un onglet "Dashboard" qui présente un aperçu général de l'application et de ses principales fonctionnalités. Nous avons également créé des onglets pour chaque groupe de données : clients, fournisseurs, produits et catégories. Enfin, un onglet "Caisse" permet d'accéder à l'interface de gestion de la caisse. Nous espérons que ce menu de navigation latéral sera pratique et facile à utiliser pour nos utilisateurs.

## Page de Client
<img width="725" height="355" alt="image" src="https://github.com/user-attachments/assets/63917465-6dbc-4b9e-a737-6ab67b33f2a9" />

<img width="725" height="349" alt="image" src="https://github.com/user-attachments/assets/d1a9e03a-ff3f-485c-b585-07d19b58653e" />

La page "Clients" de notre application de gestion de stock permet de gérer l'ensemble des informations concernant les clients de l'entreprise. Vous pouvez ajouter, modifier ou supprimer des clients en saisissant leur nom, leur numéro de téléphone, leur adresse email et leur adresse. Vous pouvez également afficher la liste de tous les clients enregistrés et faire une recherche par nom ou par numéro de téléphone.


## Page de fournisseur

<img width="725" height="357" alt="image" src="https://github.com/user-attachments/assets/8abb49e3-ab2f-4f62-9b66-e68171a772ee" />

<img width="725" height="346" alt="image" src="https://github.com/user-attachments/assets/92f46ea7-2977-4b0f-8797-20593deaeb09" />

La page "Fournisseurs" de notre application de gestion de stock permet de gérer l'ensemble des informations concernant les fournisseurs de l'entreprise. Vous pouvez ajouter, modifier ou supprimer des fournisseurs en saisissant leur nom, leur numéro de téléphone, leur adresse email et leur adresse.


## Page de produits

<img width="725" height="333" alt="image" src="https://github.com/user-attachments/assets/3c0a837c-bcf6-48f3-9ba5-1a8c1a0ae82e" />

<img width="725" height="353" alt="image" src="https://github.com/user-attachments/assets/2dfc72a3-244f-41ed-a6a1-4394a88b307c" />

<img width="725" height="355" alt="image" src="https://github.com/user-attachments/assets/141f8a64-02a1-4a3f-ae7b-362b74ecaf9e" />

La page "Produits" de notre application de gestion de stock permet de gérer l'ensemble des informations concernant les produits en stock. Vous pouvez ajouter, modifier ou supprimer des produits en saisissant leur référence, leur libellé, leur prix unitaire, leur quantité initiale en stock, leur prix d'achat et leur prix de vente. Vous pouvez également attribuer chaque produit à une catégorie existante ou en créer une nouvelle. Vous pouvez afficher la liste de tous les produits enregistrés et faire une recherche par référence, libellé ou catégorie. Cette page est essentielle pour suivre et gérer les stocks de l'entreprise.




## Page des categories

<img width="725" height="352" alt="image" src="https://github.com/user-attachments/assets/469c601e-5ad6-4bf2-ac53-0e2e37719358" />

<img width="725" height="337" alt="image" src="https://github.com/user-attachments/assets/f12f0eb5-5cce-403a-a980-8f7a76c64c32" />

La page "Catégories" de notre application de gestion de stock permet de gérer l'ensemble des catégories de produits en stock. Vous pouvez ajouter, modifier ou supprimer des catégories en saisissant leur libellé. Vous pouvez afficher la liste de toutes les catégories enregistrées et faire une recherche par libellé. Les catégories permettent de regrouper les produits de manière logique et de faciliter la gestion des stocks de l'entreprise. Vous pouvez attribuer chaque produit à une catégorie existante ou en créer une nouvelle dans cette page.

## Pages de Caisse

<img width="725" height="350" alt="image" src="https://github.com/user-attachments/assets/d9231649-d1a7-47d9-8d0b-eb2b5a4c52d6" />

<img width="725" height="619" alt="image" src="https://github.com/user-attachments/assets/5f18c842-0c57-4a24-9e20-8e1b5ea003a5" />

<img width="725" height="627" alt="image" src="https://github.com/user-attachments/assets/3a0ac0fd-0870-4261-bb93-b0d65d3d6262" />

La page "Caisse" de notre application de gestion de stock est dédiée à la gestion des transactions de vente. Elle est accessible à partir du menu de navigation et affiche une interface claire et intuitive pour le caissier. Vous pouvez sélectionner une catégorie de produits à partir de la liste proposée ou effectuer une recherche par libellé de produit. En sélectionnant un produit, vous pouvez saisir sa quantité et l'ajouter au ticket de vente. L'interface affiche en temps réel le détail du ticket et le montant total de la transaction. Vous pouvez valider la vente en saisissant le mode de paiement et en imprimant le ticket de caisse. La page "Caisse" est une fonctionnalité essentielle de notre application de gestion de stock, qui permet de faciliter les opérations de vente et de suivre en temps réel les mouvements de stock.





## Page des commandes

<img width="725" height="341" alt="image" src="https://github.com/user-attachments/assets/4c6f59b2-bf43-43c4-98eb-93997d2b3dac" />

## Page d’approvisiennement

<img width="725" height="338" alt="image" src="https://github.com/user-attachments/assets/cb34e492-86c9-4f94-8115-dbd34f4fae58" />

<img width="725" height="342" alt="image" src="https://github.com/user-attachments/assets/c9c7f93a-f731-435c-8fc0-2289f478affe" />


## Conclusion générale


En conclusion, nous avons réussi à développer une application de gestion de stock qui répond aux besoins de notre entreprise. Nous avons mis en oeuvre les étapes de l'analyse et de la conception de l'application, en utilisant la méthode MERISE pour décrire les fonctionnalités et les données de l'application. Nous avons également choisi les langages et outils adéquats pour mettre en oeuvre l'application de manière efficace et fiable. La page d'accueil, le menu de navigation et les différentes pages dédiées à la gestion des produits, des fournisseurs, des clients et de la caisse sont toutes accessibles et intuitives pour l'utilisateur. Nous avons également pris en charge la gestion des sessions pour garantir la sécurité de l'application. Nous sommes satisfaits du résultat final et nous espérons que cette application sera un outil précieux pour la gestion du stock de notre entreprise Marjane. 


```


---

##  Réalisé par

* **Ammor Doha**
  Étudiante en 3ᵉ année d’Ingénierie Informatique et Réseaux

---

## 🏢 Contexte académique & professionnel

* Projet de Fin d’Année – Année universitaire **2023 / 2024**
* Réalisé au sein de **Marjane Holding**
* Encadrant professionnel : *Talbi Omar*
* Encadrant pédagogique : *Choukar Khawla*
* Jury : *Chadily Saad Yaser*

---

## ! Remarques

Ce projet peut être enrichi par :

* une version mobile / responsive avancée,
* des alertes intelligentes de réapprovisionnement,
* des tableaux de bord analytiques,
* une intégration cloud.

---

