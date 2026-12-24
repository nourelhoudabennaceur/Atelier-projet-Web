<?php
require_once __DIR__ . '/Controller.php';

/** CRUD des deux entités du module : Demarche et DocumentRequis. */
class DemarchesController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $db = authDb();
        $error = '';
        $demarches = $documents = $admins = [];
        $editDemarche = $editDocument = null;

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!authCheck()) {
                    throw new RuntimeException('Session expirée. Rechargez la page.');
                }
                $action = authPost('action');
                $id = (int) authPost('id');

                if (in_array($action, ['dem_add', 'dem_edit'], true)) {
                    $adminId = (int) authPost('idAdministration');
                    $titre = trim(authPost('titre'));
                    $description = trim(authPost('description'));
                    $categorie = trim(authPost('categorie'));
                    $delai = trim(authPost('delai'));
                    $etapes = trim(authPost('etapes'));
                    $actif = authPost('actif') === '1' ? 1 : 0;

                    if ($adminId < 1 || $titre === '' || $categorie === '' || $description === '' || $delai === '' || $etapes === '') {
                        throw new RuntimeException('Tous les champs obligatoires doivent être remplis.');
                    }
                    if (mb_strlen($titre) > 180 || mb_strlen($categorie) > 100 || mb_strlen($delai) > 120 || mb_strlen($description) > 5000 || mb_strlen($etapes) > 10000) {
                        throw new RuntimeException('Un ou plusieurs champs dépassent la longueur autorisée.');
                    }
                    $check = $db->prepare('SELECT COUNT(*) FROM administration WHERE idAdministration = ? AND actif = 1');
                    $check->execute([$adminId]);
                    if (!(int) $check->fetchColumn()) {
                        throw new RuntimeException('Veuillez choisir une administration existante et active.');
                    }

                    if ($action === 'dem_add') {
                        $stmt = $db->prepare('INSERT INTO demarche (idAdministration, titre, description, categorie, delai, etapes, actif) VALUES (?, ?, ?, ?, ?, ?, ?)');
                        $stmt->execute([$adminId, $titre, $description, $categorie, $delai, $etapes, $actif]);
                    } else {
                        if ($id < 1) throw new RuntimeException('Démarche introuvable.');
                        $stmt = $db->prepare('UPDATE demarche SET idAdministration=?, titre=?, description=?, categorie=?, delai=?, etapes=?, actif=? WHERE idDemarche=?');
                        $stmt->execute([$adminId, $titre, $description, $categorie, $delai, $etapes, $actif, $id]);
                    }
                } elseif (in_array($action, ['doc_add', 'doc_edit'], true)) {
                    $demarcheId = (int) authPost('idDemarche');
                    $nom = trim(authPost('nom'));
                    $description = trim(authPost('description'));
                    $fichier = trim(authPost('fichier'));
                    $actif = authPost('actif') === '1' ? 1 : 0;
                    if ($demarcheId < 1 || $nom === '') throw new RuntimeException('Choisissez une démarche et saisissez le nom du document.');
                    if (mb_strlen($nom) > 180 || mb_strlen($description) > 5000 || mb_strlen($fichier) > 255) throw new RuntimeException('Un champ dépasse la longueur autorisée.');
                    $check = $db->prepare('SELECT COUNT(*) FROM demarche WHERE idDemarche = ?');
                    $check->execute([$demarcheId]);
                    if (!(int) $check->fetchColumn()) throw new RuntimeException('La démarche sélectionnée n’existe pas.');

                    if ($action === 'doc_add') {
                        $stmt = $db->prepare('INSERT INTO document_requis (idDemarche, nom, description, fichier, actif) VALUES (?, ?, ?, ?, ?)');
                        $stmt->execute([$demarcheId, $nom, $description, $fichier ?: null, $actif]);
                    } else {
                        if ($id < 1) throw new RuntimeException('Document requis introuvable.');
                        $stmt = $db->prepare('UPDATE document_requis SET idDemarche=?, nom=?, description=?, fichier=?, actif=? WHERE idDocument=?');
                        $stmt->execute([$demarcheId, $nom, $description, $fichier ?: null, $actif, $id]);
                    }
                } elseif ($action === 'dem_delete') {
                    if ($id < 1) throw new RuntimeException('Démarche introuvable.');
                    // La composition entraîne la suppression des documents de cette démarche.
                    $stmt = $db->prepare('DELETE FROM demarche WHERE idDemarche = ?');
                    $stmt->execute([$id]);
                } elseif ($action === 'doc_delete') {
                    if ($id < 1) throw new RuntimeException('Document requis introuvable.');
                    $stmt = $db->prepare('DELETE FROM document_requis WHERE idDocument = ?');
                    $stmt->execute([$id]);
                } else {
                    throw new RuntimeException('Action non reconnue.');
                }

                header('Location: index.php?page=demarches&ok=1', true, 303);
                exit;
            }

            $admins = $db->query('SELECT idAdministration, nom FROM administration WHERE actif=1 ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);
            $demarches = $db->query('SELECT d.*, a.nom AS administrationNom FROM demarche d JOIN administration a ON a.idAdministration=d.idAdministration ORDER BY d.idDemarche DESC')->fetchAll(PDO::FETCH_ASSOC);
            $documents = $db->query('SELECT dr.*, d.titre AS demarcheTitre FROM document_requis dr JOIN demarche d ON d.idDemarche=dr.idDemarche ORDER BY d.titre, dr.nom')->fetchAll(PDO::FETCH_ASSOC);

            if (isset($_GET['editdem'])) {
                $stmt = $db->prepare('SELECT * FROM demarche WHERE idDemarche=?');
                $stmt->execute([(int) $_GET['editdem']]);
                $editDemarche = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }
            if (isset($_GET['editdoc'])) {
                $stmt = $db->prepare('SELECT * FROM document_requis WHERE idDocument=?');
                $stmt->execute([(int) $_GET['editdoc']]);
                $editDocument = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'Opération impossible : cet élément est encore utilisé.'
                : 'Erreur de base de données. Vérifiez que database_demarches.sql a bien été importé après database_administrations.sql.';
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->render('demarches_admin', compact('error', 'admins', 'demarches', 'documents', 'editDemarche', 'editDocument'), 'Démarches', 'demarches');
    }
}
