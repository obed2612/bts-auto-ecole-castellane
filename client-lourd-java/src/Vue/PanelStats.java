package Vue;

import java.awt.Color;
import java.awt.FlowLayout;
import java.awt.GridLayout;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;
import java.util.ArrayList;

import javax.swing.JButton;
import javax.swing.JComboBox;
import javax.swing.JLabel;
import javax.swing.JOptionPane;
import javax.swing.JPanel;
import javax.swing.JScrollPane;
import javax.swing.JTable;
import javax.swing.JTextField;

import Controleur.Controleur;
import Controleur.Tableau;
import Controleur.VCandidat;

public class PanelStats extends PanelPrincipal implements ActionListener {

    // ── Tableau ──────────────────────────────────────────────────────────
    private Tableau unTableau;
    private JTable  uneTable;

    // ── Panel compteurs ───────────────────────────────────────────────────
    private JPanel panelCount = new JPanel();

    // ── Filtre 2 types ───────────────────────────────────────────────────
    private JPanel            panelFiltre = new JPanel();
    private JComboBox<String> comboFiltre = new JComboBox<>(new String[]{"Nom", "Type_User"});
    private JTextField        txtFiltre   = new JTextField(15);
    private JButton           btFiltrer   = new JButton("Filtrer");
    private JButton           btReset     = new JButton("Réinitialiser");

    // ─────────────────────────────────────────────────────────────────────
    public PanelStats() {
        super("Gestion des statistiques");

        // ── JTable ────────────────────────────────────────────────────────
        String[] entetes = { "Nom", "Prénom", "Age", "Email", "Type_User", "Numero_Telephone" };
        this.unTableau = new Tableau(this.obtenirDonnees("", ""), entetes);
        this.uneTable  = new JTable(this.unTableau);
        JScrollPane uneScroll = new JScrollPane(this.uneTable);
        uneScroll.setBounds(20, 120, 870, 300);
        this.add(uneScroll);

        // ── Filtre 2 types ────────────────────────────────────────────────
        this.panelFiltre.setBackground(Color.cyan);
        this.panelFiltre.setLayout(new FlowLayout(FlowLayout.LEFT, 8, 2));
        this.panelFiltre.setBounds(20, 80, 600, 30);

        this.panelFiltre.add(new JLabel("Filtrer par :"));
        this.panelFiltre.add(this.comboFiltre);  // "Nom" ou "Type_User"
        this.panelFiltre.add(this.txtFiltre);
        this.panelFiltre.add(this.btFiltrer);
        this.panelFiltre.add(this.btReset);

        this.btFiltrer.addActionListener(this);
        this.btReset.addActionListener(this);
        this.add(this.panelFiltre);

        // ── Panel compteurs ───────────────────────────────────────────────
        this.panelCount.setBackground(Color.cyan);
        this.panelCount.setLayout(new GridLayout(4, 2, 6, 6));
        this.panelCount.setBounds(20, 440, 870, 110);

        // CORRIGE : noms de tables corrigés pour correspondre à la BDD
        int nbCandidats    = Controleur.count("Candidat");
        int nbExamens      = Controleur.count("Examen");       // était "Examens"
        int nbFormules     = Controleur.count("Formule");
        int nbLecons       = Controleur.count("Lecon");
        int nbMoniteurs    = Controleur.count("Moniteur");     // était "Moniteurs"
        int nbPlannings    = Controleur.count("Plannings");    // était "Planning"
        int nbResponsables = Controleur.count("Responsable");
        int nbVehicules    = Controleur.count("Vehicule");

        this.panelCount.add(new JLabel("Candidats : "    + nbCandidats));
        this.panelCount.add(new JLabel("Examens : "      + nbExamens));
        this.panelCount.add(new JLabel("Formules : "     + nbFormules));
        this.panelCount.add(new JLabel("Leçons : "       + nbLecons));
        this.panelCount.add(new JLabel("Moniteurs : "    + nbMoniteurs));
        this.panelCount.add(new JLabel("Plannings : "    + nbPlannings));
        this.panelCount.add(new JLabel("Responsables : " + nbResponsables));
        this.panelCount.add(new JLabel("Véhicules : "    + nbVehicules));

        this.add(this.panelCount);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // colonne : "Nom" ou "Type_User"  |  valeur : texte saisi
    // Si valeur vide → charge tout
    // ─────────────────────────────────────────────────────────────────────
    private Object[][] obtenirDonnees(String colonne, String valeur) {
        ArrayList<VCandidat> lesVCandidats;

        if (valeur == null || valeur.trim().isEmpty()) {
            lesVCandidats = Controleur.selectAllVCandidats();
        } else {
            lesVCandidats = Controleur.selectLikeVCandidatsByColonne(colonne, valeur.trim());
        }

        // CORRIGE : matrice 6 colonnes (était 5) et colonne 4 écrasait colonne 5
        Object[][] matrice = new Object[lesVCandidats.size()][6];
        int i = 0;
        for (VCandidat unVCandidat : lesVCandidats) {
            matrice[i][0] = unVCandidat.getNom();
            matrice[i][1] = unVCandidat.getPrenom();
            matrice[i][2] = unVCandidat.getAge();
            matrice[i][3] = unVCandidat.getEmail();
            matrice[i][4] = unVCandidat.getType_user();
            matrice[i][5] = unVCandidat.getNumero_telephone(); // CORRIGE : était [4] → écrasait Type_User
            i++;
        }
        return matrice;
    }

    // ─────────────────────────────────────────────────────────────────────
    // ActionPerformed
    // ─────────────────────────────────────────────────────────────────────
    @Override
    public void actionPerformed(ActionEvent e) {

        // ── Filtrer ───────────────────────────────────────────────────────
        if (e.getSource() == this.btFiltrer) {
            String colonne = (String) this.comboFiltre.getSelectedItem(); // "Nom" ou "Type_User"
            String valeur  = this.txtFiltre.getText().trim();
            if (valeur.isEmpty()) {
                JOptionPane.showMessageDialog(this, "Veuillez saisir une valeur à filtrer.");
                return;
            }
            this.unTableau.setDonnees(this.obtenirDonnees(colonne, valeur));

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            this.unTableau.setDonnees(this.obtenirDonnees("", ""));
        }
    }
}
