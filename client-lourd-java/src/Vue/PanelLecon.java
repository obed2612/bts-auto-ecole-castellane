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
import javax.swing.JLabel;
import javax.swing.JOptionPane;
import javax.swing.JPanel;
import javax.swing.JScrollPane;
import javax.swing.JTable;
import javax.swing.JTextField;

import Controleur.Controleur;
import Controleur.Lecon;
import Controleur.Tableau;

public class PanelLecon extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel     panelForm        = new JPanel();
    private JTextField textTYPE_DE_LECON = new JTextField();
    private JTextField textDescription   = new JTextField();
    private JTextField textTitre         = new JTextField();

    private JButton btAnnuler   = new JButton("Annuler");
    private JButton btValider   = new JButton("Valider");
    private JButton btSupprimer = new JButton("Supprimer");

    // ── Tableau ──────────────────────────────────────────────────────────
    private JTable  uneTable;
    private Tableau unTableau;

    // ── Filtre (champ texte simple) ───────────────────────────────────────
    private JPanel     panelFiltre = new JPanel();
    private JTextField txtFiltre   = new JTextField(20);
    private JButton    btFiltrer   = new JButton("Filtrer");
    private JButton    btReset     = new JButton("Réinitialiser");

    // ── Compteur ─────────────────────────────────────────────────────────
    private JLabel lbNbLecons = new JLabel();

    // ID de la leçon sélectionnée dans la table
    private int idLeconSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelLecon() {
        super("Gestion des Leçons");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 220);
        this.panelForm.setLayout(new GridLayout(5, 2));

        this.panelForm.add(new JLabel("Type de leçon :"));
        this.panelForm.add(this.textTYPE_DE_LECON);

        this.panelForm.add(new JLabel("Description :"));
        this.panelForm.add(this.textDescription);

        this.panelForm.add(new JLabel("Titre :"));
        this.panelForm.add(this.textTitre);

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
        String[] entetes = { "IdLecon", "TYPE_DE_LECON", "Description", "Titre" };
        this.unTableau = new Tableau(this.obtenirDonnees(""), entetes);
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

                    Object idValue    = unTableau.getValueAt(numLigne, 0);
                    Object typeValue  = unTableau.getValueAt(numLigne, 1);
                    Object descValue  = unTableau.getValueAt(numLigne, 2);
                    // CORRIGE : était getValueAt(numLigne, 4) → index 3 (Titre)
                    Object titreValue = unTableau.getValueAt(numLigne, 3);

                    idLeconSelectionne = (idValue != null)
                            ? Integer.parseInt(idValue.toString()) : -1;

                    textTYPE_DE_LECON.setText(typeValue  != null ? typeValue.toString()  : "");
                    textDescription.setText  (descValue  != null ? descValue.toString()  : "");
                    textTitre.setText        (titreValue != null ? titreValue.toString() : "");

                    btSupprimer.setVisible(true);
                    btValider.setText("Modifier");
                }
            }

            @Override public void mousePressed(MouseEvent e)  {}
            @Override public void mouseReleased(MouseEvent e) {}
            @Override public void mouseEntered(MouseEvent e)  {}
            @Override public void mouseExited(MouseEvent e)   {}
        });

        // ── Filtre ────────────────────────────────────────────────────────
        this.panelFiltre.setBackground(Color.cyan);
        this.panelFiltre.setLayout(new FlowLayout(FlowLayout.LEFT, 8, 2));
        this.panelFiltre.setBounds(400, 45, 500, 30);

        this.panelFiltre.add(new JLabel("Filtrer par :"));
        this.panelFiltre.add(this.txtFiltre);
        this.panelFiltre.add(this.btFiltrer);
        this.panelFiltre.add(this.btReset);

        this.btFiltrer.addActionListener(this);
        this.btReset.addActionListener(this);
        this.add(this.panelFiltre);

        // ── Label compteur ────────────────────────────────────────────────
        this.lbNbLecons.setBounds(450, 440, 400, 20);
        // CORRIGE : getColumnCount() → getRowCount()
        this.lbNbLecons.setText("Nombre de leçons : " + this.unTableau.getRowCount());
        this.add(this.lbNbLecons);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // ─────────────────────────────────────────────────────────────────────
    private Object[][] obtenirDonnees(String filtre) {
        ArrayList<Lecon> lesLecons;

        if (filtre == null || filtre.trim().isEmpty()) {
            lesLecons = Controleur.selectAllLecons();
        } else {
            lesLecons = Controleur.selectLikeLecons(filtre.trim());
        }

        Object[][] matrice = new Object[lesLecons.size()][4];
        int i = 0;
        for (Lecon unLecon : lesLecons) {
            matrice[i][0] = unLecon.getIdLecon();
            matrice[i][1] = unLecon.getTYPE_DE_LECON();
            matrice[i][2] = unLecon.getDescription();
            matrice[i][3] = unLecon.getTitre();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textTYPE_DE_LECON.setText("");
        this.textDescription.setText("");
        this.textTitre.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.idLeconSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees(""));
        this.lbNbLecons.setText("Nombre de leçons : " + this.unTableau.getRowCount());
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

            String type  = this.textTYPE_DE_LECON.getText().trim();
            String desc  = this.textDescription.getText().trim();
            String titre = this.textTitre.getText().trim();

            if (this.btValider.getText().equals("Modifier") && this.idLeconSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Lecon unLecon = new Lecon(this.idLeconSelectionne, type, desc, titre);
                Controleur.updateLecon(unLecon);
                JOptionPane.showMessageDialog(this, "Modification réussie de la leçon !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Lecon unLecon = new Lecon(type, desc, titre);
                Controleur.insertLecon(unLecon);
                JOptionPane.showMessageDialog(this, "Insertion réussie de la leçon !");
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.idLeconSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner une leçon dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deleteLecon()
            Controleur.deleteLecon(this.idLeconSelectionne);
            rafraichirTableau();
            viderFormulaire();

        // ── Filtrer ───────────────────────────────────────────────────────
        } else if (e.getSource() == this.btFiltrer) {
            String valeur = this.txtFiltre.getText().trim();
            if (valeur.isEmpty()) {
                JOptionPane.showMessageDialog(this, "Veuillez saisir une valeur à filtrer.");
                return;
            }
            this.unTableau.setDonnees(this.obtenirDonnees(valeur));
            this.lbNbLecons.setText("Nombre de leçons : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
