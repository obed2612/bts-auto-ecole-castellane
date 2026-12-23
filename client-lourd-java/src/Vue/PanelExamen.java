package Vue;

import java.awt.Color;
import java.awt.FlowLayout;
import java.awt.GridLayout;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;
import java.awt.event.MouseEvent;
import java.awt.event.MouseListener;
import java.util.ArrayList;

import javax.swing.JButton;
import javax.swing.JComboBox;
import javax.swing.JLabel;
import javax.swing.JOptionPane;
import javax.swing.JPanel;
import javax.swing.JScrollPane;
import javax.swing.JTable;
import javax.swing.JTextField;

import Controleur.Examen;
import Controleur.Controleur;
import Controleur.Tableau;

public class PanelExamen extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel     panelForm                  = new JPanel();
    private JTextField textDATE_ET_HEURE_D_EXAMEN = new JTextField();
    private JTextField textVehicule               = new JTextField();
    private JTextField textTYPE_DE_PERMIS         = new JTextField();

    private JButton btAnnuler   = new JButton("Annuler");
    private JButton btValider   = new JButton("Valider");
    private JButton btSupprimer = new JButton("Supprimer");

    // ── Tableau ──────────────────────────────────────────────────────────
    private JTable  uneTable;
    private Tableau unTableau;

    // ── Filtre 2 types ───────────────────────────────────────────────────
    private JPanel             panelFiltre  = new JPanel();
    private JComboBox<String>  comboFiltre  = new JComboBox<>(new String[]{"Vehicule", "TYPE_DE_PERMIS"});
    private JTextField         txtFiltre    = new JTextField(15);
    private JButton            btFiltrer    = new JButton("Filtrer");
    private JButton            btReset      = new JButton("Réinitialiser");

    // ── Compteur ─────────────────────────────────────────────────────────
    private JLabel lbNbExamens = new JLabel();

    // ID de l'examen sélectionné dans la table
    private int idExamenSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelExamen() {
        super("Gestion des Examens");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 220);
        this.panelForm.setLayout(new GridLayout(5, 2));

        this.panelForm.add(new JLabel("Date et heure d'examen :"));
        this.panelForm.add(this.textDATE_ET_HEURE_D_EXAMEN);

        this.panelForm.add(new JLabel("Véhicule :"));
        this.panelForm.add(this.textVehicule);

        this.panelForm.add(new JLabel("Type de permis :"));
        this.panelForm.add(this.textTYPE_DE_PERMIS);

        this.panelForm.add(this.btAnnuler);
        this.panelForm.add(this.btValider);

        // ── Bouton Supprimer ──────────────────────────────────────────────
        this.btSupprimer.setBackground(new Color(192, 57, 43));
        this.btSupprimer.setForeground(Color.WHITE);
        this.btSupprimer.setFocusPainted(false);
        this.btSupprimer.setVisible(false); // caché jusqu'à sélection d'une ligne
        this.panelForm.add(new JLabel());   // cellule vide pour l'alignement GridLayout
        this.panelForm.add(this.btSupprimer);

        this.add(this.panelForm);

        // ── Listeners boutons formulaire ──────────────────────────────────
        this.btAnnuler.addActionListener(this);
        this.btValider.addActionListener(this);
        this.btSupprimer.addActionListener(this);

        // ── JTable ────────────────────────────────────────────────────────
        String[] entetes = { "IdExamen", "DATE_ET_HEURE_D_EXAMEN", "Vehicule", "TYPE_DE_PERMIS" };
        this.unTableau = new Tableau(this.obtenirDonnees("", ""), entetes);
        this.uneTable  = new JTable(this.unTableau);
        JScrollPane uneScroll = new JScrollPane(this.uneTable);
        uneScroll.setBounds(400, 80, 500, 340);
        this.add(uneScroll);

        // ── Click sur une ligne → remplit le formulaire ───────────────────
        this.uneTable.addMouseListener(new MouseListener() {

            @Override
            public void mouseClicked(MouseEvent e) {
                if (e.getClickCount() >= 1) {
                    int numLigne = uneTable.getSelectedRow();
                    if (numLigne < 0) return;

                    // Récupère l'ID pour la suppression et la modification
                    Object idValue = unTableau.getValueAt(numLigne, 0);
                    idExamenSelectionne = (idValue != null) ? Integer.parseInt(idValue.toString()) : -1;

                    Object dateValue  = unTableau.getValueAt(numLigne, 1);
                    Object veloValue  = unTableau.getValueAt(numLigne, 2);
                    Object permisValue = unTableau.getValueAt(numLigne, 3);

                    textDATE_ET_HEURE_D_EXAMEN.setText(dateValue   != null ? dateValue.toString()   : "");
                    textVehicule.setText              (veloValue    != null ? veloValue.toString()    : "");
                    textTYPE_DE_PERMIS.setText        (permisValue  != null ? permisValue.toString()  : "");

                    btSupprimer.setVisible(true);
                    btValider.setText("Modifier");
                }
            }

            @Override public void mousePressed(MouseEvent e)  {}
            @Override public void mouseReleased(MouseEvent e) {}
            @Override public void mouseEntered(MouseEvent e)  {}
            @Override public void mouseExited(MouseEvent e)   {}
        });

        // ── Filtre 2 types ────────────────────────────────────────────────
        this.panelFiltre.setBackground(Color.cyan);
        this.panelFiltre.setLayout(new FlowLayout(FlowLayout.LEFT, 8, 2));
        this.panelFiltre.setBounds(400, 45, 500, 30);

        this.panelFiltre.add(new JLabel("Filtrer par :"));
        this.panelFiltre.add(this.comboFiltre);  // "Vehicule" ou "TYPE_DE_PERMIS"
        this.panelFiltre.add(this.txtFiltre);
        this.panelFiltre.add(this.btFiltrer);
        this.panelFiltre.add(this.btReset);

        this.btFiltrer.addActionListener(this);
        this.btReset.addActionListener(this);
        this.add(this.panelFiltre);

        // ── Label compteur ────────────────────────────────────────────────
        this.lbNbExamens.setBounds(450, 440, 400, 20);
        this.lbNbExamens.setText("Nombre d'examens : " + this.unTableau.getRowCount());
        this.add(this.lbNbExamens);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // colonne : "Vehicule" ou "TYPE_DE_PERMIS"  |  valeur : texte saisi
    // Si valeur vide → charge tout
    // ─────────────────────────────────────────────────────────────────────
    private Object[][] obtenirDonnees(String colonne, String valeur) {
        ArrayList<Examen> lesExamens;

        if (valeur == null || valeur.trim().isEmpty()) {
            lesExamens = Controleur.selectAllExamens();
        } else {
            lesExamens = Controleur.selectLikeExamensByColonne(colonne, valeur.trim());
        }

        Object[][] matrice = new Object[lesExamens.size()][4];
        int i = 0;
        for (Examen unExamen : lesExamens) {
            matrice[i][0] = unExamen.getIdExamen();
            matrice[i][1] = unExamen.getDATE_ET_HEURE_D_EXAMEN();
            matrice[i][2] = unExamen.getVehicule();
            matrice[i][3] = unExamen.getType_De_Permis();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textDATE_ET_HEURE_D_EXAMEN.setText("");
        this.textVehicule.setText("");
        this.textTYPE_DE_PERMIS.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.idExamenSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees("", ""));
        this.lbNbExamens.setText("Nombre d'examens : " + this.unTableau.getRowCount());
    }

    // ─────────────────────────────────────────────────────────────────────
    // ActionPerformed
    // ─────────────────────────────────────────────────────────────────────
    @Override
    public void actionPerformed(ActionEvent e) {

        // ── Annuler ───────────────────────────────────────────────────────
        if (e.getSource() == this.btAnnuler) {
            viderFormulaire();
            JOptionPane.showMessageDialog(this, "Annulation confirmée");

        // ── Valider (Insérer ou Modifier) ─────────────────────────────────
        } else if (e.getSource() == this.btValider) {

            String date   = this.textDATE_ET_HEURE_D_EXAMEN.getText().trim();
            String vehic  = this.textVehicule.getText().trim();
            String permis = this.textTYPE_DE_PERMIS.getText().trim();

            if (this.btValider.getText().equals("Modifier") && this.idExamenSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Examen unExamen = new Examen(this.idExamenSelectionne, date, vehic, permis);
                Controleur.updateExamen(unExamen);
                JOptionPane.showMessageDialog(this, "Modification réussie !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Examen unExamen = new Examen(date, vehic, permis);
                Controleur.insertExamen(unExamen);
                JOptionPane.showMessageDialog(this, "Insertion réussie de l'examen !");
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.idExamenSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner un examen dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deleteExamen()
            Controleur.deleteExamen(this.idExamenSelectionne);
            rafraichirTableau();
            viderFormulaire();

        // ── Filtrer ───────────────────────────────────────────────────────
        } else if (e.getSource() == this.btFiltrer) {
            String colonne = (String) this.comboFiltre.getSelectedItem(); // "Vehicule" ou "TYPE_DE_PERMIS"
            String valeur  = this.txtFiltre.getText().trim();
            if (valeur.isEmpty()) {
                JOptionPane.showMessageDialog(this, "Veuillez saisir une valeur à filtrer.");
                return;
            }
            this.unTableau.setDonnees(this.obtenirDonnees(colonne, valeur));
            this.lbNbExamens.setText("Nombre d'examens : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
