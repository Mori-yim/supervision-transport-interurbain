# TADPELE CAM

Plateforme de supervision du transport interurbain (ciment, carburant, materiaux) au Cameroun.

## Installation locale (WampServer / XAMPP / Laragon)

1. **Copier le projet**
   Placez le dossier `tadpele` a la racine de votre serveur web :
   - WampServer : `C:\wamp64\www\tadpele`
   - XAMPP : `C:\xampp\htdocs\tadpele`
   - Laragon : `C:\laragon\www\tadpele`

2. **Creer la base de donnees**
   Ouvrez phpMyAdmin, puis importez le fichier `sql/tadpele_cam.sql`.
   Cela cree automatiquement la base `tadpele_cam`, toutes les tables, et des
   donnees de demonstration (sites, camions, chauffeurs, utilisateurs).

3. **Verifier la configuration**
   Ouvrez `config/database.php` et adaptez si besoin :
   ```php
   define('DB_HOTE', 'localhost');
   define('DB_NOM', 'tadpele_cam');
   define('DB_UTILISATEUR', 'root');
   define('DB_MOT_DE_PASSE', '');
   ```

4. **Lancer l'application**
   Rendez-vous sur `http://localhost/tadpele/index.php?page=connexion`

## Comptes de demonstration

| Role         | Email                          | Mot de passe   |
|--------------|---------------------------------|----------------|
| Administrateur | admin@tadpele.cm              | Tadpele2026!   |
| Chef de site (Douala) | chef.bonaberi@tadpele.cm | Tadpele2026!   |
| Chef de site (Yaounde) | chef.nsam@tadpele.cm    | Tadpele2026!   |
| Partenaire (BGFI Bank) | partenaire@bgfibank.cm  | Tadpele2026!   |

## Structure du projet (architecture MVC)

```
tadpele/
├── config/             # Connexion BDD, securite, configuration generale
├── controllers/        # Logique metier (1 controleur par module)
├── models/              # Acces aux donnees (1 modele par table principale)
├── views/                # Affichage HTML, organise par module
│   └── partials/         # Composants reutilisables (sidebar, entete, pied)
├── public/
│   ├── css/style.css    # Feuille de style unique
│   └── js/               # application.js (general) + carte.js (Leaflet)
├── sql/tadpele_cam.sql  # Script de creation de la base de donnees
├── index.php             # Point d'entree unique (front controller)
└── .htaccess              # Securite Apache
```

## Fonctionnalites principales

- Authentification securisee (3 roles : admin, chef de site, partenaire)
- Controle des entrees/sorties de camions avec pesee a la bascule
- Detection automatique de surcharge et generation d'alertes
- Suivi GPS temps reel des chauffeurs (Leaflet + OpenStreetMap)
- Fiche d'identite complete des chauffeurs (permis, CNI, anciennete)
- Videosurveillance par site (apercus simules)
- Tableau de bord avec indicateurs cles
- Rapports et statistiques de tonnage
- Gestion des sites logistiques et des comptes utilisateurs (admin)
- Tracabilite complete (journal d'activite)

## Securite implementee

- Mots de passe haches avec `password_hash()` (bcrypt)
- Requetes preparees PDO partout (protection injection SQL)
- Protection CSRF sur tous les formulaires
- Echappement systematique des sorties (protection XSS)
- Sessions securisees (httponly, samesite strict)
- Deconnexion automatique apres 30 minutes d'inactivite
- Controle d'acces par role sur chaque page sensible
