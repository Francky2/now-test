<?php
    function getTuteurs($pdo){
        $tuteurs = [];
        $stmt = $pdo->query("SELECT * FROM tuteurs");
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            $t_id = $row['id'];

            $mStmt = $pdo->prepare("SELECT matiere FROM tuteurs_matieres WHERE tuteur_id=?");
            $mStmt->execute([$t_id]);
            $matieres = $mStmt->fetchAll(PDO::FETCH_COLUMN);

            $nStmt = $pdo->prepare("SELECT niveau FROM tuteurs_niveaux WHERE tuteur_id=?");
            $nStmt->execute([$t_id]);
            $niveaux = $nStmt->fetchAll(PDO::FETCH_COLUMN);

            $dStmt = $pdo->prepare("SELECT jour,debut,fin FROM tuteurs_disponibilites WHERE tuteur_id=?");
            $dStmt->execute([$t_id]);
            $dispos = $dStmt->fetchAll(PDO::FETCH_ASSOC);

            $tuteurs[] = [
                'id' => $t_id,
                'nom' => $row['nom'],
                'matieres' => $matieres,
                'niveaux' => $niveaux,
                'disponibilites' => $dispos
            ];
        }
        return $tuteurs;
    }

    function getEleves($pdo){
        $eleves = [];
        $stmt = $pdo->query("SELECT * FROM eleves");
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            $e_id = $row['id'];

            $mStmt = $pdo->prepare("SELECT matiere FROM eleves_matieres WHERE eleve_id=?");
            $mStmt->execute([$e_id]);
            $matieres = $mStmt->fetchAll(PDO::FETCH_COLUMN);

            $dStmt = $pdo->prepare("SELECT jour,debut,fin FROM eleves_disponibilites WHERE eleve_id=?");
            $dStmt->execute([$e_id]);
            $dispos = $dStmt->fetchAll(PDO::FETCH_ASSOC);

            $eleves[] = [
                'id' => $e_id,
                'nom' => $row['nom'],
                'niveau' => $row['niveau'],
                'matieres' => $matieres,
                'disponibilites' => $dispos
            ];
        }
        return $eleves;
    }

    function dispoCommune($eleveSlots, $tuteurSlots) {
        $communes = [];
        foreach($eleveSlots as $e) {
            foreach($tuteurSlots as $t) {
                if($e['jour'] === $t['jour']) {
                    $start = max(intval($e['debut']), intval($t['debut']));
                    $end = min(intval($e['fin']), intval($t['fin']));
                    if($start < $end) {
                        $communes[] = "{$e['jour']} {$start}h-{$end}h";
                    }
                }
            }
        }
        return $communes;
    }

    function matcherTuteurs($eleve, $tuteurs){
        $matches = [];
        foreach($tuteurs as $t){
            $commonDispo = dispoCommune($eleve['disponibilites'], $t['disponibilites']);
            if(empty($commonDispo)) continue; 

            $score = 0;

            $commonMat = array_intersect($eleve['matieres'], $t['matieres']);
            if(!empty($commonMat)) $score += 40;

            if(in_array($eleve['niveau'], $t['niveaux'])) $score += 30;

            if(!empty($commonDispo)) $score += 30;

            $matches[] = [
                'tuteur' => $t['nom'],
                'disponibilites_communes' => $commonDispo,
                'score' => $score
            ];
        }
        usort($matches, fn($a,$b)=>$b['score']-$a['score']);
        return $matches;
    }
?>
