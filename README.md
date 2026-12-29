# Gestion des activités parauniversitaires (SGBDR, ENSET)

Laravel + Blade, PostgreSQL, Docker. Un seul jeu de commandes pour toute l'équipe.

```
clubs-project/
├── docker/php/Dockerfile   image PHP (pdo_pgsql, composer)
├── compose.yaml            services : app (Laravel) + db (PostgreSQL)
├── .env.example            variables (copiées dans .env puis src/.env)
├── setup.sh                installation complète en une commande
└── src/                    l'application Laravel
```

## Prérequis

- Docker Desktop lancé (« Engine running »), avec l'intégration WSL activée pour Ubuntu.
- Sous Windows : travailler **dans Ubuntu (WSL)**, dans le dossier personnel (`~`), pas dans `/mnt/c`.

## Démarrage (tout le monde)

```bash
git clone <url-du-depot> clubs-project
cd clubs-project
bash setup.sh
```

Le script construit l'image, installe les dépendances, crée la base, lance les migrations et les seeders.
Ouvrir ensuite http://localhost:8000. Relancer `bash setup.sh` est sans danger.

> **Il n'y a rien à copier ni à configurer à la main.** Les fichiers `.env`, `src/.env` et `src/vendor/` ne sont
> pas dans Git : `bash setup.sh` les crée (copie de `.env.example`, installation des paquets, clé de l'application,
> base de données). Si quelqu'un ajoute une variable dans `.env.example`, la recopier dans `.env` et `src/.env`
> (ou supprimer ces deux fichiers et relancer `bash setup.sh`).



## Comptes de test (mot de passe : `password`)

| Profil | Email |
|---|---|
| ADMINISTRATEUR | admin@enset.ma |
| RESPONSABLE_VIE_ESTUDIANTINE (Samira Benali) | responsable@enset.ma |
| VICE_DIRECTEUR (Rachid El Mansouri) | vicedirecteur@enset.ma |
| SECRETAIRE_GENERALE (Khadija Berrada) | secretaire@enset.ma |
| PARRAIN (GDG on Campus ENSET) | parrain.gdg@enset.ma |
| PARRAIN (N7 GEEKS) | parrain.n7geeks@enset.ma |
| PARRAIN (AWS Cloud Club ENSET) | parrain.aws@enset.ma |
| PARRAIN (MECHATRONIQUE) | parrain.robotique@enset.ma |
| PARRAIN (ENACTUS ENSET) | parrain.theatre@enset.ma |
| PARRAIN (Club Sportif ENSET) | parrain.sport@enset.ma |
| ETUDIANT, Président GDG on Campus (Ahmed Amine Ez-Zahery) | ahmed.ezzahery@enset.ma |
| ETUDIANT, Vice-président GDG (Mohammed Bellatrach) | mohammed.bellatrach@enset.ma |
| ETUDIANT, Secrétaire / Trésorier GDG | hasna.latrach@enset.ma, youssef.aboueljihad@enset.ma |
| ETUDIANT, Président N7 GEEKS (Ayman Janati) | ayman.janati@enset.ma |
| ETUDIANT, Bureau N7 GEEKS (Anas El Haouss, Abdelbasset Bouziti, Anas Jarmouni) | anas.elhaouss@enset.ma, abdelbasset.bouziti@enset.ma, anas.jarmouni@enset.ma |
| ETUDIANT, Présidente AWS Cloud Club (Salma Chrayah) | salma.chrayah@enset.ma |
| ETUDIANT, Bureau AWS Cloud Club (Imane Hadi, Omayma Sakouti, M. Reda Jdaini) | imane.hadi@enset.ma, omayma.sakouti@enset.ma, reda.jdaini@enset.ma |
| ETUDIANT, Présidente MECHATRONIQUE (Sara Alaoui) | sara.alaoui@enset.ma |
| ETUDIANT, Président ENACTUS ENSET (Yassine Amrani) | yassine.amrani@enset.ma |
| ETUDIANT, Président Club Sportif (Othmane Kabbaj) | othmane.kabbaj@enset.ma |
| ETUDIANT, Président de l'ADE ENSET Mohammedia (Hamza Berrada) | hamza.berrada@enset.ma |
| ETUDIANT (autres membres de bureau) | omar.idrissi@enset.ma, lina.tazi@enset.ma, imane.chraibi@enset.ma, mehdi.sabri@enset.ma |

Données de démonstration (ENSET Mohammedia) : 7 organisations (ADE ENSET Mohammedia, GDG on Campus, N7 GEEKS,
AWS Cloud Club, MECHATRONIQUE, ENACTUS ENSET, Club Sportif), mandats avec bureaux, 18 salles et terrains
(Grand Amphi, Amphi 1–6, Salle 1–6, La Cour de l'École, terrains de football/volleyball/basketball) et 10 activités
couvrant tous les statuts (2 réalisées avec bilans et prix, 2 validées sur le calendrier, 1 en validation Direction,
1 validée parrain, 1 soumise, 1 refusée avec motif, 2 brouillons).

## Commandes utiles

```bash
docker compose up -d                                 # démarrer
docker compose down                                  # arrêter (les données restent)
docker compose exec app php artisan migrate:fresh --seed   # tout remettre à zéro
docker compose exec app php artisan make:controller NomController
docker compose exec app composer require vendor/paquet
docker compose exec db psql -U clubs -d clubs        # console PostgreSQL
docker compose logs -f app                           # logs
```

Base accessible depuis un client SQL (DBeaver, pgAdmin) : hôte `localhost`, port `5433`, base `clubs`,
utilisateur `clubs`, mot de passe `secret`.

## Ce qui est déjà fait

- 15 tables du MCD (migrations dans `src/database/migrations`), plus une migration de **triggers**.
- Authentification (connexion/déconnexion), pas d'inscription publique, compte désactivé = connexion refusée.
- Middleware `CheckRole` pour réserver une route à un ou plusieurs profils.
- Gestion des comptes par l'administrateur (`/admin/utilisateurs`).
- Tableau de bord simple (activités par statut, prix, notifications).

### Réserver une route à un profil

Dans `src/routes/web.php`, dans le groupe `auth` :

```php
Route::middleware(CheckRole::class.':PARRAIN')->group(function () {
    // routes visibles seulement par les parrains
});
```

## Écarts et choix à connaître (pour le rapport)

- La colonne du mot de passe s'appelle `password` (convention Laravel) et non `mot_de_passe`.
- Tables : `utilisateurs`, `etudiants`, `personnels`, `roles`, `organisations`, `mandats`, `fonctions`,
  `occupations` (association OCCUPER), `activites`, `decisions`, `salles`, `reservations`, `bilans`,
  `notifications`, `historiques`. Les clés s'appellent `id_...` ; les modèles déclarent ces noms.
- Eloquent ne gère pas les clés composites : `Occupation` sert à lire ; pour écrire, utiliser `DB::table('occupations')`.
- Statuts d'une activité : `BROUILLON`, `SOUMISE`, `VALIDEE_PARRAIN`, `VALIDEE_RESPONSABLE`, `VALIDEE`,
  `REFUSEE`, `REALISEE`, `ARCHIVEE`.

## Règles de gestion dans PostgreSQL

| Règle | Où |
|---|---|
| R1 un club a un parrain (rôle PARRAIN), l'ADE aucun, une seule ADE | CHECK + index unique partiel + trigger |
| R2 mandats sans chevauchement | contrainte `EXCLUDE` (btree_gist) |
| R3 un seul président à la fois, une fonction à la fois, dates dans le mandat | trigger sur `occupations` |
| R5/R6 seul un club propose ; le déposant est le président en exercice | trigger sur `activites` |
| R7 circuit parrain, responsable, puis vice-directeur et secrétaire générale ; refus avec motif | `UNIQUE`, `CHECK`, triggers sur `decisions` |
| R9 pas de conflit de salle, capacité suffisante | `EXCLUDE` + trigger sur `reservations` |
| R10 confirmation par VD ou SG après parrain et responsable ; activité validée = au moins une réservation confirmée | triggers |
| R11 bilan seulement pour une activité validée et terminée | trigger sur `bilans` |
| R12 historique automatique | trigger sur `activites` |
| XT héritage ETUDIANT / PERSONNEL, cohérent avec le rôle | contrainte déférée |

À savoir :
- Créer un utilisateur **et** sa ligne `etudiants`/`personnels` dans la **même transaction** (`DB::transaction`).
- Le circuit de validation avance tout seul : insérer une ligne dans `decisions` (étape, résultat, motif) met à
  jour `activites.statut`. Ne pas modifier le statut à la main pour valider.
- Pour que `historiques` sache qui a agi, le middleware `SetDbUser` (déjà dans le groupe `auth`) transmet
  l'utilisateur connecté à PostgreSQL.
- Ordre de la validation finale : parrain, responsable, **confirmation d'une salle** par le vice-directeur ou la
  secrétaire générale, puis leurs deux décisions finales.

---

## Guide pour les membres de l'équipe

### 1. Avant de commencer (une seule fois)

**Windows** : installer Docker Desktop, puis WSL (`wsl --install` dans PowerShell en administrateur) et activer
Settings > Resources > WSL Integration > Ubuntu. Tout le reste se fait **dans le terminal Ubuntu**, jamais dans PowerShell.

**Linux** : installer Docker Engine avec le plugin Compose (`docker compose version` doit fonctionner), puis :
```bash
sudo usermod -aG docker $USER    # puis se déconnecter et se reconnecter
```

**Mac** : installer Docker Desktop.

Dire à Git qui vous êtes :
```bash
git config --global user.name "Prénom Nom"
git config --global user.email "votre-email-github@exemple.com"
```

**Accès au dépôt** : accepter l'invitation GitHub reçue par email (Mohammed vous ajoute comme collaborateur).
Pour `git push`, GitHub n'accepte pas le mot de passe du compte. Il faut soit un **jeton personnel**
(GitHub > Settings > Developer settings > Personal access tokens > Tokens (classic), cocher `repo`),
à coller à la place du mot de passe, soit une clé SSH.

### 2. Récupérer et lancer le projet

Se placer dans le dossier personnel (sous Windows : dans Ubuntu, `cd ~`, **pas** dans `/mnt/c/...`) :
```bash
git clone <url-du-depot> clubs-project
cd clubs-project
bash setup.sh
```
Ouvrir http://localhost:8000 et se connecter avec un compte de test (voir le tableau plus haut).
La première installation prend plusieurs minutes.

### 3. Créer sa branche (une seule fois)

Chacun travaille sur **sa propre branche**. On ne travaille jamais directement sur `main`.
```bash
git checkout main
git pull origin main
git checkout -b prenom-nom        # exemple : sara-alaoui
git push -u origin prenom-nom
```

### 4. Le travail au quotidien

```bash
# 1. Début de séance : récupérer le travail des autres
git checkout prenom-nom
git pull origin main              # fusionne main dans votre branche
docker compose up -d
docker compose exec app php artisan migrate   # applique les nouvelles migrations des autres

# 2. Travailler, tester dans le navigateur

# 3. Enregistrer souvent (au moins à chaque fonctionnalité qui marche)
git status                        # voir ce qui a changé
git add .
git commit -m "Ajout de la liste des salles"
git push
```

Messages de commit : une phrase claire qui dit ce qui a été fait (« Ajout du formulaire de dépôt d'activité »),
pas « modif » ni « test ».

### 5. Livrer son travail

Quand une fonctionnalité marche :

1. `git pull origin main` puis vérifier que tout fonctionne encore
   (`docker compose exec app php artisan migrate:fresh --seed`, puis tester).
2. `git push`
3. Sur GitHub : **Pull Request** de `prenom-nom` vers `main` (bouton « Compare & pull request »), ou prévenir Mohammed.
4. **Mohammed relit et fusionne dans `main`.** Personne d'autre ne pousse sur `main`.
5. Après la fusion, tout le monde fait `git pull origin main` sur sa branche.

### 6. Règles pour éviter les conflits

- **Migrations** : ne jamais modifier une migration déjà poussée. Pour changer une table, créer une nouvelle migration :
  ```bash
  docker compose exec app php artisan make:migration ajoute_colonne_x_a_activites --table=activites
  ```
  Prévenir l'équipe avant de créer une table.
- **Seeders** : ne pas modifier les comptes de test existants, en ajouter de nouveaux dans un nouveau seeder.
- **`routes/web.php`** : ajouter ses routes dans un bloc commenté à son nom, à la fin du groupe `auth`,
  pour que les modifications de chacun ne se touchent pas.
- **Règles de gestion** : elles sont dans les triggers PostgreSQL. Ne pas les recoder dans les contrôleurs.
- **Ne jamais committer** `.env`, `src/.env` ni `src/vendor` (déjà ignorés). Pas de mot de passe ni de jeton dans le code.

### 7. Résoudre un conflit

Après `git pull origin main`, si Git indique « CONFLICT » :
```bash
git status                        # liste les fichiers en conflit
```
Ouvrir chaque fichier, repérer les blocs `<<<<<<<`, `=======`, `>>>>>>>`, garder la bonne version (ou les deux),
supprimer les marqueurs, puis :
```bash
git add .
git commit -m "Résolution du conflit avec main"
git push
```
En cas de doute, ne rien forcer et demander à Mohammed (surtout pas de `git push --force`).

### 8. Commandes utiles

```bash
docker compose up -d                                  # démarrer
docker compose down                                   # arrêter (les données restent)
docker compose logs -f app                            # voir les erreurs de l'application
docker compose exec app php artisan migrate:fresh --seed   # base propre avec les données de test
docker compose exec app php artisan route:list        # lister les routes
docker compose exec app php artisan make:controller NomController
docker compose exec db psql -U clubs -d clubs         # console SQL
git log --oneline --graph --all                       # historique des branches
git stash                                             # mettre de côté des modifications non terminées
```

### 9. Problèmes fréquents

| Problème | Solution |
|---|---|
| `docker : command not found` (Ubuntu/WSL) | Docker Desktop > Settings > Resources > WSL Integration > activer Ubuntu, puis rouvrir Ubuntu |
| `Cannot connect to the Docker daemon` | Lancer Docker Desktop et attendre « Engine running » |
| `permission denied` sur Docker (Linux) | `sudo usermod -aG docker $USER`, puis se reconnecter |
| Page d'erreur 500 | `docker compose logs app`, ou lire `src/storage/logs/laravel.log` |
| `relation "..." does not exist` | `docker compose exec app php artisan migrate` |
| Port 8000 ou 5433 déjà utilisé | Changer `APP_PORT` ou `DB_FORWARD_PORT` dans `.env`, puis `docker compose up -d` |
| Droits refusés sur les fichiers | Le projet doit être dans `~` sous WSL, pas dans `/mnt/c`. Éviter `sudo` pour les commandes du projet |
| `git push` demande un mot de passe | Utiliser un jeton personnel GitHub à la place du mot de passe |
| Linux : fichiers créés avec un autre propriétaire | Ajouter `UID_HOST=$(id -u)` et `GID_HOST=$(id -g)` (valeurs numériques) dans `.env` si votre id n'est pas 1000 |