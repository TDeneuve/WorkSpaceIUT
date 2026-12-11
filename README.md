WorkSpace IUT

INSTALLATION

Placer le dossier workspace_iut dans le repertoire web du serveur local (XAMPP, WAMP, MAMP, Laragon).

Demarrer Apache et MariaDB (configure par defaut sur le port 3307).

Importer le fichier database.sql dans phpMyAdmin (cree la base workspace_iut, les tables et le jeu de donnees).

Si necessaire, adapter les parametres de connexion (port 3306 ou 3307, identifiants) dans config/Database.php.

Si le dossier vendor/ est absent, executer "composer install" a la racine du projet.

Ouvrir http://localhost/workspace_iut/public/ dans le navigateur.

COMPTES DE TEST

Mot de passe pour tous les comptes : password123

alice@iut.fr : 5 reservations (2 passees, 3 a venir)

zoe@iut.fr   : aucune reservation

xss@iut.fr   : son nom contient une balise , il s'affiche en texte brut, ce qui montre que htmlspecialchars() fonctionne

La base contient 6 espaces (de 1 a 50 places, de 6 a 50 EUR/h) et 8 reservations.
Les dates sont calculees a partir du jour de l'import.

FONCTIONNEMENT

Catalogue (accueil) : les espaces s'affichent en cartes. Deux curseurs (capacite minimale et budget horaire max) filtrent les cartes en direct, sans recharger la page.

Inscription / connexion : mot de passe hashe avec password_hash(), verifie avec password_verify(). Il faut etre connecte pour reserver.

Reserver : on choisit un espace, une date, une duree de 1 a 8 h et des options.
Le devis se met a jour a chaque changement :
total TTC = tarif horaire x duree + ecran (5 EUR) + cafe (3 EUR par heure)
Des que l'espace et la date sont choisis, un fetch indique si le creneau est "Disponible" ou "Deja reserve".
Le formulaire est verifie en JS (champs remplis, date future) puis reverifie en PHP. Le prix est recalcule cote serveur, et le modele refuse une deuxieme reservation du meme espace a la meme date.

Pour tester : Salle Agile a J+2 = Deja reserve, Salle Agile a J+3 = Disponible.

Mes reservations : liste des reservations de l'utilisateur connecte.
Le bouton Annuler supprime la reservation en Ajax et retire la ligne du tableau.
Le serveur verifie que la reservation appartient bien a l'utilisateur.

Bonus : bouton mode sombre dans la barre du haut, le choix est garde dans le localStorage.

ORGANISATION DU CODE

public/index.php    point d'entree unique : autoload, session, routage (?c=...&a=...)
app/controllers/    UserController, EspaceController, ReservationController
app/models/         User, Espace, Reservation (requetes preparees PDO)
app/views/          espace/, reservation/, user/ et layout/ (en-tete et pied de page)
config/Database.php connexion PDO (MariaDB port 3307)
public/scripts.js   filtres, devis, Ajax, annulation, mode sombre

Endpoints Ajax (reponses JSON) :

GET  index.php?c=Reservation&a=verifierDisponibilite&espace_id=3&date_reservation=AAAA-MM-JJ

POST index.php?c=Reservation&a=annuler avec le corps {"id": 1}
