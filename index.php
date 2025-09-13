<?php
require 'config.php';
require 'matchmaking.php';

$jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
$horaires = ['08:00-10:00','10:00-12:00','12:00-14:00','14:00-16:00','16:00-18:00','18:00-20:00','20:00-22:00'];
$matieres_dispo = ['Mathématiques','Physique','Français'];
$niveaux_dispo = ['Collège','Lycée','Terminale'];

$typeActeur = $_POST['type_acteur'] ?? '';

if(isset($_POST['add_tuteur'])){
    $nom = cleanInput($_POST['nom_tuteur']);
    $matiere = $_POST['matiere_tuteur'] ?? [];
    if(!is_array($matiere)) $matiere = [$matiere];
    $niveau = $_POST['niveau_tuteur'] ?? [];
    if(!is_array($niveau)) $niveau = [$niveau];
    $dispo = $_POST['dispo_tuteur'] ?? [];

    if($nom && !empty($matiere) && !empty($niveau) && !empty($dispo)){
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO tuteurs(nom) VALUES(?)");
            $stmt->execute([$nom]);
            $t_id = $pdo->lastInsertId();

            $stmtM = $pdo->prepare("INSERT INTO tuteurs_matieres(tuteur_id,matiere) VALUES(?,?)");
            foreach($matiere as $m) $stmtM->execute([$t_id,$m]);

            $stmtN = $pdo->prepare("INSERT INTO tuteurs_niveaux(tuteur_id,niveau) VALUES(?,?)");
            foreach($niveau as $n) $stmtN->execute([$t_id,$n]);

            $stmtD = $pdo->prepare("INSERT INTO tuteurs_disponibilites(tuteur_id,jour,debut,fin) VALUES(?,?,?,?)");
            foreach($dispo as $jour=>$horaires_sel){
                foreach($horaires_sel as $h){
                    list($debut,$fin) = explode('-',$h);
                    $stmtD->execute([$t_id,$jour,$debut,$fin]);
                }
            }

            $pdo->commit();
            $success_tuteur = "Tuteur ajouté !";
        } catch(Exception $e){
            $pdo->rollBack();
            $error_tuteur = "Erreur lors de l'ajout : ".$e->getMessage();
        }
    } else {
        $error_tuteur = "Tous les champs sont obligatoires !";
    }
}

if(isset($_POST['add_eleve'])){
    $nom = cleanInput($_POST['nom_eleve']);
    $matiere = $_POST['matiere_eleve'] ?? [];
    if(!is_array($matiere)) $matiere = [$matiere];
    $niveau = $_POST['niveau_eleve'] ?? [];
    if(!is_array($niveau)) $niveau = [$niveau];
    $dispo = $_POST['dispo_eleve'] ?? [];

    if($nom && !empty($matiere) && !empty($niveau) && !empty($dispo)){
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO eleves(nom,niveau) VALUES(?,?)");
            $stmt->execute([$nom,$niveau[0]]);
            $e_id = $pdo->lastInsertId();

            $stmtM = $pdo->prepare("INSERT INTO eleves_matieres(eleve_id,matiere) VALUES(?,?)");
            foreach($matiere as $m) $stmtM->execute([$e_id,$m]);

            $stmtD = $pdo->prepare("INSERT INTO eleves_disponibilites(eleve_id,jour,debut,fin) VALUES(?,?,?,?)");
            foreach($dispo as $jour=>$horaires_sel){
                foreach($horaires_sel as $h){
                    list($debut,$fin) = explode('-',$h);
                    $stmtD->execute([$e_id,$jour,$debut,$fin]);
                }
            }

            $pdo->commit();
            $success_eleve = "Élève ajouté !";
        } catch(Exception $e){
            $pdo->rollBack();
            $error_eleve = "Erreur lors de l'ajout : ".$e->getMessage();
        }
    } else {
        $error_eleve = "Tous les champs sont obligatoires !";
    }
}

$tuteurs = getTuteurs($pdo);
$eleves = getEleves($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Matchmaking Tuteurs-Élèves</title>
<script>
    function afficherFormulaire() {
        var type = document.getElementById("type_acteur").value;
        document.getElementById("form_tuteur").style.display = (type=="tuteur") ? "block" : "none";
        document.getElementById("form_eleve").style.display = (type=="eleve") ? "block" : "none";
    }
</script>
</head>
<body>
    <h1>Matchmaking Tuteurs-Élèves</h1>

    <form method="POST">
        <label>Quel acteur souhaitez-vous enregistrer ?</label>
        <select name="type_acteur" id="type_acteur" onchange="afficherFormulaire()" required>
            <option value="">-- Sélectionner --</option>
            <option value="tuteur" <?php if($typeActeur=="tuteur") echo "selected"; ?>>Tuteur</option>
            <option value="eleve" <?php if($typeActeur=="eleve") echo "selected"; ?>>Élève</option>
        </select>
        <button type="submit">Valider</button>
    </form>

    <form method="POST" id="form_tuteur" style="display:<?php echo ($typeActeur=="tuteur")?'block':'none'; ?>;">
        <h2>Ajouter Tuteur</h2>
        Nom: <input type="text" name="nom_tuteur" required><br>
        Matières:
        <select name="matiere_tuteur[]" multiple required>
            <?php foreach($matieres_dispo as $m) echo "<option value='$m'>$m</option>"; ?>
        </select><br>
        Niveau:
        <select name="niveau_tuteur[]" multiple required>
            <?php foreach($niveaux_dispo as $n) echo "<option value='$n'>$n</option>"; ?>
        </select><br>
        Disponibilités:<br>
        <?php foreach($jours as $j): ?>
            <b><?php echo $j; ?></b><br>
            <?php foreach($horaires as $h): ?>
                <input type="checkbox" name="dispo_tuteur[<?php echo $j; ?>][]" value="<?php echo $h; ?>"> <?php echo $h; ?><br>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <button type="submit" name="add_tuteur">Ajouter Tuteur</button>
    </form>

    <form method="POST" id="form_eleve" style="display:<?php echo ($typeActeur=="eleve")?'block':'none'; ?>;">
        <h2>Ajouter Élève</h2>
        Nom: <input type="text" name="nom_eleve" required><br>
        Matières:
        <select name="matiere_eleve[]" multiple required>
            <?php foreach($matieres_dispo as $m) echo "<option value='$m'>$m</option>"; ?>
        </select><br>
        Niveau:
        <select name="niveau_eleve[]" multiple required>
            <?php foreach($niveaux_dispo as $n) echo "<option value='$n'>$n</option>"; ?>
        </select><br>
        Disponibilités:<br>
        <?php foreach($jours as $j): ?>
            <b><?php echo $j; ?></b><br>
            <?php foreach($horaires as $h): ?>
                <input type="checkbox" name="dispo_eleve[<?php echo $j; ?>][]" value="<?php echo $h; ?>"> <?php echo $h; ?><br>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <button type="submit" name="add_eleve">Ajouter Élève</button>
    </form>

    <h2>Résultats Matchmaking</h2>
    <pre>
        <?php
            foreach($eleves as $eleve){
                echo "Élève: {$eleve['nom']} (" . implode(', ',$eleve['matieres']) . ", {$eleve['niveau']})\n";
                $matches = matcherTuteurs($eleve,$tuteurs);
                if(empty($matches)) echo "- Aucun tuteur disponible.\n";
                else {
                    foreach($matches as $m){
                        $communes = !empty($m['disponibilites_communes']) ? implode(', ',$m['disponibilites_communes']) : 'Aucun';
                        echo "- Tuteur: {$m['tuteur']} | Créneaux communs: $communes | Score: {$m['score']}%\n";
                    }
                }
                echo "\n";
            }
        ?>
    </pre>
</body>
</html>
