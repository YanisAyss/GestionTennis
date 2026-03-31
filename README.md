# 🟢 DBS4TENNIS  
**BTS Services Informatiques aux Organisations (SIO)**  
**Année 2024-2025**

---

## 1. Introduction  

### 1.1 Contexte et objectif du projet  
Ce projet s’inscrit dans le cadre du BTS SIO. Il a pour objectif de développer une application web permettant la gestion des licenciés d’un club de tennis, tout en respectant les règles de sécurité et le RGPD.

### 1.2 Parties prenantes  
- **Client :** Digital Business School  
- **Fournisseur :** Étudiants BTS SIO  
- **Utilisateurs finaux :** Administrateur, Lecteur, DPO  

---

## 2. Description du besoin  

### 2.1 Nature du projet  
Le projet consiste à créer une application web permettant :  
- La gestion des licenciés  
- La gestion des rôles utilisateurs  
- La sécurisation des accès aux données  
- La conformité au RGPD  

### 2.2 Objectifs spécifiques  
- Mettre en place un système de rôles (Administrateur, Lecteur, DPO)  
- Gérer les droits d’accès selon le rôle utilisateur  
- Assurer la traçabilité des suppressions de données  
- Sécuriser l’accès aux données sensibles  

---

## 3. Exigences techniques  

### 3.1 Contraintes  
- Langages utilisés : **PHP, MySQL, HTML, CSS**  
- Mise en place d’un système d’authentification sécurisé  
- Respect du **RGPD**  
- Contrôle des accès côté serveur  

---

## 4. Fonctionnalités principales  

### 4.1 Gestion des rôles  
Une table **ROLE** permet de gérer les profils utilisateurs :  
- Administrateur  
- Lecteur  
- DPO (Data Protection Officer)  

Un administrateur peut également avoir le rôle DPO.

---

### 4.2 Gestion des droits  
- **Lecteur :** accès en lecture seule  
- **Administrateur :** accès complet (CRUD)  
- **DPO :** accès à l’historique des données supprimées  

Les droits sont appliqués via une logique côté serveur.

---

### 4.3 Gestion des licenciés  
- Ajout de licenciés  
- Modification des informations  
- Suppression contrôlée  
- Consultation des données  

---

### 4.4 Historique (RGPD)  
Une table **HISTORIQUE** permet de conserver les données des licenciés supprimés :  
- Informations personnelles  
- Date de suppression  
- Motif de suppression  

---

### 4.5 Trigger de suppression  
Un **trigger SQL** est mis en place :  
- Copie automatique des données dans la table HISTORIQUE  
- Enregistrement de la date de suppression  
- Suppression du licencié de la table principale  

---

### 4.6 Sécurité  
- Authentification par login/mot de passe  
- Gestion des sessions  
- Contrôle des accès selon le rôle  
- Protection des données sensibles  

---

## 5. Base de données  

### 5.1 Tables principales  
- **LICENCIE** : informations des utilisateurs  
- **ROLE** : gestion des rôles  
- **HISTORIQUE** : stockage des données supprimées  

---

## 6. Délai  

### 6.1 Date de livraison  
Projet réalisé durant l’année scolaire 2024-2025.

---

## 7. Livrables  

- Modèle Conceptuel de Données (MCD)  
- Script SQL (tables ROLE et HISTORIQUE)  
- Script SQL (trigger)  
- Gestion des droits par rôle  
- Interface sécurisée  
- Documentation RGPD  

---

## 8. Accès à l’application  

### 8.1 Connexion  
L’utilisateur accède à l’application via une page de connexion sécurisée avec identifiant et mot de passe.

---

## 9. Sécurité et conformité  

Le projet respecte les principes du RGPD :  
- Conservation contrôlée des données  
- Traçabilité des suppressions  
- Accès restreint aux données sensibles (DPO)  
