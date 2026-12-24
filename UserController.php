<?php
/** Gestion des utilisateurs : création, consultation, modification et désactivation. */
require_once __DIR__ . '/Controller.php';

class UserController extends Controller
{
    private const USERS_URL = '/CivLink/Views/BackOffice/index.php?page=users';

    public function index(): void
    {
        $this->requireAdmin();
        $db = authDb();
        $users = $db->query('SELECT u.idUtilisateur,u.nom,u.prenom,u.email,u.idRole,r.nomRole,u.actif,u.dateCreation FROM utilisateur u JOIN role r ON r.idRole=u.idRole ORDER BY u.idUtilisateur DESC')->fetchAll(PDO::FETCH_ASSOC);
        $roles = $db->query('SELECT idRole, nomRole FROM role ORDER BY nomRole')->fetchAll(PDO::FETCH_ASSOC);
        $editUser = null;
        if (isset($_GET['edit'])) {
            $stmt = $db->prepare('SELECT idUtilisateur,nom,prenom,email,idRole,actif FROM utilisateur WHERE idUtilisateur=?');
            $stmt->execute([(int) $_GET['edit']]);
            $editUser = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $csrf = authToken();
        $currentId = (int) ($_SESSION['user']['id'] ?? 0);
        $this->render('users', compact('users','roles','editUser','flash','csrf','currentId'), 'Utilisateurs', 'users');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->requirePostAndCsrf();
        $nom = trim(authPost('nom')); $prenom = trim(authPost('prenom'));
        $email = strtolower(trim(authPost('email'))); $password = authPost('password');
        $roleId = (int) authPost('idRole');
        $this->validateFields($nom, $prenom, $email, $password, $roleId, true);
        try {
            $stmt = authDb()->prepare('INSERT INTO utilisateur (nom,prenom,email,motDePasseHash,idRole,actif) VALUES (?,?,?,?,?,1)');
            $stmt->execute([$nom,$prenom,$email,password_hash($password, PASSWORD_DEFAULT),$roleId]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') $this->back('error','Cette adresse e-mail est déjà utilisée.');
            throw $e;
        }
        $this->back('success','Utilisateur créé avec succès.');
    }

    public function update(): void
    {
        $this->requireAdmin();
        $this->requirePostAndCsrf();
        $id = (int) authPost('id');
        if ($id < 1) $this->back('error','Utilisateur invalide.');
        $nom = trim(authPost('nom')); $prenom = trim(authPost('prenom'));
        $email = strtolower(trim(authPost('email'))); $password = authPost('password');
        $roleId = (int) authPost('idRole');
        $this->validateFields($nom,$prenom,$email,$password,$roleId,false);
        if ($id === (int) ($_SESSION['user']['id'] ?? 0)) {
            $stmt = authDb()->prepare('UPDATE utilisateur SET nom=?,prenom=?,email=? WHERE idUtilisateur=?');
            $params = [$nom,$prenom,$email,$id];
        } elseif ($password !== '') {
            $stmt = authDb()->prepare('UPDATE utilisateur SET nom=?,prenom=?,email=?,idRole=?,motDePasseHash=? WHERE idUtilisateur=?');
            $params = [$nom,$prenom,$email,$roleId,password_hash($password,PASSWORD_DEFAULT),$id];
        } else {
            $stmt = authDb()->prepare('UPDATE utilisateur SET nom=?,prenom=?,email=?,idRole=? WHERE idUtilisateur=?');
            $params = [$nom,$prenom,$email,$roleId,$id];
        }
        try { $stmt->execute($params); }
        catch (PDOException $e) {
            if ($e->getCode() === '23000') $this->back('error','Cette adresse e-mail est déjà utilisée.');
            throw $e;
        }
        if ($id === (int) ($_SESSION['user']['id'] ?? 0)) {
            $_SESSION['user']['nom'] = $nom; $_SESSION['user']['prenom'] = $prenom; $_SESSION['user']['email'] = $email;
        }
        $this->back('success','Utilisateur modifié avec succès.');
    }

    /** Désactivation logique : pas de suppression physique, conformément au dossier UML. */
    public function toggleActive(): void
    {
        $this->requireAdmin(); $this->requirePostAndCsrf();
        $id = (int) authPost('id');
        if ($id < 1) $this->back('error','Utilisateur invalide.');
        if ($id === (int) ($_SESSION['user']['id'] ?? 0)) $this->back('error','Vous ne pouvez pas désactiver votre propre compte.');
        $stmt = authDb()->prepare('UPDATE utilisateur SET actif = IF(actif=1,0,1) WHERE idUtilisateur=?');
        $stmt->execute([$id]);
        $this->back('success','Statut du compte mis à jour.');
    }

    private function validateFields(string $nom,string $prenom,string $email,string $password,int $roleId,bool $passwordRequired): void
    {
        if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->back('error', 'Nom, prénom et adresse e-mail valide sont obligatoires.');
        }
        // Autorise les lettres accentuées, espaces, apostrophes et traits d’union.
        $namePattern = "/^[\p{L}\p{M}][\p{L}\p{M} \'-]*$/u";
        if (!preg_match($namePattern, $nom) || !preg_match($namePattern, $prenom)) {
            $this->back('error', 'Le nom et le prénom ne doivent contenir que des lettres, espaces, apostrophes ou traits d’union.');
        }
        if (mb_strlen($nom) > 80 || mb_strlen($prenom) > 80 || mb_strlen($email) > 254) {
            $this->back('error', 'Un champ dépasse la longueur autorisée.');
        }
        if ($passwordRequired && strlen($password) < 8) {
            $this->back('error', 'Le mot de passe doit contenir au moins 8 caractères.');
        }
        if (!$passwordRequired && $password !== '' && strlen($password) < 8) {
            $this->back('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
        }
        $roleCheck = authDb()->prepare('SELECT COUNT(*) FROM role WHERE idRole = ?');
        $roleCheck->execute([$roleId]);
        if (!(int) $roleCheck->fetchColumn()) {
            $this->back('error', 'Rôle sélectionné invalide.');
        }
        // Vérifie l’unicité avant l’INSERT/UPDATE (la contrainte UNIQUE SQL reste active aussi).
        $emailSql = 'SELECT COUNT(*) FROM utilisateur WHERE email = ?';
        $emailParams = [$email];
        if (isset($_POST['id']) && (int) $_POST['id'] > 0) {
            $emailSql .= ' AND idUtilisateur <> ?';
            $emailParams[] = (int) $_POST['id'];
        }
        $emailCheck = authDb()->prepare($emailSql);
        $emailCheck->execute($emailParams);
        if ((int) $emailCheck->fetchColumn() > 0) {
            $this->back('error', 'Cette adresse e-mail est déjà utilisée.');
        }
    }

    private function requirePostAndCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Méthode non autorisée.'); }
        if (!authCheck()) { http_response_code(403); exit('Jeton de sécurité invalide. Rechargez la page.'); }
    }

    private function back(string $type,string $message): never
    {
        $_SESSION['flash']=['type'=>$type,'text'=>$message];
        header('Location: '.self::USERS_URL,true,303); exit;
    }
}
