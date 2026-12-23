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
import Controleur.Moniteur;
import Controleur.Tableau;

public class PanelMoniteur extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel     panelForm            = new JPanel();
    private JTextField textNOm              = new JTextField();
    private JTextField textPrenOm           = new JTextField();
    private JTextField textEmail            = new JTextField();
    private JTextField textMdp              = new JTextField();
    private JTextField textType_User        = new JTextField();
    private JTextField textNUMERO_TELEPHONE = new JTextField();
    private JTextField textidResponsable    = new JTextField();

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
    private JLabel lbNbMoniteurs = new JLabel();

    // ID du moniteur sélectionné dans la table
    private int idMoniteurSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelMoniteur() {
        super("Gestion des Moniteurs");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 260);
        this.panelForm.setLayout(new GridLayout(9, 2));

        this.panelForm.add(new JLabel("Nom :"));
        this.panelForm.add(this.textNOm);

        this.panelForm.add(new JLabel("Prénom :"));
        this.panelForm.add(this.textPrenOm);

        this.panelForm.add(new JLabel("Email :"));
        this.panelForm.add(this.textEmail);

        this.panelForm.add(new JLabel("Mot de passe :"));
        this.panelForm.add(this.textMdp);

        this.panelForm.add(new JLabel("Type utilisateur :"));
        this.panelForm.add(this.textType_User);

        this.panelForm.add(new JLabel("Numéro de téléphone :"));
        this.panelForm.add(this.textNUMERO_TELEPHONE);

        this.panelForm.add(new JLabel("Id Responsable :"));
        this.panelForm.add(this.textidResponsable);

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
        String[] entetes = { "IdMoniteur", "Nom", "Prénom", "Email", "Type user", "Téléphone", "Id Responsable" };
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
                    Object nomValue   = unTableau.getValueAt(numLigne, 1);
                    Object prenValue  = unTableau.getValueAt(numLigne, 2);
                    Object emailValue = unTableau.getValueAt(numLigne, 3);
                    Object typeValue  = unTableau.getValueAt(numLigne, 4);
                    Object telValue   = unTableau.getValueAt(numLigne, 5);
                    Object respValue  = unTableau.getValueAt(numLigne, 6);

                    idMoniteurSelectionne = (idValue != null)
                            ? Integer.parseInt(idValue.toString()) : -1;

                    textNOm.setText             (nomValue   != null ? nomValue.toString()   : "");
                    textPrenOm.setText          (prenValue  != null ? prenValue.toString()  : "");
                    textEmail.setText           (emailValue != null ? emailValue.toString() : "");
                    textMdp.setText             (""); // Mdp non affiché en table — on laisse vide
                    textType_User.setText       (typeValue  != null ? typeValue.toString()  : "");
                    textNUMERO_TELEPHONE.setText(telValue   != null ? telValue.toString()   : "");
                    textidResponsable.setText   (respValue  != null ? respValue.toString()  : "");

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
        this.lbNbMoniteurs.setBounds(450, 440, 400, 20);
        // CORRIGE : getColumnCount() → getRowCount()
        this.lbNbMoniteurs.setText("Nombre de moniteurs : " + this.unTableau.getRowCount());
        this.add(this.lbNbMoniteurs);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // ─────────────────────────────────────────────────────────────────────
    public Object[][] obtenirDonnees(String filtre) {
        ArrayList<Moniteur> lesMoniteurs;

        if (filtre == null || filtre.trim().isEmpty()) {
            lesMoniteurs = Controleur.selectAllMoniteurs();
        } else {
            lesMoniteurs = Controleur.selectLikeMoniteurs(filtre.trim());
        }

        Object[][] matrice = new Object[lesMoniteurs.size()][7];
        int i = 0;
        for (Moniteur unMoniteur : lesMoniteurs) {
            matrice[i][0] = unMoniteur.getIdMoniteur();
            matrice[i][1] = unMoniteur.getNOm();
            matrice[i][2] = unMoniteur.getPrenOm();
            matrice[i][3] = unMoniteur.getEmail();
            matrice[i][4] = unMoniteur.getType_User();
            matrice[i][5] = unMoniteur.getNUMERO_TELEPHONE();
            matrice[i][6] = unMoniteur.getIdresponsable();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textNOm.setText("");
        this.textPrenOm.setText("");
        this.textEmail.setText("");
        this.textMdp.setText("");
        this.textType_User.setText("");
        this.textNUMERO_TELEPHONE.setText("");
        this.textidResponsable.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.idMoniteurSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees(""));
        this.lbNbMoniteurs.setText("Nombre de moniteurs : " + this.unTableau.getRowCount());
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

            String nom    = this.textNOm.getText().trim();
            String prenom = this.textPrenOm.getText().trim();
            String email  = this.textEmail.getText().trim();
            String mdp    = this.textMdp.getText().trim();
            String type   = this.textType_User.getText().trim();
            String tel    = this.textNUMERO_TELEPHONE.getText().trim();

            // Conversion sécurisée de l'idResponsable
            int idResponsable = 0;
            try {
                idResponsable = Integer.parseInt(this.textidResponsable.getText().trim());
            } catch (NumberFormatException ex) {
                JOptionPane.showMessageDialog(this, "L'id Responsable doit être un nombre entier.");
                return;
            }

            if (this.btValider.getText().equals("Modifier") && this.idMoniteurSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Moniteur unMoniteur = new Moniteur(
                        this.idMoniteurSelectionne, nom, prenom, email, mdp, type, tel, idResponsable);
                Controleur.updateMoniteur(unMoniteur);
                JOptionPane.showMessageDialog(this, "Modification réussie du moniteur !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Moniteur unMoniteur = new Moniteur(nom, prenom, email, mdp, type, tel, idResponsable);
                Controleur.insertMoniteur(unMoniteur);
                JOptionPane.showMessageDialog(this, "Insertion réussie du moniteur !");
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.idMoniteurSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner un moniteur dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deleteMoniteur()
            Controleur.deleteMoniteur(this.idMoniteurSelectionne);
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
            this.lbNbMoniteurs.setText("Nombre de moniteurs : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
