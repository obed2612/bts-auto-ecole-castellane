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
import Controleur.Formule;
import Controleur.Tableau;

public class PanelFormule extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel     panelForm       = new JPanel();
    private JTextField textDescription = new JTextField();

    private JButton btAnnuler   = new JButton("Annuler");
    private JButton btValider   = new JButton("Valider");
    private JButton btSupprimer = new JButton("Supprimer");

    // ── Tableau ──────────────────────────────────────────────────────────
    private JTable  uneTable;
    private Tableau unTableau;

    // ── Filtre (champ texte simple — Formule n'a qu'une seule colonne utile) ──
    private JPanel     panelFiltre = new JPanel();
    private JTextField txtFiltre   = new JTextField(20);
    private JButton    btFiltrer   = new JButton("Filtrer");
    private JButton    btReset     = new JButton("Réinitialiser");

    // ── Compteur ─────────────────────────────────────────────────────────
    private JLabel lbNbFormules = new JLabel();

    // Numéro de la formule sélectionnée dans la table
    private int numFormuleSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelFormule() {
        super("Gestion des Formules");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 150);
        this.panelForm.setLayout(new GridLayout(3, 2));

        this.panelForm.add(new JLabel("Description :"));
        this.panelForm.add(this.textDescription);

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
        String[] entetes = { "Num Formule", "Description" };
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

                    // Récupère le numéro de formule pour Supprimer et Modifier
                    Object idValue   = unTableau.getValueAt(numLigne, 0);
                    Object descValue = unTableau.getValueAt(numLigne, 1);

                    numFormuleSelectionne = (idValue != null)
                            ? Integer.parseInt(idValue.toString()) : -1;

                    textDescription.setText(descValue != null ? descValue.toString() : "");

                    btSupprimer.setVisible(true);
                    btValider.setText("Modifier");
                }
            }

            @Override public void mousePressed(MouseEvent e)  {}
            @Override public void mouseReleased(MouseEvent e) {}
            @Override public void mouseEntered(MouseEvent e)  {}
            @Override public void mouseExited(MouseEvent e)   {}
        });

        // ── Filtre (Description uniquement — pas de JComboBox ici) ────────
        this.panelFiltre.setBackground(Color.cyan);
        this.panelFiltre.setLayout(new FlowLayout(FlowLayout.LEFT, 8, 2));
        this.panelFiltre.setBounds(400, 45, 500, 30);

        this.panelFiltre.add(new JLabel("Filtrer par description :"));
        this.panelFiltre.add(this.txtFiltre);
        this.panelFiltre.add(this.btFiltrer);
        this.panelFiltre.add(this.btReset);

        this.btFiltrer.addActionListener(this);
        this.btReset.addActionListener(this);
        this.add(this.panelFiltre);

        // ── Label compteur ────────────────────────────────────────────────
        this.lbNbFormules.setBounds(450, 440, 400, 20);
        // CORRIGE : getColumnCount() → getRowCount()
        this.lbNbFormules.setText("Nombre de formules : " + this.unTableau.getRowCount());
        this.add(this.lbNbFormules);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // ─────────────────────────────────────────────────────────────────────
    public Object[][] obtenirDonnees(String filtre) {
        ArrayList<Formule> lesFormules;

        if (filtre == null || filtre.trim().isEmpty()) {
            lesFormules = Controleur.selectAllFormules();
        } else {
            lesFormules = Controleur.selectLikeFormules(filtre.trim());
        }

        Object[][] matrice = new Object[lesFormules.size()][2];
        int i = 0;
        for (Formule unFormule : lesFormules) {
            matrice[i][0] = unFormule.getNum_formule();
            matrice[i][1] = unFormule.getDescription();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textDescription.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.numFormuleSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees(""));
        this.lbNbFormules.setText("Nombre de formules : " + this.unTableau.getRowCount());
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

            String description = this.textDescription.getText().trim();

            if (description.isEmpty()) {
                JOptionPane.showMessageDialog(this, "Veuillez saisir une description.");
                return;
            }

            if (this.btValider.getText().equals("Modifier") && this.numFormuleSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Formule unFormule = new Formule(this.numFormuleSelectionne, description);
                Controleur.updateFormule(unFormule);
                JOptionPane.showMessageDialog(this, "Modification réussie de la formule !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Formule unFormule = new Formule(description);
                Controleur.insertFormule(unFormule);
                JOptionPane.showMessageDialog(this, "Insertion réussie de la formule !");
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.numFormuleSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner une formule dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deleteFormule()
            Controleur.deleteFormule(this.numFormuleSelectionne);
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
            this.lbNbFormules.setText("Nombre de formules : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
