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
import Controleur.Responsable;
import Controleur.Tableau;

public class PanelResponsable extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel     panelForm            = new JPanel();
    private JTextField textNom              = new JTextField();
    private JTextField textPrenom           = new JTextField();
    private JTextField textEmail            = new JTextField();
    private JTextField textMdp              = new JTextField();
    private JTextField textType_User        = new JTextField();
    private JTextField textNumero_Telephone = new JTextField();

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
    private JLabel lbNbResponsables = new JLabel();

    // ID du responsable sélectionné dans la table
    private int idResponsableSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelResponsable() {
        super("Gestion des Responsables");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 260);
        this.panelForm.setLayout(new GridLayout(8, 2));

        this.panelForm.add(new JLabel("Nom :"));
        this.panelForm.add(this.textNom);

        this.panelForm.add(new JLabel("Prénom :"));
        this.panelForm.add(this.textPrenom);

        this.panelForm.add(new JLabel("Email :"));
        this.panelForm.add(this.textEmail);

        this.panelForm.add(new JLabel("Mot de passe :"));
        this.panelForm.add(this.textMdp);

        this.panelForm.add(new JLabel("Type utilisateur :"));
        this.textType_User.setText("responsable");
        this.panelForm.add(this.textType_User);

        this.panelForm.add(new JLabel("Numéro de téléphone :"));
        this.panelForm.add(this.textNumero_Telephone);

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
        String[] entetes = { "IdResponsable", "Nom", "Prénom", "Email", "Type_User", "Numéro" };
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

                    idResponsableSelectionne = (idValue != null)
                            ? Integer.parseInt(idValue.toString()) : -1;

                    textNom.setText             (nomValue   != null ? nomValue.toString()   : "");
                    textPrenom.setText          (prenValue  != null ? prenValue.toString()  : "");
                    textEmail.setText           (emailValue != null ? emailValue.toString() : "");
                    textMdp.setText             (""); // Mdp non affiché en table — à resaisir
                    textType_User.setText       (typeValue  != null ? typeValue.toString()  : "responsable");
                    textNumero_Telephone.setText(telValue   != null ? telValue.toString()   : "");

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
        this.lbNbResponsables.setBounds(450, 440, 400, 20);
        this.lbNbResponsables.setText("Nombre de responsables : " + this.unTableau.getRowCount());
        this.add(this.lbNbResponsables);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // NOTE : Mdp retiré de la matrice (sécurité — ne pas afficher en clair)
    // ─────────────────────────────────────────────────────────────────────
    private Object[][] obtenirDonnees(String filtre) {
        ArrayList<Responsable> lesResponsables;

        if (filtre == null || filtre.trim().isEmpty()) {
            lesResponsables = Controleur.selectAllResponsables();
        } else {
            lesResponsables = Controleur.selectLikeResponsable(filtre.trim());
        }

        Object[][] matrice = new Object[lesResponsables.size()][6];
        int i = 0;
        for (Responsable r : lesResponsables) {
            matrice[i][0] = r.getIdResponsable();
            matrice[i][1] = r.getNom();
            matrice[i][2] = r.getPrenom();
            matrice[i][3] = r.getEmail();
            matrice[i][4] = r.getType_User();
            matrice[i][5] = r.getNumero_Telephone();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textNom.setText("");
        this.textPrenom.setText("");
        this.textEmail.setText("");
        this.textMdp.setText("");
        this.textType_User.setText("responsable");
        this.textNumero_Telephone.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.idResponsableSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees(""));
        this.lbNbResponsables.setText("Nombre de responsables : " + this.unTableau.getRowCount());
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

            String nom    = this.textNom.getText().trim();
            String prenom = this.textPrenom.getText().trim();
            String email  = this.textEmail.getText().trim();
            String mdp    = this.textMdp.getText().trim();
            String type   = this.textType_User.getText().trim();
            String tel    = this.textNumero_Telephone.getText().trim();

            if (nom.isEmpty() || prenom.isEmpty() || email.isEmpty()) {
                JOptionPane.showMessageDialog(this, "Nom, prénom et email sont obligatoires !");
                return;
            }

            if (this.btValider.getText().equals("Modifier") && this.idResponsableSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Responsable r = new Responsable(
                        this.idResponsableSelectionne,
                        nom, prenom, email,
                        mdp.isEmpty()  ? null           : mdp,
                        type.isEmpty() ? "responsable"  : type,
                        tel.isEmpty()  ? null           : tel
                );
                Controleur.updateResponsable(r);
                JOptionPane.showMessageDialog(this, "Modification réussie du responsable !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Responsable r = new Responsable(
                        nom, prenom, email,
                        mdp.isEmpty()  ? null           : mdp,
                        type.isEmpty() ? "responsable"  : type,
                        tel.isEmpty()  ? null           : tel
                );
                Controleur.insertResponsable(r);
                JOptionPane.showMessageDialog(this, "Insertion réussie du responsable !");
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.idResponsableSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner un responsable dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deleteResponsable()
            Controleur.deleteResponsable(this.idResponsableSelectionne);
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
            this.lbNbResponsables.setText("Nombre de responsables : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
