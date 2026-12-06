# Site TechSolutions : documentation d'utilisation

## 1. Installation

1. Copier le dossier `techsolutions` dans le dossier web du serveur (MAMP : `/Applications/MAMP/htdocs`).
2. Démarrer Apache et MySQL (MAMP : bouton Start).
3. Dans phpMyAdmin, créer la base `techsolutions` (interclassement `utf8mb4_general_ci`).
4. Onglet Importer : exécuter `sql/techsolutions.sql` (comptes du personnel), puis `sql/ajouts.sql` (actualités et messages).
5. Vérifier les réglages de connexion dans `inc/bdd.php` (MAMP : port 8889, root / root ; XAMPP : root, mot de passe vide).
6. Ouvrir le site : `http://localhost:8888/techsolutions/`.

## 2. Les pages publiques

| Page | Rôle |
|---|---|
| Accueil | présente l'entreprise et ses services |
| Nos services | les prestations et les formules, avec les tarifs HT et TTC calculés |
| Actualités | les articles publiés par l'administrateur, du plus récent au plus ancien |
| L'entreprise | l'histoire de l'entreprise et l'équipe, lue dans la base |
| Contact | les coordonnées et un formulaire pour poser une question ou demander un devis |
| Espace salariés | le formulaire de connexion |

## 3. L'espace salarié

1. Cliquer sur « Espace salariés », saisir son identifiant et son mot de passe.
2. « Mon espace » affiche le nom, le service et le rôle.
3. « Mes informations » permet de corriger son prénom, son nom et de changer son mot de passe (droit de rectification du RGPD).
4. « Se déconnecter » ferme la session.

Comptes de test : `mdurand` / `Admin2026` (administrateur), les autres comptes / `Salarie2026`.

## 4. L'espace administrateur

Visible seulement quand on est connecté avec un compte administrateur.

- **Gérer les utilisateurs** : liste des comptes, ajout d'un compte (le mot de passe est rangé sous forme d'empreinte), suppression.
- **Gérer les actualités** : publier une actualité (la date est ajoutée automatiquement), la modifier, la supprimer.
- **Messages reçus** : les messages envoyés par le formulaire de contact, avec la possibilité de les supprimer.

## 5. Sécurité et RGPD

- Aucun mot de passe n'est stocké en clair : la base ne contient que des empreintes (`password_hash`).
- Toutes les requêtes qui utilisent une valeur tapée par un visiteur sont des requêtes préparées (protection contre l'injection SQL).
- Chaque page réservée vérifie elle-même la session et le rôle (`inc/verif-connecte.php`, `inc/verif-admin.php`).
- Les messages du formulaire de contact sont affichés avec `htmlspecialchars`, pour qu'un visiteur ne puisse pas injecter de code dans la page de l'administrateur.
- Un salarié peut consulter et corriger ses données ; la suppression d'un compte se fait par l'administrateur.
- Les données du formulaire de contact servent uniquement à répondre et peuvent être supprimées par l'administrateur.

## 6. Organisation des fichiers

| Dossier ou fichier | Contenu |
|---|---|
| `inc/` | les morceaux communs : menu, bas de page, coordonnées, connexion à la base, vérifications |
| `css/style.css` | la mise en forme |
| `sql/` | les scripts de la base |
| `*.php` à la racine | les pages du site |
