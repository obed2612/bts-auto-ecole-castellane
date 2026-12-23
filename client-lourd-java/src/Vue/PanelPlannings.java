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
import Controleur.Plannings;
import Controleur.Tableau;

public class PanelPlannings extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel     panelForm          = new JPanel();
    private JTextField textIdLecon        = new JTextField();
    private JTextField textIdCandidat     = new JTextField();
    private JTextField textDateheurdebut  = new JTextField();
    private JTextField textDateheurfin    = new JTextField();
    private JTextField textidMoniteur     = new JTextField();
    private JTextField textEtat           = new JTextField();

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
    private JLabel lbNbPlannings = new JLabel();

    // ID du planning sélectionné dans la table
    private int idPlanningSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelPlannings() {
        super("Gestion des Plannings");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 260);
        this.panelForm.setLayout(new GridLayout(8, 2));

        this.panelForm.add(new JLabel("Id Leçon :"));
        this.panelForm.add(this.textIdLecon);

        this.panelForm.add(new JLabel("Id Candidat :"));
        this.panelForm.add(this.textIdCandidat);

        this.panelForm.add(new JLabel("Date heure début :"));
        this.panelForm.add(this.textDateheurdebut);

        this.panelForm.add(new JLabel("Date heure fin :"));
        this.panelForm.add(this.textDateheurfin);

        this.panelForm.add(new JLabel("Id Moniteur :"));
        this.panelForm.add(this.textidMoniteur);

        this.panelForm.add(new JLabel("État :"));
        this.panelForm.add(this.textEtat);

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
        // CORRIGE : ajout de "IdPlanning" en colonne 0 pour pouvoir supprimer/modifier
        String[] entetes = { "IdPlanning", "IdLecon", "IdCandidat", "Date début", "Date fin", "Id Moniteur", "État" };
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

                    // colonne 0 = IdPlanning (pour supprimer/modifier)
                    Object idValue      = unTableau.getValueAt(numLigne, 0);
                    Object leconValue   = unTableau.getValueAt(numLigne, 1);
                    Object candidatValue= unTableau.getValueAt(numLigne, 2);
                    Object debutValue   = unTableau.getValueAt(numLigne, 3);
                    Object finValue     = unTableau.getValueAt(numLigne, 4);
                    Object moniteurValue= unTableau.getValueAt(numLigne, 5);
                    Object etatValue    = unTableau.getValueAt(numLigne, 6);

                    idPlanningSelectionne = (idValue != null)
                            ? Integer.parseInt(idValue.toString()) : -1;

                    textIdLecon.setText      (leconValue    != null ? leconValue.toString()    : "");
                    textIdCandidat.setText   (candidatValue != null ? candidatValue.toString() : "");
                    textDateheurdebut.setText(debutValue    != null ? debutValue.toString()    : "");
                    textDateheurfin.setText  (finValue      != null ? finValue.toString()      : "");
                    textidMoniteur.setText   (moniteurValue != null ? moniteurValue.toString() : "");
                    textEtat.setText         (etatValue     != null ? etatValue.toString()     : "");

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

        this.panelFiltre.add(new JLabel("Filtrer par date :"));
        this.panelFiltre.add(this.txtFiltre);
        this.panelFiltre.add(this.btFiltrer);
        this.panelFiltre.add(this.btReset);

        this.btFiltrer.addActionListener(this);
        this.btReset.addActionListener(this);
        this.add(this.panelFiltre);

        // ── Label compteur ────────────────────────────────────────────────
        this.lbNbPlannings.setBounds(450, 440, 400, 20);
        // CORRIGE : getColumnCount() → getRowCount()
        this.lbNbPlannings.setText("Nombre de plannings : " + this.unTableau.getRowCount());
        this.add(this.lbNbPlannings);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // CORRIGE : matrice 7 colonnes avec IdPlanning en colonne 0
    // ─────────────────────────────────────────────────────────────────────
    public Object[][] obtenirDonnees(String filtre) {
        ArrayList<Plannings> lesPlannings;

        if (filtre == null || filtre.trim().isEmpty()) {
            lesPlannings = Controleur.selectAllPlannings();
        } else {
            lesPlannings = Controleur.selectLikePlannings(filtre.trim());
        }

        Object[][] matrice = new Object[lesPlannings.size()][7];
        int i = 0;
        for (Plannings unPlannings : lesPlannings) {
            matrice[i][0] = unPlannings.getIdPlannings();   // IdPlanning — nécessaire pour supprimer
            matrice[i][1] = unPlannings.getIdLecon();
            matrice[i][2] = unPlannings.getIdCandidat();
            matrice[i][3] = unPlannings.getDATEHEURDEBUT();
            matrice[i][4] = unPlannings.getDATEHEURFIN();
            matrice[i][5] = unPlannings.getIdMoniteur();
            matrice[i][6] = unPlannings.getEtat();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textIdLecon.setText("");
        this.textIdCandidat.setText("");
        this.textDateheurdebut.setText("");
        this.textDateheurfin.setText("");
        this.textidMoniteur.setText("");
        this.textEtat.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.idPlanningSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees(""));
        this.lbNbPlannings.setText("Nombre de plannings : " + this.unTableau.getRowCount());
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

            // Conversions sécurisées des champs entiers
            int idLecon = 0, idCandidat = 0, idMoniteur = 0;
            try {
                idLecon    = Integer.parseInt(this.textIdLecon.getText().trim());
                idCandidat = Integer.parseInt(this.textIdCandidat.getText().trim());
                idMoniteur = Integer.parseInt(this.textidMoniteur.getText().trim());
            } catch (NumberFormatException ex) {
                JOptionPane.showMessageDialog(this,
                        "Les champs Id Leçon, Id Candidat et Id Moniteur doivent être des nombres entiers.");
                return;
            }

            String debut = this.textDateheurdebut.getText().trim();
            String fin   = this.textDateheurfin.getText().trim();
            String etat  = this.textEtat.getText().trim();

            if (this.btValider.getText().equals("Modifier") && this.idPlanningSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Plannings unPlannings = new Plannings(
                        this.idPlanningSelectionne, idLecon, idCandidat, debut, idMoniteur, fin, etat);
                Controleur.updatePlannings(unPlannings);
                JOptionPane.showMessageDialog(this, "Modification réussie du planning !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Plannings unPlannings = new Plannings(idLecon, idCandidat, debut, idMoniteur, fin, etat);
                Controleur.insertPlannings(unPlannings);
                JOptionPane.showMessageDialog(this, "Insertion réussie du planning !");
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.idPlanningSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner un planning dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deletePlannings()
            Controleur.deletePlannings(this.idPlanningSelectionne);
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
            this.lbNbPlannings.setText("Nombre de plannings : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
