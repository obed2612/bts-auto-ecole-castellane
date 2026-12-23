package Controleur;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.SQLException;
import java.util.ArrayList;
import javax.swing.JOptionPane;

import Modele.Modele;

public class Controleur {

    // Connexion partagée pour les insertions sécurisées
    private static Connection con = Modele.getUneConnexion();

    // =====================================================================
    // GESTION DES CANDIDATS
    // =====================================================================

    public static void insertCandidat(Candidat c) {
        try {
            String sql = "INSERT INTO Candidat (nom, prenom, age, email, mdp, type_user, numero_telephone) "
                       + "VALUES (?, ?, ?, ?, ?, ?, ?)";
            PreparedStatement ps = con.prepareStatement(sql);
            ps.setString(1, c.getNom());
            ps.setString(2, c.getPrenom());
            if (c.getAge() > 0) {
                ps.setInt(3, c.getAge());
            } else {
                ps.setNull(3, java.sql.Types.INTEGER);
            }
            ps.setString(4, c.getEmail());
            ps.setString(5, c.getMdp());
            ps.setString(6, c.getType_User());
            ps.setString(7, c.getNumero_Telephone());
            ps.executeUpdate();
            ps.close();
            JOptionPane.showMessageDialog(null, "Insertion réussie du candidat !");
        } catch (SQLException ex) {
            ex.printStackTrace();
            JOptionPane.showMessageDialog(null, "Erreur insertion candidat : " + ex.getMessage());
        }
    }

    /** Suppression avec confirmation — candidat */
    public static void deleteCandidat(int idCandidat) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer ce candidat ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deleteCandidat(idCandidat);
            JOptionPane.showMessageDialog(null, "Candidat supprimé avec succès !");
        }
    }

    public static void updateCandidat(Candidat c) {
        Modele.updateCandidat(c);
    }

    public static Candidat selectWhereCandidat(int idCandidat) {
        return Modele.selectWhereCandidat(idCandidat);
    }

    public static ArrayList<Candidat> selectAllCandidats() {
        return Modele.selectAllCandidats();
    }

    /** Filtre libre (champ texte unique — existant) */
    public static ArrayList<Candidat> selectLikeCandidats(String filtre) {
        return Modele.selectLikeCandidats(filtre);
    }

    /** NOUVEAU — Filtre 2 types via JComboBox : colonne = "Nom" ou "Type_User" */
    public static ArrayList<Candidat> selectLikeCandidatsByColonne(String colonne, String valeur) {
        return Modele.selectLikeCandidatsByColonne(colonne, valeur);
    }

    public static ArrayList<VCandidat> selectAllVCandidats() {
        return Modele.selectAllVCandidats();
    }

    /** NOUVEAU — Filtre 2 types sur la vue listeCandidats (PanelStats) */
    public static ArrayList<VCandidat> selectLikeVCandidatsByColonne(String colonne, String valeur) {
        return Modele.selectLikeVCandidatsByColonne(colonne, valeur);
    }


    // =====================================================================
    // GESTION DES RESPONSABLES
    // =====================================================================

    public static void insertResponsable(Responsable r) {
        Modele.insertResponsable(r);
    }

    /** Suppression avec confirmation — responsable */
    public static void deleteResponsable(int idResponsable) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer ce responsable ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deleteResponsable(idResponsable);
            JOptionPane.showMessageDialog(null, "Responsable supprimé avec succès !");
        }
    }

    public static void updateResponsable(Responsable r) {
        Modele.updateResponsable(r);
    }

    public static Responsable selectWhereResponsable(int idResponsable) {
        return Modele.selectWhereResponsable(idResponsable);
    }

    public static Responsable selectWhereResponsable(String email, String mdp) {
        return Modele.selectWhereResponsable(email, mdp);
    }

    public static ArrayList<Responsable> selectAllResponsables() {
        return Modele.selectAllResponsables();
    }

    public static ArrayList<Responsable> selectLikeResponsable(String filtre) {
        return Modele.selectLikeResponsables(filtre);
    }


    // =====================================================================
    // GESTION DES MONITEURS
    // =====================================================================

    public static void insertMoniteur(Moniteur m) {
        Modele.insertMoniteur(m);
    }

    /** Suppression avec confirmation — moniteur */
    public static void deleteMoniteur(int idMoniteur) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer ce moniteur ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deleteMoniteur(idMoniteur);
            JOptionPane.showMessageDialog(null, "Moniteur supprimé avec succès !");
        }
    }

    public static void updateMoniteur(Moniteur m) {
        Modele.updateMoniteur(m);
    }

    public static Moniteur selectWhereMoniteur(int idMoniteur) {
        return Modele.selectWhereMoniteur(idMoniteur);
    }

    public static ArrayList<Moniteur> selectAllMoniteurs() {
        return Modele.selectAllMoniteurs();
    }

    public static ArrayList<Moniteur> selectLikeMoniteurs(String filtre) {
        return Modele.selectLikeMoniteurs(filtre);
    }


    // =====================================================================
    // GESTION DES LECONS
    // =====================================================================

    public static void insertLecon(Lecon l) {
        Modele.insertLecon(l);
    }

    /** Suppression avec confirmation — lecon */
    public static void deleteLecon(int idLecon) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer cette leçon ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deleteLecon(idLecon);
            JOptionPane.showMessageDialog(null, "Leçon supprimée avec succès !");
        }
    }

    public static void updateLecon(Lecon l) {
        Modele.updateLecon(l);
    }

    public static ArrayList<Lecon> selectAllLecons() {
        return Modele.selectAllLecon();
    }

    public static ArrayList<Lecon> selectLikeLecons(String filtre) {
        return Modele.selectLikeLecon(filtre);
    }


    // =====================================================================
    // GESTION DES EXAMENS
    // =====================================================================

    public static void insertExamen(Examen e) {
        Modele.insertExamen(e);
    }

    /** Suppression avec confirmation — examen */
    public static void deleteExamen(int idExamen) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer cet examen ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deleteExamen(idExamen);
            JOptionPane.showMessageDialog(null, "Examen supprimé avec succès !");
        }
    }

    public static void updateExamen(Examen e) {
        Modele.updateExamen(e);
    }

    public static Examen selectWhereExamen(int idExamen) {
        return Modele.selectWhereExamen(idExamen);
    }

    public static ArrayList<Examen> selectAllExamens() {
        return Modele.selectAllExamens();
    }

    /** Filtre libre (champ texte unique — existant) */
    public static ArrayList<Examen> selectLikeExamens(String filtre) {
        return Modele.selectLikeExamens(filtre);
    }

    /** NOUVEAU — Filtre 2 types via JComboBox : colonne = "Vehicule" ou "TYPE_DE_PERMIS" */
    public static ArrayList<Examen> selectLikeExamensByColonne(String colonne, String valeur) {
        return Modele.selectLikeExamensByColonne(colonne, valeur);
    }


    // =====================================================================
    // GESTION DES VEHICULES
    // =====================================================================

    public static void insertVehicule(Vehicule v) {
        Modele.insertVehicule(v);
    }

    /** Suppression avec confirmation — véhicule */
    public static void deleteVehicule(int idVehicule) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer ce véhicule ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deleteVehicule(idVehicule);
            JOptionPane.showMessageDialog(null, "Véhicule supprimé avec succès !");
        }
    }

    public static void updateVehicule(Vehicule v) {
        Modele.updateVehicule(v);
    }

    public static Vehicule selectWhereVehicule(int idVehicule) {
        return Modele.selectWhereVehicule(idVehicule);
    }

    public static ArrayList<Vehicule> selectAllVehicules() {
        return Modele.selectAllVehicule();
    }

    /** Filtre libre (champ texte unique — existant) */
    public static ArrayList<Vehicule> selectLikeVehicules(String filtre) {
        return Modele.selectLikeVehicule(filtre);
    }

    /** NOUVEAU — Filtre 2 types via JComboBox : colonne = "Marque" ou "Immatriculation" */
    public static ArrayList<Vehicule> selectLikeVehiculesByColonne(String colonne, String valeur) {
        return Modele.selectLikeVehiculeByColonne(colonne, valeur);
    }


    // =====================================================================
    // GESTION DES PLANNINGS
    // =====================================================================

    public static void insertPlannings(Plannings p) {
        Modele.insertPlanning(p);
    }

    /** Suppression avec confirmation — planning */
    public static void deletePlannings(int idPlannings) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer ce planning ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deletePlanning(idPlannings);
            JOptionPane.showMessageDialog(null, "Planning supprimé avec succès !");
        }
    }

    public static void updatePlannings(Plannings p) {
        Modele.updatePlanning(p);
    }

    public static ArrayList<Plannings> selectAllPlannings() {
        return Modele.selectAllPlannings();
    }

    public static ArrayList<Plannings> selectLikePlannings(String filtre) {
        return Modele.selectLikePlanning(filtre);
    }


    // =====================================================================
    // GESTION DES FORMULES
    // =====================================================================

    public static void insertFormule(Formule f) {
        Modele.insertFormule(f);
    }

    /** Suppression avec confirmation — formule */
    public static void deleteFormule(int idFormule) {
        int choix = JOptionPane.showConfirmDialog(null,
                "Êtes-vous sûr de vouloir supprimer cette formule ?",
                "Confirmation suppression",
                JOptionPane.YES_NO_OPTION,
                JOptionPane.WARNING_MESSAGE);
        if (choix == JOptionPane.YES_OPTION) {
            Modele.deleteFormule(idFormule);
            JOptionPane.showMessageDialog(null, "Formule supprimée avec succès !");
        }
    }

    public static void updateFormule(Formule f) {
        Modele.updateFormule(f);
    }

    public static Formule selectWhereFormule(int idFormule) {
        return Modele.selectWhereFormule(idFormule);
    }

    public static ArrayList<Formule> selectAllFormules() {
        return Modele.selectAllFormules();
    }

    public static ArrayList<Formule> selectLikeFormules(String filtre) {
        return Modele.selectLikeFormules(filtre);
    }


    // =====================================================================
    // UTILITAIRES
    // =====================================================================

    public static int count(String table) {
        return Modele.count(table);
    }
}
