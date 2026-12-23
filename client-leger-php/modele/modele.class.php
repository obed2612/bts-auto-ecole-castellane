<?php
// Modele amélioré d'Obed Mboma (23/12/2026) : charset utf8,
// ERRMODE_EXCEPTION, formules, réservation/validation des plannings,
// verifConnexion candidat puis responsable.
// Correction minimale signalée : date_et_heure_examen harmonisé dans
// le filtre et la mise à jour des examens (était date_et_heure_examen).
class Modele {
	private $unPdo ;
	//connexion via la classe PDO : PHP DATA Object

    public function __construct() {
        $serveur = "localhost";
        $bdd     = "auto_ecole_251";
        $user    = "root";
        $mdp     = "";
        try {
            $this->unPdo = new PDO(
                "mysql:host=" . $serveur . ";dbname=" . $bdd . ";charset=utf8",
                $user,
                $mdp
            );
            $this->unPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exp) {
            die("Erreur de connexion à la BDD : " . $exp->getMessage());
        }
    }
/**************** Gestion des candidats ************/

    public function insertCandidat($tab) {
        $requete = "INSERT INTO candidat (NOM, PRENOM, AGE, EMAIL, MDP, NUMERO_TELEPHONE) VALUES (:nom, :prenom, :age, :email, :mdp, :tel);";
        $donnees = array(
            ':nom' => $tab['nom'],
            ':prenom' => $tab['prenom'],
            ':age' => $tab['age'],
            ':email' => $tab['email'],
            ':mdp' => $tab['mdp'],
            ':tel' => $tab['telephone']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectAllCandidats($filtre = "") {
        if ($filtre == "") {
            $requete = "SELECT * FROM candidat;";
            $exec = $this->unPdo->prepare($requete);
            $exec->execute();
        } else {
            $requete = "SELECT * FROM candidat WHERE NOM LIKE :filtre OR PRENOM LIKE :filtre OR AGE LIKE :filtre OR EMAIL LIKE :filtre OR MDP LIKE :filtre OR NUMERO_TELEPHONE LIKE :filtre;";
            $donnees = array(":filtre" => "%" . $filtre . "%");
            $exec = $this->unPdo->prepare($requete);
            $exec->execute($donnees);
        }
        return $exec->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteCandidat($idCandidat) {
        $requete = "DELETE FROM candidat WHERE IDcandidat = :idcandidat;";
        $donnees = array(":idcandidat" => $idCandidat);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function updateCandidat($tab) {
        $requete = "UPDATE candidat SET NOM = :nom, PRENOM = :prenom, AGE = :age, EMAIL = :email, MDP = :mdp, NUMERO_TELEPHONE = :tel WHERE IDcandidat = :idcandidat;";
        $donnees = array(
            ':idcandidat' => $tab['idcandidat'],
            ':nom' => $tab['nom'],
            ':prenom' => $tab['prenom'],
            ':age' => $tab['age'],
            ':email' => $tab['email'],
            ':mdp' => $tab['mdp'],
            ':tel' => $tab['telephone']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectWhereCandidat($idCandidat) {
        $requete = "SELECT * FROM candidat WHERE IDcandidat = :idcandidat;";
        $donnees = array(":idcandidat" => $idCandidat);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
        return $exec->fetchAll();
    }

    /**************** Gestion des moniteurs ************/

    public function insertMoniteur($tab) {
        $requete = "INSERT INTO moniteur (NOM, PRENOM, EMAIL, MDP, NUMERO_TELEPHONE, Type_user, IDRESPONSABLE) VALUES (:nom, :prenom, :email, :mdp, :numero_telephone, :type_user, :idresponsable);";
        $donnees = array(
            ':nom' => $tab['nom'],
            ':prenom' => $tab['prenom'],
            ':email' => $tab['email'],
            ':mdp' => $tab['mdp'],
            ':numero_telephone' => $tab['numero_telephone'],
            ':type_user' => "MONITEUR",
            ':idresponsable' => $tab['idresponsable']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectAllMoniteurs($filtre = "") {
        if ($filtre == "") {
            $requete = "SELECT * FROM moniteur;";
            $exec = $this->unPdo->prepare($requete);
            $exec->execute();
        } else {
            $requete = "SELECT * FROM moniteur WHERE NOM LIKE :filtre OR PRENOM LIKE :filtre OR EMAIL LIKE :filtre OR NUMERO_TELEPHONE LIKE :filtre;";
            $donnees = array(":filtre" => "%" . $filtre . "%");
            $exec = $this->unPdo->prepare($requete);
            $exec->execute($donnees);
        }
        return $exec->fetchAll();
    }

    public function deleteMoniteur($idMoniteur) {
        $requete = "DELETE FROM moniteur WHERE IDmoniteur = :idmoniteur;";
        $donnees = array(":idmoniteur" => $idMoniteur);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function updateMoniteur($tab) {
        $requete = "UPDATE moniteur SET NOM = :nom, PRENOM = :prenom, EMAIL = :email, MDP = :mdp, NUMERO_TELEPHONE = :numero_telephone, IDRESPONSABLE = :idresponsable WHERE IDmoniteur = :idmoniteur;";
        $donnees = array(
            ':idmoniteur' => $tab['idmoniteur'],
            ':nom' => $tab['nom'],
            ':prenom' => $tab['prenom'],
            ':email' => $tab['email'],
            ':mdp' => $tab['mdp'],
            ':numero_telephone' => $tab['numero_telephone'],
            ':idresponsable' => $tab['idresponsable']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectWhereMoniteur($idMoniteur) {
        $requete = "SELECT * FROM moniteur WHERE IDmoniteur = :idmoniteur;";
        $donnees = array(":idmoniteur" => $idMoniteur);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
        return $exec->fetch();
    }

/**************** Gestion des véhicules ************/

    public function insertVehicule($tab) {
        $requete = "INSERT INTO vehicule (MARQUE, MODELE, IMMATRICULATION) VALUES (:marque, :modele, :immatriculation);";
        $donnees = array(
            ':marque' => $tab['marque'],
            ':modele' => $tab['modele'],
            ':immatriculation' => $tab['immatriculation']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectAllVehicules($filtre = "") {
        if ($filtre == "") {
            $requete = "SELECT * FROM vehicule;";
            $exec = $this->unPdo->prepare($requete);
            $exec->execute();
        } else {
            $requete = "SELECT * FROM vehicule WHERE MARQUE LIKE :filtre OR MODELE LIKE :filtre OR IMMATRICULATION LIKE :filtre;";
            $donnees = array(":filtre" => "%" . $filtre . "%");
            $exec = $this->unPdo->prepare($requete);
            $exec->execute($donnees);
        }
        return $exec->fetchAll();
    }

    public function deleteVehicule($idVehicule) {
        $requete = "DELETE FROM vehicule WHERE IDvehicule = :idvehicule;";
        $donnees = array(":idvehicule" => $idVehicule);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function updateVehicule($tab) {
        $requete = "UPDATE vehicule SET MARQUE = :marque, MODELE = :modele, IMMATRICULATION = :immatriculation WHERE IDvehicule = :idvehicule;";
        $donnees = array(
            ':idvehicule' => $tab['idvehicule'],
            ':marque' => $tab['marque'],
            ':modele' => $tab['modele'],
            ':immatriculation' => $tab['immatriculation']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectWhereVehicule($idVehicule) {
        $requete = "SELECT * FROM vehicule WHERE IDvehicule = :idvehicule;";
        $donnees = array(":idvehicule" => $idVehicule);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
        return $exec->fetch();
    }

/**************** Gestion des leçons ************/

    public function insertLecon($tab) {
        $requete = "INSERT INTO lecon (TYPE_DE_LECON, DESCRIPTION, TITRE) VALUES (:type_lecon, :description, :titre);";
        $donnees = array(
            ':type_lecon' => $tab['type_lecon'],
            ':description' => $tab['description'],
            ':titre' => $tab['titre']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectAllLecons($filtre = "") {
        if ($filtre == "") {
            $requete = "SELECT * FROM lecon;";
            $exec = $this->unPdo->prepare($requete);
            $exec->execute();
        } else {
            $requete = "SELECT * FROM lecon WHERE TYPE_DE_LECON LIKE :filtre OR DESCRIPTION LIKE :filtre OR TITRE LIKE :filtre;";
            $donnees = array(":filtre" => "%" . $filtre . "%");
            $exec = $this->unPdo->prepare($requete);
            $exec->execute($donnees);
        }
        return $exec->fetchAll();
    }

    public function deleteLecon($idLecon) {
        $requete = "DELETE FROM lecon WHERE IDlecon = :idlecon;";
        $donnees = array(":idlecon" => $idLecon);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function updateLecon($tab) {
        $requete = "UPDATE lecon SET TYPE_DE_LECON = :type_lecon, DESCRIPTION = :description, TITRE = :titre WHERE IDlecon = :idlecon;";
        $donnees = array(
            ':idlecon' => $tab['idlecon'],
            ':type_lecon' => $tab['type_lecon'],
            ':description' => $tab['description'],
            ':titre' => $tab['titre']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectWhereLecon($idLecon) {
        $requete = "SELECT * FROM lecon WHERE IDlecon = :idlecon;";
        $donnees = array(":idlecon" => $idLecon);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
        return $exec->fetch();
    }

    /**************** Gestion des examens ************/

    public function insertExamen($tab) {
        $requete = "INSERT INTO examen (date_et_heure_examen, vehicule, type_de_permis) VALUES (:date_et_heure_examen, :vehicule, :type_de_permis);";
        $donnees = array(
            ':date_et_heure_examen' => $tab['date_et_heure_examen'],
            ':vehicule' => $tab['idvehicule'],
            ':type_de_permis' => $tab['type_de_permis']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectAllExamens($filtre = "") {
        if ($filtre == "") {
            $requete = "SELECT * FROM examen;";
            $exec = $this->unPdo->prepare($requete);
            $exec->execute();
        } else {
            $requete = "SELECT * FROM examen WHERE date_et_heure_examen LIKE :filtre OR vehicule LIKE :filtre OR type_de_permis LIKE :filtre;";
            $donnees = array(":filtre" => "%" . $filtre . "%");
            $exec = $this->unPdo->prepare($requete);
            $exec->execute($donnees);
        }
        return $exec->fetchAll();
    }

    public function deleteExamen($idexamen) {
        $requete = "DELETE FROM examen WHERE idexamen = :idexamen;";
        $donnees = array(":idexamen" => $idexamen);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function updateExamen($tab) {
        $requete = "UPDATE examen SET date_et_heure_examen = :date_et_heure_examen, vehicule = :vehicule, type_de_permis = :type_de_permis WHERE idexamen = :idexamen;";
        $donnees = array(
            ':idexamen' => $tab['idexamen'],
            ':date_et_heure_examen' => $tab['date_et_heure_examen'],
            ':vehicule' => $tab['vehicule'],
            ':type_de_permis' => $tab['type_de_permis']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectWhereExamen($idexamen) {
        $requete = "SELECT * FROM examen WHERE idexamen = :idexamen;";
        $donnees = array(":idexamen" => $idexamen);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
        return $exec->fetch();
    }

/**************** Gestion des plannings ************/

    public function insertPlanning($tab) {
        $requete = "INSERT INTO plannings
                        (IDLECON, IDCANDIDAT, DATEHEURDEBUT, IDMONITEUR, DATEHEURFIN, ETAT)
                    VALUES
                        (:idlecon, :idcandidat, :dateheuredebut, :idmoniteur, :dateheurfin, :etat);";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([
            ':idlecon'        => $tab['idlecon'],
            ':idcandidat'     => $tab['idcandidat'] ?? null,
            ':dateheuredebut' => $tab['dateheuredebut'],
            ':idmoniteur'     => $tab['idmoniteur'],
            ':dateheurfin'    => $tab['dateheuref'],
            ':etat'           => $tab['etat'],
        ]);
    }

    public function selectAllPlannings($filtre = "") {
        if ($filtre == "") {
            $requete = "SELECT * FROM plannings;";
            $exec = $this->unPdo->prepare($requete);
            $exec->execute();
        } else {
            $requete = "SELECT * FROM plannings WHERE IDLECON LIKE :filtre OR IDCANDIDAT LIKE :filtre OR DATEHEURDEBUT LIKE :filtre OR IDMONITEUR LIKE :filtre OR ETAT LIKE :filtre;";
            $donnees = array(":filtre" => "%" . $filtre . "%");
            $exec = $this->unPdo->prepare($requete);
            $exec->execute($donnees);
        }
        return $exec->fetchAll();
    }

    public function deletePlanning($idPlanning) {
        $requete = "DELETE FROM plannings WHERE IDPLANNING = :idplanning;";
        $donnees = array(":idplanning" => $idPlanning);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function updatePlanning($tab) {
        $requete = "UPDATE plannings
                    SET IDLECON        = :idlecon,
                        IDCANDIDAT     = :idcandidat,
                        DATEHEURDEBUT  = :dateheuredebut,
                        IDMONITEUR     = :idmoniteur,
                        DATEHEURFIN    = :dateheurfin,
                        ETAT           = :etat
                    WHERE IDPLANNING = :idplanning;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([
            ':idplanning'     => $tab['idplanning'],
            ':idlecon'        => $tab['idlecon'],
            ':idcandidat'     => $tab['idcandidat'] ?? null,
            ':dateheuredebut' => $tab['dateheuredebut'],
            ':idmoniteur'     => $tab['idmoniteur'],
            ':dateheurfin'    => $tab['dateheuref'],
            ':etat'           => $tab['etat'],
        ]);
    }

    public function selectWherePlanning($idPlanning) {
        $requete = "SELECT * FROM plannings WHERE IDPLANNING = :idplanning;";
        $donnees = array(":idplanning" => $idPlanning);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
        return $exec->fetch();
    }

/**************** Gestion des responsables ************/

    public function insertResponsable($tab) {
        $requete = "INSERT INTO responsable (NOM, PRENOM, EMAIL, MDP, NUMERO_TELEPHONE) VALUES (:nom, :prenom, :email, :mdp, :tel);";
        $donnees = array(
            ':nom' => $tab['nom'],
            ':prenom' => $tab['prenom'],
            ':email' => $tab['email'],
            ':mdp' => $tab['mdp'],
            ':tel' => $tab['telephone']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectAllResponsables($filtre = "") {
        if ($filtre == "") {
            $requete = "SELECT * FROM responsable;";
            $exec = $this->unPdo->prepare($requete);
            $exec->execute();
        } else {
            $requete = "SELECT * FROM responsable WHERE NOM LIKE :filtre OR PRENOM LIKE :filtre OR EMAIL LIKE :filtre OR NUMERO_TELEPHONE LIKE :filtre;";
            $donnees = array(":filtre" => "%" . $filtre . "%");
            $exec = $this->unPdo->prepare($requete);
            $exec->execute($donnees);
        }
        return $exec->fetchAll();
    }

    public function deleteResponsable($idResponsable) {
        $requete = "DELETE FROM responsable WHERE IDresponsable = :idresponsable;";
        $donnees = array(":idresponsable" => $idResponsable);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function updateResponsable($tab) {
        $requete = "UPDATE responsable SET nom = :nom, prenom = :prenom, email = :email, mdp = :mdp, numero_telephone = :tel WHERE idresponsable = :idresponsable;";
        $donnees = array(
            ':idresponsable' => $tab['idresponsable'],
            ':nom' => $tab['nom'],
            ':prenom' => $tab['prenom'],
            ':email' => $tab['email'],
            ':mdp' => $tab['mdp'],
            ':tel' => $tab['telephone']
        );
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
    }

    public function selectWhereResponsable($idResponsable) {
        $requete = "SELECT * FROM responsable WHERE IDresponsable = :idresponsable;";
        $donnees = array(":idresponsable" => $idResponsable);
        $exec = $this->unPdo->prepare($requete);
        $exec->execute($donnees);
        return $exec->fetch();
    }


    /**************** Réservation / validation plannings ************/

    public function selectCandidatByEmail($email) {
        $requete = "SELECT * FROM candidat WHERE EMAIL = :email LIMIT 1;";
        $exec    = $this->unPdo->prepare($requete);
        $exec->execute([":email" => $email]);
        return $exec->fetch(PDO::FETCH_ASSOC);
    }

    // Créneaux libres réservables : valide, ou annule sans candidat
    // (demande refusée par le responsable -> créneau remis à disposition).
    public function selectPlanningsDisponibles() {
        $requete = "SELECT p.IDPLANNING, p.DATEHEURDEBUT, p.DATEHEURFIN, p.ETAT, p.IDLECON,
                           m.NOM AS NOM_MONITEUR, m.PRENOM AS PRENOM_MONITEUR,
                           l.TITRE AS TITRE_LECON, l.TYPE_DE_LECON
                    FROM plannings p
                    LEFT JOIN moniteur m ON p.IDMONITEUR = m.IDmoniteur
                    LEFT JOIN lecon    l ON p.IDLECON    = l.IDlecon
                    WHERE p.IDCANDIDAT IS NULL
                      AND LOWER(p.ETAT) IN ('valide', 'annule')
                      AND p.DATEHEURDEBUT >= NOW()
                    ORDER BY p.DATEHEURDEBUT ASC;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute();
        return $exec->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reserverPlanning($idplanning, $idcandidat) {
        $requete = "UPDATE plannings SET IDCANDIDAT = :idcandidat, ETAT = 'en attente'
                    WHERE IDPLANNING = :idplanning AND IDCANDIDAT IS NULL;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([':idcandidat' => $idcandidat, ':idplanning' => $idplanning]);
        return $exec->rowCount();
    }

    public function selectMesPlannings($idcandidat) {
        $requete = "SELECT p.IDPLANNING, p.DATEHEURDEBUT, p.DATEHEURFIN, p.ETAT,
                           m.NOM AS NOM_MONITEUR, m.PRENOM AS PRENOM_MONITEUR,
                           l.TITRE AS TITRE_LECON, l.TYPE_DE_LECON
                    FROM plannings p
                    LEFT JOIN moniteur m ON p.IDMONITEUR = m.IDmoniteur
                    LEFT JOIN lecon    l ON p.IDLECON    = l.IDlecon
                    WHERE p.IDCANDIDAT = :idcandidat
                    ORDER BY p.DATEHEURDEBUT ASC;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([":idcandidat" => $idcandidat]);
        return $exec->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectPlanningsEnAttente() {
        $requete = "SELECT p.IDPLANNING, p.DATEHEURDEBUT, p.DATEHEURFIN, p.ETAT, p.IDCANDIDAT,
                           c.NOM AS NOM_CANDIDAT, c.PRENOM AS PRENOM_CANDIDAT, c.EMAIL AS EMAIL_CANDIDAT,
                           m.NOM AS NOM_MONITEUR, m.PRENOM AS PRENOM_MONITEUR,
                           l.TITRE AS TITRE_LECON, l.TYPE_DE_LECON
                    FROM plannings p
                    LEFT JOIN candidat c ON p.IDCANDIDAT = c.IDcandidat
                    LEFT JOIN moniteur m ON p.IDMONITEUR = m.IDmoniteur
                    LEFT JOIN lecon    l ON p.IDLECON    = l.IDlecon
                    WHERE LOWER(p.ETAT) = 'en attente'
                    ORDER BY p.DATEHEURDEBUT ASC;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute();
        return $exec->fetchAll(PDO::FETCH_ASSOC);
    }

    public function validerPlanning($idplanning) {
        $requete = "UPDATE plannings SET ETAT = 'valide'
                    WHERE IDPLANNING = :idplanning AND LOWER(ETAT) = 'en attente';";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([':idplanning' => $idplanning]);
        return $exec->rowCount();
    }

    public function refuserPlanning($idplanning) {
        $requete = "UPDATE plannings SET ETAT = 'annule', IDCANDIDAT = NULL
                    WHERE IDPLANNING = :idplanning AND LOWER(ETAT) = 'en attente';";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([':idplanning' => $idplanning]);
        return $exec->rowCount();
    }

    /**************** Gestion des formules ************/

    public function insertFormule($tab) {
        $requete = "INSERT INTO formule (nom, description, prix, label, recommande) VALUES (:nom, :description, :prix, :label, :recommande);";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([':nom'=>$tab['nom'],':description'=>$tab['description'],':prix'=>$tab['prix'],':label'=>$tab['label'],':recommande'=>isset($tab['recommande']) ? 1 : 0]);
    }

    public function selectAllFormules($filtre = "") {
        if ($filtre == "") {
            $exec = $this->unPdo->prepare("SELECT * FROM formule ORDER BY prix ASC;");
            $exec->execute();
        } else {
            $exec = $this->unPdo->prepare("SELECT * FROM formule WHERE nom LIKE :filtre OR description LIKE :filtre OR label LIKE :filtre ORDER BY prix ASC;");
            $exec->execute([':filtre' => "%".$filtre."%"]);
        }
        return $exec->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteFormule($numFormule) {
        $exec = $this->unPdo->prepare("DELETE FROM formule WHERE num_formule = :num_formule;");
        $exec->execute([':num_formule' => $numFormule]);
    }

    public function updateFormule($tab) {
        $requete = "UPDATE formule SET nom = :nom, description = :description, prix = :prix, label = :label, recommande = :recommande WHERE num_formule = :num_formule;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([':num_formule'=>$tab['num_formule'],':nom'=>$tab['nom'],':description'=>$tab['description'],':prix'=>$tab['prix'],':label'=>$tab['label'],':recommande'=>isset($tab['recommande']) ? 1 : 0]);
    }

    public function selectWhereFormule($numFormule) {
        $exec = $this->unPdo->prepare("SELECT * FROM formule WHERE num_formule = :num_formule;");
        $exec->execute([':num_formule' => $numFormule]);
        return $exec->fetch(PDO::FETCH_ASSOC);
    }

    /* ══════════════════════════════════════════════════════════════
       CONNEXION
    ══════════════════════════════════════════════════════════════ */

    public function verifConnexion($email, $mdp) {
        // 1. Candidat
        $requete = "SELECT *, 'Candidat' AS role, NOM AS nom, PRENOM AS prenom,
                        EMAIL AS email, 'Candidat' AS TYPE_USER
                    FROM candidat WHERE EMAIL = :email AND MDP = :mdp LIMIT 1;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([":email" => $email, ":mdp" => $mdp]);
        $user = $exec->fetch(PDO::FETCH_ASSOC);
        if ($user) return $user;

        // 2. Responsable
        $requete = "SELECT *, 'admin' AS role, NOM AS nom, PRENOM AS prenom,
                        EMAIL AS email, COALESCE(Type_User, 'admin') AS TYPE_USER
                    FROM responsable WHERE EMAIL = :email AND MDP = :mdp LIMIT 1;";
        $exec = $this->unPdo->prepare($requete);
        $exec->execute([":email" => $email, ":mdp" => $mdp]);
        return $exec->fetch(PDO::FETCH_ASSOC);
    }
}
?>
