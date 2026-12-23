package Vue;

import java.awt.Color;
import java.awt.GridLayout;
import java.awt.FlowLayout;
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

import Controleur.Candidat;
import Controleur.Controleur;
import Controleur.Tableau;

public class PanelCandidat extends PanelPrincipal implements ActionListener {

    // ── Formulaire ──────────────────────────────────────────────────────
    private JPanel panelForm = new JPanel();
    private JTextField textNom              = new JTextField();
    private JTextField textPrenom           = new JTextField();
    private JTextField textAge              = new JTextField();
    private JTextField textEmail            = new JTextField();
    private JTextField textMdp              = new JTextField();
    private JTextField textType_User        = new JTextField();
    private JTextField textNumero_Telephone = new JTextField();

    private JButton btAnnuler   = new JButton("Annuler");
    private JButton btValider   = new JButton("Valider");
    private JButton btSupprimer = new JButton("Supprimer");

    // ── Tableau ──────────────────────────────────────────────────────────
    private JTable   uneTable;
    private Tableau  unTableau;

    // ── Filtre 2 types ───────────────────────────────────────────────────
    private JPanel    panelFiltre  = new JPanel();
    private JComboBox<String> comboFiltre = new JComboBox<>(new String[]{"Nom", "Type_User"});
    private JTextField txtFiltre   = new JTextField(15);
    private JButton    btFiltrer   = new JButton("Filtrer");
    private JButton    btReset     = new JButton("Réinitialiser");

    // ── Compteur ─────────────────────────────────────────────────────────
    private JLabel lbNbCandidats = new JLabel();

    // ID du candidat sélectionné dans la table
    private int idCandidatSelectionne = -1;

    // ─────────────────────────────────────────────────────────────────────
    public PanelCandidat() {
        super("Gestion des Candidats");

        // ── Formulaire ────────────────────────────────────────────────────
        this.panelForm.setBackground(Color.cyan);
        this.panelForm.setBounds(40, 80, 300, 250);
        this.panelForm.setLayout(new GridLayout(9, 2));

        this.panelForm.add(new JLabel("Nom Candidat :"));
        this.panelForm.add(this.textNom);

        this.panelForm.add(new JLabel("Prenom Candidat :"));
        this.panelForm.add(this.textPrenom);

        this.panelForm.add(new JLabel("Age :"));
        this.panelForm.add(this.textAge);

        this.panelForm.add(new JLabel("Email :"));
        this.panelForm.add(this.textEmail);

        this.panelForm.add(new JLabel("Mdp :"));
        this.panelForm.add(this.textMdp);

        this.panelForm.add(new JLabel("Type_User :"));
        this.textType_User.setText("candidat");
        this.textType_User.setEditable(false);
        this.panelForm.add(this.textType_User);

        this.panelForm.add(new JLabel("Numero_Telephone :"));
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
        String[] entetes = { "IdCandidat", "Nom", "Prenom", "Age", "Email", "Type_User", "Numero_Telephone" };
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
                    idCandidatSelectionne = (idValue != null) ? Integer.parseInt(idValue.toString()) : -1;

                    Object nomValue    = unTableau.getValueAt(numLigne, 1);
                    Object prenomValue = unTableau.getValueAt(numLigne, 2);
                    Object ageValue    = unTableau.getValueAt(numLigne, 3);
                    Object emailValue  = unTableau.getValueAt(numLigne, 4);
                    Object typeValue   = unTableau.getValueAt(numLigne, 5);
                    Object telValue    = unTableau.getValueAt(numLigne, 6);

                    textNom.setText(nomValue != null ? nomValue.toString() : "");
                    textPrenom.setText(prenomValue != null ? prenomValue.toString() : "");

                    int age = 0;
                    if (ageValue != null && !ageValue.toString().isEmpty()) {
                        try {
                            age = Integer.parseInt(ageValue.toString());
                        } catch (NumberFormatException ex) {
                            JOptionPane.showMessageDialog(null, "L'âge doit être un nombre !");
                        }
                    }
                    textAge.setText(String.valueOf(age));
                    textEmail.setText(emailValue != null ? emailValue.toString() : "");
                    textType_User.setText(typeValue != null ? typeValue.toString() : "candidat");
                    textNumero_Telephone.setText(telValue != null ? telValue.toString() : "");

                    // Affiche le bouton Supprimer et passe en mode Modifier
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
        this.panelFiltre.add(this.comboFiltre);   // JComboBox : "Nom" ou "Type_User"
        this.panelFiltre.add(this.txtFiltre);
        this.panelFiltre.add(this.btFiltrer);
        this.panelFiltre.add(this.btReset);

        this.btFiltrer.addActionListener(this);
        this.btReset.addActionListener(this);
        this.add(this.panelFiltre);

        // ── Label compteur ────────────────────────────────────────────────
        this.lbNbCandidats.setBounds(450, 440, 400, 20);
        this.lbNbCandidats.setText("Nombre de candidats : " + this.unTableau.getRowCount());
        this.add(this.lbNbCandidats);
    }

    // ─────────────────────────────────────────────────────────────────────
    // Chargement des données
    // colonne : "Nom" ou "Type_User"  |  valeur : texte saisi
    // Si valeur vide → charge tout
    // ─────────────────────────────────────────────────────────────────────
    private Object[][] obtenirDonnees(String colonne, String valeur) {
        ArrayList<Candidat> lesCandidats;

        if (valeur == null || valeur.trim().isEmpty()) {
            lesCandidats = Controleur.selectAllCandidats();
        } else {
            lesCandidats = Controleur.selectLikeCandidatsByColonne(colonne, valeur.trim());
        }

        Object[][] matrice = new Object[lesCandidats.size()][7];
        int i = 0;
        for (Candidat unCandidat : lesCandidats) {
            matrice[i][0] = unCandidat.getIdCandidat();
            matrice[i][1] = unCandidat.getNom();
            matrice[i][2] = unCandidat.getPrenom();
            matrice[i][3] = unCandidat.getAge();
            matrice[i][4] = unCandidat.getEmail();
            matrice[i][5] = unCandidat.getType_User();
            matrice[i][6] = unCandidat.getNumero_Telephone();
            i++;
        }
        return matrice;
    }

    /** Vide le formulaire et remet l'interface en mode "ajout" */
    private void viderFormulaire() {
        this.textNom.setText("");
        this.textPrenom.setText("");
        this.textAge.setText("");
        this.textEmail.setText("");
        this.textMdp.setText("");
        this.textType_User.setText("candidat");
        this.textNumero_Telephone.setText("");
        this.btSupprimer.setVisible(false);
        this.btValider.setText("Valider");
        this.idCandidatSelectionne = -1;
    }

    /** Rafraîchit le tableau et met à jour le compteur */
    private void rafraichirTableau() {
        this.unTableau.setDonnees(this.obtenirDonnees("", ""));
        this.lbNbCandidats.setText("Nombre de candidats : " + this.unTableau.getRowCount());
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
            int age = 0;
            try {
                age = Integer.parseInt(this.textAge.getText().trim());
            } catch (NumberFormatException ex) {
                age = 0;
            }
            String email    = this.textEmail.getText().trim();
            String mdp      = this.textMdp.getText().trim();
            String typeUser = this.textType_User.getText().trim();
            String tel      = this.textNumero_Telephone.getText().trim();

            if (this.btValider.getText().equals("Modifier") && this.idCandidatSelectionne != -1) {
                // ── Mode Modification ──────────────────────────────────────
                Candidat unCandidat = new Candidat(
                        this.idCandidatSelectionne,
                        nom, prenom, age, email, mdp, typeUser, tel);
                Controleur.updateCandidat(unCandidat);
                JOptionPane.showMessageDialog(this, "Modification réussie !");
            } else {
                // ── Mode Insertion ─────────────────────────────────────────
                Candidat unCandidat = new Candidat(nom, prenom, age, email, mdp, typeUser, tel);
                Controleur.insertCandidat(unCandidat);
            }

            rafraichirTableau();
            viderFormulaire();

        // ── Supprimer ─────────────────────────────────────────────────────
        } else if (e.getSource() == this.btSupprimer) {
            if (this.idCandidatSelectionne == -1) {
                JOptionPane.showMessageDialog(this, "Veuillez sélectionner un candidat dans la liste.");
                return;
            }
            // La confirmation est gérée dans Controleur.deleteCandidat()
            Controleur.deleteCandidat(this.idCandidatSelectionne);
            rafraichirTableau();
            viderFormulaire();

        // ── Filtrer ───────────────────────────────────────────────────────
        } else if (e.getSource() == this.btFiltrer) {
            String colonne = (String) this.comboFiltre.getSelectedItem(); // "Nom" ou "Type_User"
            String valeur  = this.txtFiltre.getText().trim();
            if (valeur.isEmpty()) {
                JOptionPane.showMessageDialog(this, "Veuillez saisir une valeur à filtrer.");
                return;
            }
            this.unTableau.setDonnees(this.obtenirDonnees(colonne, valeur));
            this.lbNbCandidats.setText("Nombre de candidats : " + this.unTableau.getRowCount());

        // ── Réinitialiser le filtre ───────────────────────────────────────
        } else if (e.getSource() == this.btReset) {
            this.txtFiltre.setText("");
            rafraichirTableau();
        }
    }
}
