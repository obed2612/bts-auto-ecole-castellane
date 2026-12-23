package Modele;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.sql.Statement;
import java.util.ArrayList;

import Controleur.Candidat;
import Controleur.Examen;
import Controleur.Formule;
import Controleur.Lecon;
import Controleur.Moniteur;
import Controleur.Plannings;
import Controleur.Responsable;
import Controleur.VCandidat;
import Controleur.Vehicule;

public class Modele {

    private static Connexion uneConnexion = new Connexion("localhost", "auto_ecole_251", "root", "");

    // =====================================================================
    // REQUETE SUR LES VIEWS
    // =====================================================================

    public static ArrayList<VCandidat> selectAllVCandidats() {
        String requete = "select * from listeCandidats;";
        ArrayList<VCandidat> lesVCandidats = new ArrayList<VCandidat>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                VCandidat unVCandidat = new VCandidat(
                        lesResultats.getString("Nom"),
                        lesResultats.getString("Prenom"),
                        lesResultats.getInt("age"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
                lesVCandidats.add(unVCandidat);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesVCandidats;
    }

    public static Connection getUneConnexion() {
        uneConnexion.seConnecter();
        return uneConnexion.getMaConnexion();
    }


    // =====================================================================
    // GESTION DES CANDIDATS
    // =====================================================================

    public static void insertCandidat(Candidat unCandidat) {
        String requete = "insert into Candidat values (null,'"
                + unCandidat.getNom() + "','"
                + unCandidat.getPrenom() + "','"
                + unCandidat.getAge() + "','"
                + unCandidat.getEmail() + "','"
                + unCandidat.getMdp() + "','"
                + unCandidat.getType_User() + "','"
                + unCandidat.getNumero_Telephone() + "');";
        executerRequete(requete);
    }

    public static void deleteCandidat(int IdCandidat) {
        String requete = "delete from candidat where IdCandidat = " + IdCandidat + ";";
        executerRequete(requete);
    }

    public static void updateCandidat(Candidat unCandidat) {
        String requete = "update candidat set nom = '" + unCandidat.getNom()
                + "', prenom = '" + unCandidat.getPrenom()
                + "', Age = '" + unCandidat.getAge()
                + "', Email = '" + unCandidat.getEmail()
                + "', Mdp = '" + unCandidat.getMdp()
                + "', Type_User = '" + unCandidat.getType_User()
                + "', Numero_Telephone = '" + unCandidat.getNumero_Telephone()
                + "' where idcandidat = " + unCandidat.getIdCandidat() + ";";
        executerRequete(requete);
    }

    public static Candidat selectWhereCandidat(int IdCandidat) {
        String requete = "select * from Candidat where IdCandidat = " + IdCandidat + ";";
        Candidat unCandidat = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unCandidat = new Candidat(
                        lesResultats.getInt("IdCandidat"),
                        lesResultats.getString("Nom"),
                        lesResultats.getString("Prenom"),
                        lesResultats.getInt("Age"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unCandidat;
    }

    public static ArrayList<Candidat> selectAllCandidats() {
        String requete = "select * from candidat;";
        ArrayList<Candidat> lesCandidats = new ArrayList<Candidat>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Candidat unCandidat = new Candidat(
                        lesResultats.getInt("idCandidat"),
                        lesResultats.getString("Nom"),
                        lesResultats.getString("Prenom"),
                        lesResultats.getInt("Age"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
                lesCandidats.add(unCandidat);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesCandidats;
    }

    /** Filtre libre sur toutes les colonnes (champ texte unique) */
    public static ArrayList<Candidat> selectLikeCandidats(String filtre) {
        String requete = "select * from candidat where Nom like '%" + filtre + "%' or "
                + "Prenom like '%" + filtre + "%' or "
                + "Age like '%" + filtre + "%' or "
                + "Email like '%" + filtre + "%' or "
                + "Type_User like '%" + filtre + "%';";
        ArrayList<Candidat> lesCandidats = new ArrayList<Candidat>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Candidat unCandidat = new Candidat(
                        lesResultats.getInt("idCandidat"),
                        lesResultats.getString("Nom"),
                        lesResultats.getString("Prenom"),
                        lesResultats.getInt("Age"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
                lesCandidats.add(unCandidat);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesCandidats;
    }

    /**
     * NOUVEAU — Filtre candidats sur UNE colonne précise (pour le JComboBox 2 types)
     * colonne acceptée : "Nom" ou "Type_User"
     */
    public static ArrayList<Candidat> selectLikeCandidatsByColonne(String colonne, String valeur) {
        // Sécurité : on n'accepte que les colonnes autorisées
        if (!colonne.equals("Nom") && !colonne.equals("Type_User")) {
            return new ArrayList<>();
        }
        String requete = "select * from candidat where " + colonne + " like '%" + valeur + "%';";
        ArrayList<Candidat> lesCandidats = new ArrayList<Candidat>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Candidat unCandidat = new Candidat(
                        lesResultats.getInt("idCandidat"),
                        lesResultats.getString("Nom"),
                        lesResultats.getString("Prenom"),
                        lesResultats.getInt("Age"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
                lesCandidats.add(unCandidat);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesCandidats;
    }


    // =====================================================================
    // GESTION DES PLANNINGS
    // =====================================================================

    public static void insertPlanning(Plannings p) {
        Connexion connexion = new Connexion("localhost", "auto_ecole_251", "root", "");
        connexion.seConnecter();
        if (!p.getEtat().matches("annule|valide|en attente")) {
            p.setEtat("en attente");
        }
        String sql = "INSERT INTO plannings (IDLECON, IDCANDIDAT, DATEHEURDEBUT, DATEHEURFIN, IDMONITEUR, ETAT) "
                   + "VALUES (?, ?, ?, ?, ?, ?)";
        try {
            Connection conn = connexion.getMaConnexion();
            if (conn != null) {
                try (PreparedStatement pst = conn.prepareStatement(sql)) {
                    pst.setInt(1, p.getIdLecon());
                    pst.setInt(2, p.getIdCandidat());
                    pst.setString(3, p.getDATEHEURDEBUT());
                    pst.setString(4, p.getDATEHEURFIN());
                    pst.setInt(5, p.getIdMoniteur());
                    pst.setString(6, p.getEtat());
                    pst.executeUpdate();
                    System.out.println("Planning inséré avec succès !");
                }
            } else {
                System.out.println("Connexion non établie !");
            }
        } catch (SQLException e) {
            e.printStackTrace();
        } finally {
            connexion.seDeConnecter();
        }
    }

    public static void deletePlanning(int idPlannings) {
        String requete = "delete from Plannings where idPlannings = " + idPlannings + ";";
        executerRequete(requete);
    }

    public static void updatePlanning(Plannings unPlannings) {
        String requete = "update Plannings set IdLecon = '" + unPlannings.getIdLecon()
                + "', IdCandidat = '" + unPlannings.getIdCandidat()
                + "', Dateheurdebut = '" + unPlannings.getDATEHEURDEBUT()
                + "', IdMoniteur = '" + unPlannings.getIdMoniteur()
                + "', Dateheurfin = '" + unPlannings.getDATEHEURFIN()
                + "', Etat = '" + unPlannings.getEtat()
                + "' where IdPlanning = " + unPlannings.getIdPlannings() + ";";
        executerRequete(requete);
    }

    public static Plannings selectPlanning(int IdPlannings) {
        String requete = "select * from Plannings where idPlanning = " + IdPlannings + ";";
        Plannings unPlannings = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unPlannings = new Plannings(
                        lesResultats.getInt("idPlanning"),
                        lesResultats.getInt("IdLecon"),
                        lesResultats.getInt("IdCandidat"),
                        lesResultats.getString("Dateheurdebut"),
                        lesResultats.getInt("IdMoniteur"),
                        lesResultats.getString("Dateheurfin"),
                        lesResultats.getString("Etat")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unPlannings;
    }

    public static ArrayList<Plannings> selectAllPlannings() {
        String requete = "select * from Plannings;";
        ArrayList<Plannings> lesPlannings = new ArrayList<Plannings>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Plannings unPlannings = new Plannings(
                        lesResultats.getInt("idPlanning"),
                        lesResultats.getInt("IdLecon"),
                        lesResultats.getInt("IdCandidat"),
                        lesResultats.getString("Dateheurdebut"),
                        lesResultats.getInt("IdMoniteur"),
                        lesResultats.getString("Dateheurfin"),
                        lesResultats.getString("Etat")
                );
                System.out.println(unPlannings.getEtat());
                lesPlannings.add(unPlannings);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesPlannings;
    }

    /** Filtre libre planning (CORRIGE : ajout du mot-clé LIKE manquant) */
    public static ArrayList<Plannings> selectLikePlanning(String filtre) {
        String requete = "select * from Plannings where Dateheurdebut like '%" + filtre + "%' or "
                + "Dateheurfin like '%" + filtre + "%';";
        ArrayList<Plannings> lesPlannings = new ArrayList<Plannings>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Plannings unPlannings = new Plannings(
                        lesResultats.getInt("idPlanning"),
                        lesResultats.getInt("IdLecon"),
                        lesResultats.getInt("IdCandidat"),
                        lesResultats.getString("Dateheurdebut"),
                        lesResultats.getInt("IdMoniteur"),
                        lesResultats.getString("Dateheurfin"),
                        lesResultats.getString("Etat")
                );
                lesPlannings.add(unPlannings);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesPlannings;
    }


    // =====================================================================
    // GESTION DES LECONS
    // =====================================================================

    public static void insertLecon(Lecon uneLecon) {
        String requete = "insert into Lecon values (null, '"
                + uneLecon.getTYPE_DE_LECON() + "','"
                + uneLecon.getDescription() + "','"
                + uneLecon.getTitre() + "');";
        executerRequete(requete);
    }

    public static void deleteLecon(int idLecon) {
        String requete = "delete from Lecon where idLecon = " + idLecon + ";";
        executerRequete(requete);
    }

    public static void updateLecon(Lecon uneLecon) {
        String requete = "update Lecon set TYPE_DE_LECON = '" + uneLecon.getTYPE_DE_LECON()
                + "', Description = '" + uneLecon.getDescription()
                + "', Titre = '" + uneLecon.getTitre()
                + "' where IdLecon = " + uneLecon.getIdLecon() + ";";
        executerRequete(requete);
    }

    public static Lecon selectLecon(int IdLecon) {
        String requete = "select * from Lecon where idLecon = " + IdLecon + ";";
        Lecon uneLecon = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                uneLecon = new Lecon(
                        lesResultats.getInt("idLecon"),
                        lesResultats.getString("Type_De_Lecon"),
                        lesResultats.getString("Description"),
                        lesResultats.getString("Titre")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return uneLecon;
    }

    public static ArrayList<Lecon> selectAllLecon() {
        String requete = "select * from Lecon;";
        ArrayList<Lecon> lesLecons = new ArrayList<Lecon>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Lecon uneLecon = new Lecon(
                        lesResultats.getInt("idLecon"),
                        lesResultats.getString("Type_De_Lecon"),
                        lesResultats.getString("Description"),
                        lesResultats.getString("Titre")
                );
                lesLecons.add(uneLecon);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesLecons;
    }

    /** Filtre libre lecon (CORRIGE : ajout du mot-clé LIKE manquant sur Titre) */
    public static ArrayList<Lecon> selectLikeLecon(String filtre) {
        String requete = "select * from Lecon where Type_De_Lecon like '%" + filtre + "%' or "
                + "Titre like '%" + filtre + "%';";
        ArrayList<Lecon> lesLecons = new ArrayList<Lecon>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Lecon uneLecon = new Lecon(
                        lesResultats.getInt("idLecon"),
                        lesResultats.getString("Type_De_Lecon"),
                        lesResultats.getString("Description"),
                        lesResultats.getString("Titre")
                );
                lesLecons.add(uneLecon);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesLecons;
    }


    // =====================================================================
    // GESTION DES VEHICULES
    // =====================================================================

    public static void insertVehicule(Vehicule unVehicule) {
        String requete = "insert into Vehicule values (null,'"
                + unVehicule.getMarque() + "','"
                + unVehicule.getModele() + "','"
                + unVehicule.getImmatriculation() + "');";
        executerRequete(requete);
    }

    public static void deleteVehicule(int idVehicule) {
        String requete = "delete from Vehicule where idVehicule = " + idVehicule + ";";
        executerRequete(requete);
    }

    public static void updateVehicule(Vehicule unVehicule) {
        String requete = "update Vehicule set Marque = '" + unVehicule.getMarque()
                + "', Modele = '" + unVehicule.getModele()
                + "', IMMATRICULATION = '" + unVehicule.getImmatriculation()
                + "' where IdVehicule = " + unVehicule.getIdVehicule() + ";";
        executerRequete(requete);
    }

    public static Vehicule selectWhereVehicule(int IdVehicule) {
        // CORRIGE : idVehiclue → idVehicule
        String requete = "select * from Vehicule where idVehicule = " + IdVehicule + ";";
        Vehicule unVehicule = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unVehicule = new Vehicule(
                        lesResultats.getInt("idVehicule"),
                        lesResultats.getString("Marque"),
                        lesResultats.getString("Modele"),
                        lesResultats.getString("Immatriculation")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unVehicule;
    }

    public static ArrayList<Vehicule> selectAllVehicule() {
        String requete = "select * from vehicule;";
        ArrayList<Vehicule> lesVehicules = new ArrayList<Vehicule>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Vehicule unVehicule = new Vehicule(
                        lesResultats.getInt("idVehicule"),
                        lesResultats.getString("Marque"),
                        lesResultats.getString("Modele"),
                        lesResultats.getString("Immatriculation")
                );
                lesVehicules.add(unVehicule);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesVehicules;
    }

    /** Filtre libre véhicule (CORRIGE : ajout du mot-clé LIKE manquant sur Modele) */
    public static ArrayList<Vehicule> selectLikeVehicule(String filtre) {
        String requete = "select * from Vehicule where Marque like '%" + filtre + "%' or "
                + "Modele like '%" + filtre + "%';";
        ArrayList<Vehicule> lesVehicules = new ArrayList<Vehicule>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Vehicule unVehicule = new Vehicule(
                        lesResultats.getInt("idVehicule"),
                        lesResultats.getString("Marque"),
                        lesResultats.getString("Modele"),
                        lesResultats.getString("Immatriculation")
                );
                lesVehicules.add(unVehicule);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesVehicules;
    }

    /**
     * NOUVEAU — Filtre véhicule sur UNE colonne précise (pour le JComboBox 2 types)
     * colonne acceptée : "Marque" ou "Immatriculation"
     */
    public static ArrayList<Vehicule> selectLikeVehiculeByColonne(String colonne, String valeur) {
        if (!colonne.equals("Marque") && !colonne.equals("Immatriculation")) {
            return new ArrayList<>();
        }
        String requete = "select * from Vehicule where " + colonne + " like '%" + valeur + "%';";
        ArrayList<Vehicule> lesVehicules = new ArrayList<Vehicule>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Vehicule unVehicule = new Vehicule(
                        lesResultats.getInt("idVehicule"),
                        lesResultats.getString("Marque"),
                        lesResultats.getString("Modele"),
                        lesResultats.getString("Immatriculation")
                );
                lesVehicules.add(unVehicule);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesVehicules;
    }


    // =====================================================================
    // GESTION DES RESPONSABLES
    // =====================================================================

    public static void insertResponsable(Responsable unResponsable) {
        Connexion connexion = new Connexion("localhost", "auto_ecole_251", "root", "");
        connexion.seConnecter();
        String sql = "INSERT INTO Responsable (nom, prenom, email, mdp, Type_user, NUMERO_TELEPHONE) "
                   + "VALUES (?, ?, ?, ?, ?, ?)";
        try {
            Connection conn = connexion.getMaConnexion();
            if (conn != null) {
                try (PreparedStatement pst = conn.prepareStatement(sql)) {
                    pst.setString(1, unResponsable.getNom());
                    pst.setString(2, unResponsable.getPrenom());
                    pst.setString(3, unResponsable.getEmail());
                    pst.setString(4, unResponsable.getMdp());
                    pst.setString(5, unResponsable.getType_User());
                    pst.setString(6, unResponsable.getNumero_Telephone());
                    pst.executeUpdate();
                    System.out.println("Insertion du responsable réussie !");
                }
            } else {
                System.out.println("Connexion non établie !");
            }
        } catch (SQLException e) {
            System.out.println("Erreur d'exécution de la requête : " + e.getMessage());
            e.printStackTrace();
        } finally {
            connexion.seDeConnecter();
        }
    }

    public static void deleteResponsable(int idResponsable) {
        String requete = "delete from Responsable where idResponsable = " + idResponsable + ";";
        executerRequete(requete);
    }

    public static void updateResponsable(Responsable unResponsable) {
        String requete = "update Responsable set nom = '" + unResponsable.getNom()
                + "', prenom = '" + unResponsable.getPrenom()
                + "', Email = '" + unResponsable.getEmail()
                + "', Mdp = '" + unResponsable.getMdp()
                + "', Type_User = '" + unResponsable.getType_User()
                + "', Numero_Telephone = '" + unResponsable.getNumero_Telephone()
                + "' where IdResponsable = " + unResponsable.getIdResponsable() + ";";
        executerRequete(requete);
    }

    public static Responsable selectWhereResponsable(int IdResponsable) {
        String requete = "select * from Responsable where idResponsable = " + IdResponsable + ";";
        Responsable unResponsable = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unResponsable = new Responsable(
                        lesResultats.getInt("idResponsable"),
                        lesResultats.getString("nom"),
                        lesResultats.getString("prenom"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unResponsable;
    }

    public static Responsable selectWhereResponsable(String email, String mdp) {
        String requete = "select * from Responsable where email = '" + email + "' and mdp = '" + mdp + "';";
        Responsable unResponsable = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unResponsable = new Responsable(
                        lesResultats.getInt("idResponsable"),
                        lesResultats.getString("nom"),
                        lesResultats.getString("prenom"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unResponsable;
    }

    public static ArrayList<Responsable> selectAllResponsables() {
        String requete = "select * from Responsable;";
        ArrayList<Responsable> lesResponsables = new ArrayList<Responsable>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Responsable unResponsable = new Responsable(
                        lesResultats.getInt("idresponsable"),
                        lesResultats.getString("nom"),
                        lesResultats.getString("prenom"),
                        lesResultats.getString("email"),
                        lesResultats.getString("mdp"),
                        lesResultats.getString("Type_user"),
                        lesResultats.getString("NUMERO_TELEPHONE")
                );
                lesResponsables.add(unResponsable);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesResponsables;
    }

    public static ArrayList<Responsable> selectLikeResponsables(String filtre) {
        String requete = "select * from Responsable where nom like '%" + filtre + "%' or "
                + "prenom like '%" + filtre + "%' or "
                + "Email like '%" + filtre + "%' or "
                + "Type_User like '%" + filtre + "%';";
        ArrayList<Responsable> lesResponsables = new ArrayList<Responsable>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Responsable unResponsable = new Responsable(
                        lesResultats.getInt("idResponsable"),
                        lesResultats.getString("nom"),
                        lesResultats.getString("prenom"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
                lesResponsables.add(unResponsable);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesResponsables;
    }


    // =====================================================================
    // GESTION DES FORMULES
    // =====================================================================

    public static void insertFormule(Formule uneFormule) {
        String requete = "insert into Formule values (null, '" + uneFormule.getDescription() + "');";
        executerRequete(requete);
    }

    public static void deleteFormule(int Num_Formule) {
        String requete = "delete from Formule where Num_Formule = " + Num_Formule + ";";
        executerRequete(requete);
    }

    public static void updateFormule(Formule uneFormule) {
        String requete = "update Formule set Description = '" + uneFormule.getDescription()
                + "' where Num_Formule = " + uneFormule.getNum_formule() + ";";
        executerRequete(requete);
    }

    public static Formule selectWhereFormule(int Num_Formule) {
        String requete = "select * from formule where Num_Formule = " + Num_Formule + ";";
        Formule uneFormule = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                uneFormule = new Formule(
                        lesResultats.getInt("Num_Formule"),
                        lesResultats.getString("Description")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return uneFormule;
    }

    public static ArrayList<Formule> selectAllFormules() {
        String requete = "select * from Formule;";
        ArrayList<Formule> lesFormules = new ArrayList<Formule>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Formule unFormule = new Formule(
                        lesResultats.getInt("Num_Formule"),
                        lesResultats.getString("Description")
                );
                lesFormules.add(unFormule);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesFormules;
    }

    /** CORRIGE : table "description" → "Formule" */
    public static ArrayList<Formule> selectLikeFormules(String filtre) {
        String requete = "select * from Formule where Description like '%" + filtre + "%';";
        ArrayList<Formule> lesFormules = new ArrayList<Formule>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Formule uneFormule = new Formule(
                        lesResultats.getInt("Num_Formule"),
                        lesResultats.getString("Description")
                );
                lesFormules.add(uneFormule);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesFormules;
    }


    // =====================================================================
    // GESTION DES EXAMENS
    // =====================================================================

    public static void insertExamen(Examen unExamen) {
        String requete = "insert into Examen values (null, '"
                + unExamen.getDATE_ET_HEURE_D_EXAMEN() + "','"
                + unExamen.getVehicule() + "','"
                + unExamen.getType_De_Permis() + "');";
        executerRequete(requete);
    }

    /** CORRIGE : table "Responsable" → "Examen" */
    public static void deleteExamen(int idExamen) {
        String requete = "delete from Examen where idExamen = " + idExamen + ";";
        executerRequete(requete);
    }

    public static void updateExamen(Examen unExamen) {
        String requete = "update Examen set DATE_ET_HEURE_D_EXAMEN = '" + unExamen.getDATE_ET_HEURE_D_EXAMEN()
                + "', Vehicule = '" + unExamen.getVehicule()
                + "', TYPE_DE_PERMIS = '" + unExamen.getType_De_Permis()
                + "' where IdExamen = " + unExamen.getIdExamen() + ";";
        executerRequete(requete);
    }

    public static Examen selectWhereExamen(int IdExamen) {
        String requete = "select * from Examen where idExamen = " + IdExamen + ";";
        Examen unExamen = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unExamen = new Examen(
                        lesResultats.getInt("idExamen"),
                        lesResultats.getString("DATE_ET_HEURE_D_EXAMEN"),
                        lesResultats.getString("Vehicule"),
                        lesResultats.getString("TYPE_DE_PERMIS")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unExamen;
    }

    public static ArrayList<Examen> selectAllExamens() {
        String requete = "select * from Examen;";
        ArrayList<Examen> lesExamens = new ArrayList<Examen>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Examen unExamen = new Examen(
                        lesResultats.getInt("idExamen"),
                        lesResultats.getString("DATE_ET_HEURE_D_EXAMEN"),
                        lesResultats.getString("Vehicule"),
                        lesResultats.getString("TYPE_DE_PERMIS")
                );
                lesExamens.add(unExamen);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesExamens;
    }

    /** Filtre libre examen existant (inchangé, déjà correct) */
    public static ArrayList<Examen> selectLikeExamens(String filtre) {
        String requete = "select * from Examen where Vehicule like '%" + filtre + "%' or "
                + "TYPE_DE_PERMIS like '%" + filtre + "%';";
        ArrayList<Examen> lesExamens = new ArrayList<Examen>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Examen unExamen = new Examen(
                        lesResultats.getInt("idExamen"),
                        lesResultats.getString("DATE_ET_HEURE_D_EXAMEN"),
                        lesResultats.getString("Vehicule"),
                        lesResultats.getString("TYPE_DE_PERMIS")
                );
                lesExamens.add(unExamen);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesExamens;
    }

    /**
     * NOUVEAU — Filtre examen sur UNE colonne précise (pour le JComboBox 2 types)
     * colonne acceptée : "Vehicule" ou "TYPE_DE_PERMIS"
     */
    public static ArrayList<Examen> selectLikeExamensByColonne(String colonne, String valeur) {
        if (!colonne.equals("Vehicule") && !colonne.equals("TYPE_DE_PERMIS")) {
            return new ArrayList<>();
        }
        String requete = "select * from Examen where " + colonne + " like '%" + valeur + "%';";
        ArrayList<Examen> lesExamens = new ArrayList<Examen>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Examen unExamen = new Examen(
                        lesResultats.getInt("idExamen"),
                        lesResultats.getString("DATE_ET_HEURE_D_EXAMEN"),
                        lesResultats.getString("Vehicule"),
                        lesResultats.getString("TYPE_DE_PERMIS")
                );
                lesExamens.add(unExamen);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesExamens;
    }


    // =====================================================================
    // GESTION DES MONITEURS
    // =====================================================================

    public static void insertMoniteur(Moniteur unMoniteur) {
        String requete = "insert into Moniteur (Nom, Prenom, Email, Mdp, Type_User, Numero_Telephone) values ('"
                + unMoniteur.getNOm() + "', '"
                + unMoniteur.getPrenOm() + "', '"
                + unMoniteur.getEmail() + "', '"
                + unMoniteur.getMdp() + "', '"
                + unMoniteur.getType_User() + "', '"
                + unMoniteur.getNUMERO_TELEPHONE() + "');";
        executerRequete(requete);
    }

    public static void deleteMoniteur(int idMoniteur) {
        String requete = "delete from Moniteur where idMoniteur = " + idMoniteur + ";";
        executerRequete(requete);
    }

    public static void updateMoniteur(Moniteur unMoniteur) {
        String requete = "update Moniteur set nom = '" + unMoniteur.getNOm()
                + "', prenom = '" + unMoniteur.getPrenOm()
                + "', Email = '" + unMoniteur.getEmail()
                + "', Mdp = '" + unMoniteur.getMdp()
                + "', Type_User = '" + unMoniteur.getType_User()
                + "', Numero_Telephone = '" + unMoniteur.getNUMERO_TELEPHONE()
                + "' where IdMoniteur = " + unMoniteur.getIdMoniteur() + ";";
        executerRequete(requete);
    }

    public static Moniteur selectWhereMoniteur(int IdMoniteur) {
        String requete = "select * from Moniteur where idMoniteur = " + IdMoniteur + ";";
        Moniteur unMoniteur = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unMoniteur = new Moniteur(
                        lesResultats.getInt("idMoniteur"),
                        lesResultats.getString("nom"),
                        lesResultats.getString("prenom"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone"),
                        lesResultats.getInt("IdResponsable")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unMoniteur;
    }

    public static Moniteur selectWhereMoniteur(String email, String mdp) {
        String requete = "select * from Moniteur where email = '" + email + "' and mdp = '" + mdp + "';";
        Moniteur unMoniteur = null;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            if (lesResultats.next()) {
                unMoniteur = new Moniteur(
                        lesResultats.getInt("idMoniteur"),
                        lesResultats.getString("nom"),
                        lesResultats.getString("prenom"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone"),
                        lesResultats.getInt("IdResponsable")
                );
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return unMoniteur;
    }

    public static ArrayList<Moniteur> selectAllMoniteurs() {
        String requete = "select * from Moniteur;";
        ArrayList<Moniteur> lesMoniteurs = new ArrayList<Moniteur>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Moniteur unMoniteur = new Moniteur(
                        lesResultats.getInt("idMoniteur"),
                        lesResultats.getString("Nom"),
                        lesResultats.getString("Prenom"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone"),
                        lesResultats.getInt("IdResponsable")
                );
                lesMoniteurs.add(unMoniteur);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesMoniteurs;
    }

    public static ArrayList<Moniteur> selectLikeMoniteurs(String filtre) {
        String requete = "select * from Moniteur where nom like '%" + filtre + "%' or "
                + "prenom like '%" + filtre + "%' or "
                + "Email like '%" + filtre + "%' or "
                + "Type_User like '%" + filtre + "%';";
        ArrayList<Moniteur> lesMoniteurs = new ArrayList<Moniteur>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                Moniteur unMoniteur = new Moniteur(
                        lesResultats.getInt("idMoniteur"),
                        lesResultats.getString("nom"),
                        lesResultats.getString("prenom"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Mdp"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone"),
                        lesResultats.getInt("IdResponsable")
                );
                lesMoniteurs.add(unMoniteur);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesMoniteurs;
    }

    /**
     * NOUVEAU — Filtre stats (PanelStats) sur UNE colonne précise (pour le JComboBox 2 types)
     * Basé sur la vue listeCandidats
     * colonne acceptée : "Nom" ou "Type_User"
     */
    public static ArrayList<VCandidat> selectLikeVCandidatsByColonne(String colonne, String valeur) {
        if (!colonne.equals("Nom") && !colonne.equals("Type_User")) {
            return new ArrayList<>();
        }
        String requete = "select * from listeCandidats where " + colonne + " like '%" + valeur + "%';";
        ArrayList<VCandidat> lesVCandidats = new ArrayList<VCandidat>();
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet lesResultats = unStat.executeQuery(requete);
            while (lesResultats.next()) {
                VCandidat unVCandidat = new VCandidat(
                        lesResultats.getString("Nom"),
                        lesResultats.getString("Prenom"),
                        lesResultats.getInt("age"),
                        lesResultats.getString("Email"),
                        lesResultats.getString("Type_User"),
                        lesResultats.getString("Numero_Telephone")
                );
                lesVCandidats.add(unVCandidat);
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return lesVCandidats;
    }


    // =====================================================================
    // METHODES UTILITAIRES
    // =====================================================================

    public static void executerRequete(String requete) {
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            unStat.execute(requete);
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
    }

    public static int count(String table) {
        String requete = "select count(*) as nb from " + table + ";";
        int nb = 0;
        try {
            uneConnexion.seConnecter();
            Statement unStat = uneConnexion.getMaConnexion().createStatement();
            ResultSet unResultat = unStat.executeQuery(requete);
            if (unResultat.next()) {
                nb = unResultat.getInt("nb");
            }
            unStat.close();
            uneConnexion.seDeConnecter();
        } catch (SQLException exp) {
            System.out.println("Erreur d'execution de la requete : " + requete);
        }
        return nb;
    }
}
