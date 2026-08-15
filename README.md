# Produits du Terroir - Guide de démarrage

## Comment ouvrir la page dans un navigateur

### Prérequis
- PHP installé sur votre ordinateur
- Un navigateur web (Chrome, Firefox, Edge, etc.)

---

## Méthode 1 : Utiliser PHP directement (Recommandée)

### Étape 1 : Ouvrir le terminal dans VS Code
- Appuyez sur **Ctrl + `** (backtick, touche sous Échap)
- Ou allez à **Terminal > New Terminal**

### Étape 2 : Naviguer jusqu'au dossier
```powershell
cd c:\xampp2\htdocs\my_project\pfe
```

### Étape 3 : Lancer le serveur PHP
```powershell
php -S 127.0.0.1:8000
```

Vous devriez voir :
```
Development Server (http://127.0.0.1:8000) started
Press Ctrl-C to quit.
```

### Étape 4 : Ouvrir le navigateur
Allez à cette URL :
```
http://127.0.0.1:8000/page d'acceuil.php
```

---

## Méthode 2 : Utiliser Apache (XAMPP)

### Étape 1 : Démarrer Apache
- Ouvrez **XAMPP Control Panel**
- Cliquez sur **Start** pour Apache
- Attendez que la lumière devienne **verte**

### Étape 2 : Ouvrir le navigateur
Allez à cette URL :
```
http://localhost/my_project/pfe/page d'acceuil.php
```

---

## ⚠️ Points importants

- **Ne fermez pas le terminal PHP** tant que vous travaillez
- Les fichiers ont des **espaces** dans leurs noms (ex: `page d'acceuil.php`)
- L'URL encode les espaces en `%20`, mais vous pouvez taper directement l'espace dans la barre d'adresse

---

## 🔧 Dépannage

### Erreur : ERR_CONNECTION_REFUSED
→ Le serveur n'est pas actif. Vérifiez que le terminal affiche "Development Server started"

### Erreur : 404 Not Found
→ Il y a peut-être 2 serveurs qui tournent. Tuez les anciens processus :
```powershell
taskkill /PID [ID] /F
```

### Le serveur ne démarre pas
→ Essayez un autre port (8080 au lieu de 8000) :
```powershell
php -S 127.0.0.1:8080
```

---

## 📁 Structure du projet

```
pfe/
├── page d'acceuil.php      (Page d'accueil)
├── Nos produits.php        (Catalogue des produits)
├── panier.php              (Panier d'achat)
├── connexion.php           (Page de connexion)
├── inscription.php         (Page d'inscription)
├── contact.php             (Page de contact)
├── faq.php                 (FAQ)
├── paiement.php            (Paiement)
├── deconnexion.php         (Déconnexion)
├── script.js               (JavaScript)
├── style.css               (Style général)
├── panier.css              (Style panier)
└── ...autres fichiers
```

---

**Besoin d'aide ?** Consultez ce fichier pour retrouver les instructions ! 🚀
