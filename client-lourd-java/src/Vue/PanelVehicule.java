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

import Controleur.Controleur;
import Controleur.Tableau;
import Controleur.Vehicule;

public class PanelVehicule extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel     panelForm          = new JPanel();
    private JTextField textMarque         = new JTextField();
    private JTextField textModele         = new JTextField();
    private JTextField textImmatriculation = new JTextField();

    private JButton btAnnuler   = new JButton("Annuler");
    private JButton btValider   = new JButton("Valider");
    private JButton btSupprimer = new JButton("Supprimer");

    // ── Tableau ──────────────────────────────────────────────────────────
    private JTable  uneTable;
    private Tableau unTableau;

    // ── Filtre 2 types ───────────────────────────────────────────────────
    private JPanel            panelFiltre = new JPanel();
    private JComboBox<String> comboFiltre = new JComboBox<>(new String[]{"Marque", "Immatriculation"});
    private JTextField        txtFiltre   = new JTextField(15);
    private JButton           btFiltrer   = new JButton("Filtrer");
    private JButton           btReset     = new JButton("Réinitialiser");

    // ── Compteur ─────────────────────────────────────────────────────────
    private JLabel lbNbVehicules = new JLabel();

    // ID du véhicule sélectionné dans la table
    private int idVehiculeSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelVehicule() {
        super("Gestion des Véhicules");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 220);
        this.panelForm.setLayout(new GridLayout(5, 2));

        this.panelForm.add(new JLabel("Marque :"));
        this.panelForm.add(this.textMarque);

        this.panelForm.add(new JLabel("Modèle :"));
        this.panelForm.add(this.textModele);

        this.panelForm.add(new JLabel("Immatriculation :"));
        this.panelForm.add(this.textImmatriculation);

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
        String[] entetes = { "IdVehicule", "Marque", "Modele", "Immatriculation" };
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
                    Object idValue     = unTableau.getValueAt(numLigne, 0);
                    Object marqValue   = unTableau.getValueAt(numLigne, 1);
                    Object modValue    = unTableau.getValueAt(numLigne, 2);
                    Object immatValue  = unTableau.getValueAt(numLigne, 3);

                    idVehiculeSelectionne = (idValue != null)
                            ? Integer.parseInt(idValue.toString()) : -1;

                    textMarque.setText         (marqValue  != null ? marqValue.toString()  : "");
                    textModele.setText         (modValue   != null ? modValue.toString()   : "");
                    textImmatriculation.setText(immatValue != null ? immatValue.toString() : "");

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
        this.panelFiltre.add(this.comboFiltre);  // "Marque" ou "Immatriculation"
        this.panelFiltre.add(this.txtFiltre);
        this.panelFiltre.add(this.btFiltrer);
        this.panelFiltre.add(this.btReset);

        this.btFiltrer.addActionListener(this);
        this.btReset.addActionListener(this);
        this.add(this.panelFiltre);

        // ── Label compteur ────────────────────────────────────────────────
        this.lbNbVehicules.setBounds(450, 440, 400, 20);
        this.lbNbVehicules.setText("Nombre de véhicules : " + this.unTableau.getRowCount());
        this.add(this.lbNbVehicules);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // colonne : "Marque" ou "Immatriculation"  |  valeur : texte saisi
    // Si valeur vide → charge tout
    // ─────────────────────────────────────────────────────────────────────
    public Object[][] obtenirDonnees(String colonne, String valeur) {
        ArrayList<Vehicule> lesVehicules;

        if (valeur == null || valeur.trim().isEmpty()) {
            lesVehicules = Controleur.selectAllVehicules();
        } else {
            lesVehicules = Controleur.selectLikeVehiculesByColonne(colonne, valeur.trim());
        }

        Object[][] matrice = new Object[lesVehicules.size()][4];
        int i = 0;
        for (Vehicule unVehicule : lesVehicules) {
            matrice[i][0] = unVehicule.getIdVehicule();
            matrice[i][1] = unVehicule.getMarque();
            matrice[i][2] = unVehicule.getModele();
            matrice[i][3] = unVehicule.getImmatriculation();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textMarque.setText("");
        this.textModele.setText("");
        this.textImmatriculation.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.idVehiculeSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees("", ""));
        this.lbNbVehicules.setText("Nombre de véhicules : " + this.unTableau.getRowCount());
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

            String marque         = this.textMarque.getText().trim();
            String modele         = this.textModele.getText().trim();
            String immatriculation = this.textImmatriculation.getText().trim();

            if (this.btValider.getText().equals("Modifier") && this.idVehiculeSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Vehicule unVehicule = new Vehicule(
                        this.idVehiculeSelectionne, marque, modele, immatriculation);
                Controleur.updateVehicule(unVehicule);
                JOptionPane.showMessageDialog(this, "Modification réussie du véhicule !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Vehicule unVehicule = new Vehicule(marque, modele, immatriculation);
                Controleur.insertVehicule(unVehicule);
                JOptionPane.showMessageDialog(this, "Insertion réussie du véhicule !");
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.idVehiculeSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner un véhicule dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deleteVehicule()
            Controleur.deleteVehicule(this.idVehiculeSelectionne);
            rafraichirTableau();
            viderFormulaire();

        // ── Filtrer ───────────────────────────────────────────────────────
        } else if (e.getSource() == this.btFiltrer) {
            String colonne = (String) this.comboFiltre.getSelectedItem(); // "Marque" ou "Immatriculation"
            String valeur  = this.txtFiltre.getText().trim();
            if (valeur.isEmpty()) {
                JOptionPane.showMessageDialog(this, "Veuillez saisir une valeur à filtrer.");
                return;
            }
            this.unTableau.setDonnees(this.obtenirDonnees(colonne, valeur));
            this.lbNbVehicules.setText("Nombre de véhicules : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
