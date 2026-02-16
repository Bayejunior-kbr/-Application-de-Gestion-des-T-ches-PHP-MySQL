# 📝 Application de Gestion des Tâches – PHP / MySQL

## 🎁 Mini-Projet PHP / MySQL  
**CADEAU DE NOËL – FIN D’ANNÉE**

**Encadrante :** Mme Aicha DIAGNE  
📞 77 766 72 27  
📧 aichajdiagne@gmail.com  

---

## 📌 Description du projet

Cette application web est une **plateforme de gestion des tâches** développée en **PHP et MySQL (PDO)**.  
Elle permet à des utilisateurs de gérer leurs tâches personnelles avec un **système d’authentification sécurisé** et une **gestion des rôles** :

- 👑 **Administrateur**
- 👤 **Utilisateur simple**

---

## 🎯 Objectifs pédagogiques

- Maîtriser PHP procédural avec PDO  
- Utiliser MySQL pour la persistance des données  
- Gérer les sessions et l’authentification  
- Implémenter un système de rôles  
- Structurer une application web simple mais complète  

---

## 👥 Types d’utilisateurs

### 👑 Administrateur
- Ajouter, modifier et supprimer des utilisateurs
- Attribuer les rôles (admin / user)
- Voir **toutes les tâches**
- Supprimer n’importe quelle tâche
- Accéder au **tableau de bord (statistiques)**

### 👤 Utilisateur simple
- Ajouter, modifier et supprimer **ses propres tâches**
- Marquer une tâche comme terminée
- Voir uniquement ses tâches
- ❌ Aucun accès à la gestion des utilisateurs

---

## ✅ Fonctionnalités obligatoires

### 🔐 1. Authentification
- Page de connexion
- Vérification email + mot de passe
- Mot de passe sécurisé avec `sha1()`
- Gestion des sessions PHP
- Déconnexion sécurisée

### 👥 2. Gestion des utilisateurs (Admin uniquement)
- Ajouter un utilisateur
- Modifier un utilisateur
- Supprimer un utilisateur
- Attribuer un rôle (admin / user)

### 📝 3. Gestion des tâches
- Ajouter une tâche
- Modifier une tâche
- Supprimer une tâche
- Marquer une tâche comme terminée
- Lister les tâches

🔎 **Règles importantes :**
- Un utilisateur simple voit uniquement ses tâches
- L’administrateur voit toutes les tâches

---

## ⭐ Fonctionnalités bonus implémentées

- 🔍 Recherche de tâches
- 🏷️ Filtrage par statut (en cours / terminée)
- 📊 Tableau de bord administrateur avec statistiques :
  - Nombre d’utilisateurs
  - Nombre total de tâches
  - Nombre de tâches terminées

---

## 🛠️ Technologies utilisées

- **PHP** (PDO)
- **MySQL**
- **HTML5**
- **CSS3**
- **Bootstrap 5**
- **JavaScript (animations simples)**

---

## 📂 Structure du projet

