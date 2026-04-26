<?php
session_start();
if(empty($_SESSION)){
    header("Location: index.php");
    exit();
}

function formatDuree($dureeDecimal) {
    $heures = floor($dureeDecimal);
    $minutes = round(($dureeDecimal - $heures) * 60);
    return sprintf("%dh%02d", $heures, $minutes);
}

require_once 'pdo.php';
$pdo = connecter_db();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Aéroclub - Userboard</title>
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box; 
        }

        body {
            font-family: Arial, sans-serif;
            color: #312323;
            min-height: 100vh;
            background-color: rgb(149, 149, 149);
        }

        footer {
            color: rgb(255, 255, 255);
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: rgb(61, 64, 64);
        }

        article.centre {
            min-height: calc(100vh - 150px);
            padding-bottom: 100px;
        }

        .global-section {
            background: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .content-block {
            margin-bottom: 0;
        }

        .section-divider {
            margin: 2.5rem 0;
            border: 0;
            border-top: 2px solid rgb(192, 194, 195);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .info-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .info-value.success {
            color: #28a745;
        }

        .info-value.warning {
            color: #ffc107;
        }

        .info-value.danger {
            color: #dc3545;
        }

        .info-sublabel {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background:rgb(232, 232, 234);
            border-radius: 8px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #007bff;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }

        .table-section {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .alert-custom {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .alert-custom.warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            color: #856404;
        }

        .alert-custom.danger {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg py-3" style="background-color:rgb(61, 64, 64);">
        <div class="container-fluid">
            <div class="bandeau_logo ps-3">
                <img src="photos/Logo.png" alt="Logo de l'aéroclub" style="max-height: 50px;">
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto align-items-center"> 
                    <a href="user.php" class="nav-link text-light me-3">Accueil</a>
                    <a href="vols.php" class="nav-link text-light me-3">Vols</a>
                    <?php
                        if($_SESSION['role'] != "utilisateur"){
                            $stmt = $pdo->query("SELECT id, nom, prenom FROM membres ORDER BY nom, prenom");
                            $membres = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            echo '
                            <a href="admin.php" class="nav-link text-light me-3">Gestion</a>
                            <div class="me-3">
                                <form id="formMembre" method="POST" action="vols.php">
                                    <input type="hidden" name="id_membre" id="id_membre">

                                    <div class="position-relative" style="width:300px;">
                                        <input type="text" class="form-control" id="searchMembre" 
                                            placeholder="Rechercher un membre" autocomplete="off">

                                        <ul id="listeMembres" 
                                            class="list-group position-absolute w-100 shadow-sm"
                                            style="max-height:200px; overflow-y:auto; display:none; z-index:1000;">
                                            <!-- items ajoutés en JS -->
                                        </ul>
                                    </div>
                                </form>
                            </div>
                            ';
                        }
                    ?>
                    <a href="index.php" class="btn btn-light me-3">Déconnexion</a> 
                </div>
            </div>
        </div>
    </nav>

    <article class="centre">
        <div class="container py-5">

        <?php
            $id_membre = $_SESSION['id'] ?? 0;

            // Solde du compte
            $stmt = $pdo->prepare("SELECT solde_compte, nom, prenom FROM membres WHERE id = :id_membre");
            $stmt->execute(['id_membre' => $id_membre]);
            $membre = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$membre){
                echo "<div class='alert alert-danger '\">
                <span><strong>⚠</strong> Cet utilisateur n'existe pas.</span>
                </div>";
                echo '     </div>
                        </div>
                    </article>

                    <footer>
                        © 2025 Aéroclub - Tous droits réservés
                    </footer>

                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
                            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
                            crossorigin="anonymous"></script>
                </body>
                </html>';
                return;
            }
            $solde = $membre['solde_compte'];
            $nom_complet = $membre['prenom'] . ' ' . $membre['nom'];

            // Dernière cotisation payée
            $stmt = $pdo->prepare("
                SELECT date_fin 
                FROM cotisations 
                WHERE id_membre = :id_membre AND statut = 'paye' 
                ORDER BY date_fin DESC 
                LIMIT 1
            ");
            $stmt->execute(['id_membre' => $id_membre]);
            $cotisation = $stmt->fetchColumn();

            // Dernière opération (recharge ou débit)
            $stmt = $pdo->prepare("
                SELECT montant, type, date_operation 
                FROM operations 
                WHERE id_membre = :id_membre 
                ORDER BY date_operation DESC 
                LIMIT 1
            ");
            $stmt->execute(['id_membre' => $id_membre]);
            $operation = $stmt->fetch(PDO::FETCH_ASSOC);

            // Statistiques de vol
            $stmt = $pdo->prepare("
                SELECT 
                    SUM(CASE WHEN MONTH(date_vol) = MONTH(CURRENT_DATE) THEN duree ELSE 0 END) AS heures_mois,
                    SUM(CASE WHEN YEAR(date_vol) = YEAR(CURRENT_DATE) THEN duree ELSE 0 END) AS heures_annee,
                    SUM(duree) AS heures_total,
                    COUNT(CASE WHEN MONTH(date_vol) = MONTH(CURRENT_DATE) THEN 1 END) AS vols_mois
                FROM vols 
                WHERE id_pilote = :id_membre AND statut = 'terminé'
            ");
            $stmt->execute(['id_membre' => $id_membre]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);

            // Alertes solde
            if ($solde < 0) {
                echo "
                <div class='alert-custom danger'>
                    <strong>⚠️ Attention :</strong> Votre solde est négatif (" . number_format($solde, 2, ',', ' ') . "€). Veuillez recharger votre compte.
                </div>";
            } elseif ($solde == 0) {
                echo "
                <div class='alert-custom danger'>
                    <strong>⚠️ Attention :</strong> Votre solde est nul (" . number_format($solde, 2, ',', ' ') . "€). Veuillez recharger votre compte.
                </div>";
            } elseif ($solde < 150) {
                echo "
                <div class='alert-custom warning'>
                    <strong>⚠️ Attention :</strong> Votre solde est faible (" . number_format($solde, 2, ',', ' ') . "€). Pensez à recharger votre compte.
                </div>";
            }
            ?>

            <!-- Zone globale unique -->
            <div class="global-section">

                <!-- Bienvenue -->
                <div class="mb-4">
                    <h1 class="text-black mb-2">Bienvenue, <?= htmlspecialchars($nom_complet) ?></h1>
                </div>
                <hr class="section-divider">

                <!-- Mon compte -->
                <div class="content-block">
                    <h2 class="section-title">Mon compte</h2>
                    <div class="info-grid">
                        <?php
                        $aujourdhui = date('Y-m-d');
                        $cotisation_valide = ($cotisation >= $aujourdhui); // true si la cotisation est encore valide
                        ?>
                        <div class="info-item">
                            <span class="info-label">Cotisation annuelle</span>
                            <span class="info-value <?= $cotisation_valide ? 'success' : 'danger' ?>">
                                <?= $cotisation_valide ? '✓ À jour' : 'Expirée' ?>
                            </span>
                            <span class="info-sublabel">Valide jusqu'au <?= htmlspecialchars($cotisation) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Solde disponible</span>
                            <span class="info-value <?= ($solde <= 0) ? 'danger' : (($solde < 150) ? 'warning' : 'success') ?>">
                                <?= number_format($solde, 2, ',', ' ') ?> €
                            </span>
                            <?php if ($operation): ?>
                            <span class="info-sublabel">Dernière opération : <?= htmlspecialchars($operation['date_operation']) ?> (<?= htmlspecialchars($operation['type']) ?> <?= number_format($operation['montant'], 2, ',', ' ') ?> €)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <hr class="section-divider">

                <!-- Mes statistiques -->
                <div class="content-block">
                    <h2 class="section-title">Mes statistiques de vol</h2>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-value"><?= formatDuree($stats['heures_mois']) ?></div>
                            <div class="stat-label">Ce mois</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?= formatDuree($stats['heures_annee']) ?></div>
                            <div class="stat-label">Cette année</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?= formatDuree($stats['heures_total']) ?></div>
                            <div class="stat-label">Total</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?= $stats['vols_mois'] ?></div>
                            <div class="stat-label">Vols ce mois</div>
                        </div>
                    </div>
                </div>


                <hr class="section-divider">

                <?php
                // Récupérer les 5 derniers vols du membre
                $stmt = $pdo->prepare("
                    SELECT v.date_vol, v.duree, v.type_vol, v.cout, a.immatriculation, a.modele
                    FROM vols v
                    JOIN avions a ON v.id_avion = a.id
                    WHERE v.id_pilote = :id_membre AND v.statut = 'terminé'
                    ORDER BY v.date_vol DESC
                    LIMIT 5
                ");
                $stmt->execute(['id_membre' => $id_membre]);
                $dernier_vols = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <!-- Mes derniers vols -->
                <div class="content-block">
                    <h2 class="section-title">Mes derniers vols</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Avion</th>
                                    <th>Durée</th>
                                    <th>Type</th>
                                    <th class="text-end">Coût</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dernier_vols as $vol): ?>
                                    <tr>
                                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($vol['date_vol']))) ?></td>
                                        <td><?= htmlspecialchars($vol['immatriculation']) ?></td>
                                        <td><?= formatDuree($vol['duree']) ?></td>
                                        <td><?= ucfirst(htmlspecialchars($vol['type_vol'])) ?></td>
                                        <td class="text-end"><?= number_format($vol['cout'], 2, ',', ' ') ?> €</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3">
                        <a href="vols.php" class="btn btn-primary">Voir tous mes vols</a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <footer>
        © 2025 Aéroclub - Tous droits réservés
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
            crossorigin="anonymous"></script>

<script>

const membres = <?= json_encode($membres) ?>;

const input = document.getElementById("searchMembre");
const list = document.getElementById("listeMembres");
const hiddenField = document.getElementById("id_membre");
const form = document.getElementById("formMembre");

// Affiche tous les membres
function showList(filtered = membres) {
list.innerHTML = "";
filtered.forEach(m => {
let li = document.createElement("li");
li.className = "list-group-item list-group-item-action";
li.textContent = m.prenom + " " + m.nom;
li.dataset.id = m.id;

li.onclick = function() {
hiddenField.value = this.dataset.id;
form.submit();
};

list.appendChild(li);
});
list.style.display = "block";
}

// Filtrage en temps réel
input.addEventListener("input", function () {
const val = this.value.toLowerCase();
const filtered = membres.filter(m =>
(m.nom + " " + m.prenom).toLowerCase().includes(val)
);
showList(filtered);
});

// Affiche la liste au focus
input.addEventListener("focus", () => showList());

// Clique en dehors → fermer
document.addEventListener("click", (e) => {
if (!e.target.closest("#searchMembre")) {
list.style.display = "none";
}
});


</script>

</body>
</html>