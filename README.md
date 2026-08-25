# 🏧 GAB Ecobank — Supervision intelligente des guichets automatiques

Application web de **supervision du parc de GAB (ATM)** d'Ecobank Niger : suivi de l'état de santé des automates en temps réel grâce à l'**analyse automatique de leurs E-journaux**, et localisation des guichets les plus proches pour le client.

> Projet mené de façon autonome, pas à pas : modèle → vues → contrôleurs → carte interactive.

---

## ✅ Ce qui est déjà réalisé

### 🧠 Le cœur métier : `verifierStatut()`
Le GAB sait **dire tout seul s'il est malade**, en croisant trois sources :

| Vérification | Méthode | Verdict |
|---|---|---|
| 🌐 Connectivité réseau | Ping de l'adresse IP de l'automate | *Hors Service — problème de connectivité* |
| 💰 Niveau de cash | Lecture du dernier compteur `REMAINING` du E-journal (lecture inversée pour ne parser que l'état actuel) | *Hors Service — cash insuffisant* |
| 💳 Lecteur de carte | Analyse séquentielle du journal : toute `CARD INSERTED` sans lecture (`ATR RECEIVED` / `CARD INITIALISE`) derrière = lecteur défaillant | *Hors Service — lecteur carte en panne* |

✔️ Chaque règle a été **validée par tests unitaires CLI** dans les cas « tout va bien » ET « panne simulée » (journaux modifiés exprès).

### 📐 Modèle orienté objet
- Classe `GAB` complète : encapsulation, getters/setters **avec validation métier** (IP valide, latitude/longitude cohérentes, champs obligatoires)
- `calculerDistance()` : formule de **Haversine** — distance réelle à vol d'oiseau entre deux automates

### 🗄️ Base de données
- MySQL / MariaDB (`ecobank_base`) : table `gabs` avec contraintes `UNIQUE` (IP, n° dossier ATM), statut `ENUM`, horodatage automatique
- Jeu de données de test : 6 GAB géolocalisés à **Niamey** 🇳🇪

### 🖼️ Vues
- **Écran administrateur** : tableau de bord des automates + formulaire modal d'ajout (JS/CSS faits main)
- **Écran client type GAB** : bannière publicitaire + section « GAB proches »

---

## 🔧 En cours de développement

- Méthodes d'accès aux données : lister tous les GAB, calculer les **5 plus proches d'un automate donné**
- Contrôleurs : traitement du formulaire d'ajout, administration dynamique branchée sur la BDD

## 🗺️ Feuille de route

- [ ] Administration CRUD dynamique (liste réelle depuis la BDD)
- [ ] Carte interactive **Leaflet/OpenStreetMap** : position des 5 GAB les plus proches + distance + repère de quartier
- [ ] Supervision des cassettes billets (définition métier en attente côté expert)
- [ ] Authentification administrateur
- [ ] Alertes automatiques (GAB hors service, cassette basse)

---

## 🛠️ Stack technique

| Couche | Techno |
|---|---|
| Langage | PHP 8.2 |
| Architecture | MVC fait main (models / views / controllers) |
| Base de données | MySQL/MariaDB via **PDO** (requêtes préparées) |
| Serveur local | XAMPP (Apache) |
| Cartographie (à venir) | Leaflet + OpenStreetMap |

## 📂 Structure du projet

```
PROJET-ECOBANK/
├── config/       → connexion PDO à la base
├── models/       → logique métier (classe GAB, validation, analyse des journaux)
├── views/        → écrans admin & client
├── controllers/  → (à venir) point d'entrée des requêtes
├── utils/        → fonctions utilitaires de validation
└── index.php     → front controller (à venir)
```

## ⚙️ Lancer le projet localement

1. Installer [XAMPP](https://www.apachefriends.org/) et démarrer **Apache** + **MySQL**
2. Importer la base `ecobank_base` via phpMyAdmin
3. Placer le projet dans `htdocs/` puis ouvrir `http://localhost/PROJET-ECOBANK/`

## 🔒 Confidentialité

Les **E-journaux ATM réels** utilisés pour les tests sont volontairement **exclus du dépôt** (`.gitignore`) : ils contiennent des données bancaires sensibles.

## 📄 Licence

**Tous droits réservés** © 2026 Nana Kadidjatou Iro — voir [LICENSE](LICENSE).
Ce dépôt sert à présenter l'avancement du projet ; la consultation publique n'autorise aucune réutilisation du code.
