# Rapport : SecondHand Books

## Objectif
Plateforme web de mise en relation pour la vente de livres d’occasion (Symfony, Doctrine, Twig, Bootstrap).

## Structure
| Dossier | Rôle |
|---|---|
| src/Entity | User (vendeur), Categorie, Livre |
| src/Enum | États, libellés et couleurs des badges |
| src/Repository | Recherche et filtres combinés |
| src/Controller | Annonces, inscription, connexion |
| src/Form | Formulaires et validation |
| src/Command | Initialisation des catégories et du modérateur |
| templates | Vues Twig responsives |
| config/packages | Sécurité |

## Modèle de données
- Vendeur (1) — (N) Livre : nom, prénom, email unique, téléphone, rôles, mot de passe haché.
- Categorie (1) — (N) Livre : libellé.
- Livre : titre, état, prix, date d’impression, vendu, vendeur, catégorie.

## Rôles et sécurité
- Visiteur : consulte et filtre les annonces.
- Utilisateur : publie, gère ses annonces, voit les coordonnées des vendeurs.
- Modérateur : modifie, supprime ou marque comme vendue toute annonce.
- Mots de passe hachés, jetons CSRF, contrôle du propriétaire côté serveur.

## Choix retenus
- Le cahier des charges nomme les états de deux façons ; les libellés des badges sont utilisés : Neuf = Comme neuf (vert), Très bon état = Bon état (jaune), Usé = Abîmé (rouge).
- Un livre imprimé il y a 50 ans ou plus est « Collector », sinon « Récent ».
- Prix en dirhams (MAD).
- Un livre vendu reste visible, placé en fin de liste.

## Évolutions possibles
Photos, pagination, gestion des catégories et des comptes par le modérateur, tests automatisés.
