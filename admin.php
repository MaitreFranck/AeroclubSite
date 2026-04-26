<?php
session_start();

require_once 'pdo.php';
$pdo = connecter_db();

$id_membre = $_SESSION['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT nom, prenom, droits_utilisateurs 
    FROM membres 
    WHERE id = :id_membre
");
$stmt->execute(['id_membre' => $id_membre]);
$membre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$membre || $_SESSION['role'] == "utilisateur") {
    header("Location: index.php");
    exit();
}

function formatDuree($dureeDecimal) {
    $heures = floor($dureeDecimal);
    $minutes = round(($dureeDecimal - $heures) * 60);
    return sprintf("%dh%02d", $heures, $minutes);
}

function badgeType($type) {
    switch ($type) {
        case 'local':
            return 'bg-success';
        case 'navigation':
            return 'bg-primary';
        case 'instruction':
            return 'bg-warning';
        default:
            return 'bg-secondary';
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Aéroclub - Adminboard</title>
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
            border-top: 2px solid #e9ecef;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .stat-item {
            text-align: center;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }

        .stat-item.success {
            border-left-color: #28a745;
        }

        .stat-item.warning {
            border-left-color: #ffc107;
        }

        .stat-item.info {
            border-left-color: #17a2b8;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 0.5rem;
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

        .alert-custom.info {
            background-color: #d1ecf1;
            border-left: 4px solid #17a2b8;
            color: #0c5460;
        }

        .alert-list {
            list-style: none;
            padding: 0;
            margin: 0.5rem 0 0 0;
        }

        .alert-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        .alert-list li:last-child {
            border-bottom: none;
        }

        .badge-custom {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
            border-radius: 4px;
            font-weight: 600;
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
                     ?>
                    <a href="index.php" class="btn btn-light me-3">Déconnexion</a> 
                </div>
            </div>
        </div>
    </nav>

    <article class="centre">
        <div class="container py-5">

            <?php

                switch ($membre['droits_utilisateurs']) {
                    case 'consulteur':
                        $badgeClass = 'bg-warning';
                        $badgeText = 'Consultant';
                        break;
                    case 'administrateur':
                        $badgeClass = 'bg-danger';
                        $badgeText = 'Administrateur';
                        break;
                    default:
                        $badgeClass = 'bg-secondary';
                        $badgeText = htmlspecialchars($membre['droits_utilisateurs']);
                }

                $sql = "
                SELECT m.id, m.nom, m.prenom, m.solde_compte,
                    c.date_fin
                FROM membres m
                LEFT JOIN cotisations c ON c.id_membre = m.id
                AND c.date_fin = (
                    SELECT MAX(date_fin)
                    FROM cotisations
                    WHERE id_membre = m.id
                )
                ORDER BY m.nom
            ";

            $stmt = $pdo->query($sql);
            $membres = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $urgents = [];
            $warnings = [];

            $today = new DateTime();

            foreach ($membres as $m) {

                $full = $m['prenom'] . " " . $m['nom'];
                $solde = (float)$m['solde_compte'];

                // --- Cotisation ---
                if ($m['date_fin']) {
                    $dateFin = new DateTime($m['date_fin']);
                    $diff = $today->diff($dateFin)->days;
                    $isPast = $dateFin < $today;
                } else {
                    $dateFin = null;
                    $isPast = true; // Pas de cotisation = Urgent
                    $diff = null;
                }

                // 🔴 URGENT
                if ($isPast) {
                    $jours = $diff ? $diff . " jours" : "???";
                    $urgents[] = "<strong>$full</strong> – Cotisation expirée depuis $jours";
                }
                if ($solde < 0) {
                    $urgents[] = "<strong>$full</strong> – Solde négatif (" . number_format($solde,2,',',' ') ." €)";
                }

                // 🟠 WARNING
                if (!$isPast && $diff <= 15) {
                    $warnings[] = "<strong>$full</strong> – Cotisation expire dans $diff jours";
                }
                if ($solde >= 0 && $solde < 50) {
                    $warnings[] = "<strong>$full</strong> – Solde faible (" . number_format($solde,2,',',' ') ." €)";
                }
            }
            ?>

            <!-- Zone globale unique -->
            <div class="global-section">
            
                <!-- Bienvenue -->
                <div class="mb-4">
                    <h1 class="text-black mb-2">Tableau de bord de gestion</h1>
                    <p class="text-black-75">Bienvenue, <strong><?= htmlspecialchars($membre['prenom'] . " " . $membre['nom']) ?></strong> - <span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span></p>
                </div>

                <hr class="section-divider">

                <!-- Alertes importantes -->
                <div class="content-block">
                    <h2 class="section-title">🔔 Alertes et notifications</h2>

                    <?php if (!empty($urgents)): ?>
                    <div class="alert-custom danger">
                        <strong>⚠️ Urgent (<?= count($urgents) ?>)</strong>
                        <ul class="alert-list">
                            <?php foreach ($urgents as $u): ?>
                                <li><?= $u ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($warnings)): ?>
                    <div class="alert-custom warning">
                        <strong>⏰ À surveiller (<?= count($warnings) ?>)</strong>
                        <ul class="alert-list">
                            <?php foreach ($warnings as $w): ?>
                                <li><?= $w ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>

                <hr class="section-divider">


                <?php
                require_once 'pdo.php';
                $pdo = connecter_db();

                /* Membres actifs = membres dont la cotisation est valide */
                $sql = "
                    SELECT COUNT(*) AS actifs
                    FROM membres m
                    JOIN cotisations c ON c.id_membre = m.id
                    WHERE c.date_fin = (
                        SELECT MAX(date_fin) FROM cotisations WHERE id_membre = m.id
                    )
                    AND c.date_fin >= CURDATE()
                ";
                $statsActifs = $pdo->query($sql)->fetchColumn();

                /* Heures de vol ce mois */
                $sql = "
                    SELECT SUM(duree) 
                    FROM vols 
                    WHERE MONTH(date_vol) = MONTH(CURDATE())
                    AND YEAR(date_vol) = YEAR(CURDATE())
                ";
                $heuresMoisDecimal = (float)$pdo->query($sql)->fetchColumn();
                $heures = floor($heuresMoisDecimal);
                $minutes = round(($heuresMoisDecimal - $heures) * 60);
                $heuresMois = $heures . "h " . str_pad($minutes, 2, "0", STR_PAD_LEFT);

                /* Cotisations à renouveler = expirent dans 30 jours ou déjà expirées */
                $sql = "
                    SELECT COUNT(*)
                    FROM membres m
                    JOIN cotisations c ON c.id_membre = m.id
                    WHERE c.date_fin = (
                        SELECT MAX(date_fin) FROM cotisations WHERE id_membre = m.id
                    )
                    AND c.date_fin <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                ";
                $statsCotisations = $pdo->query($sql)->fetchColumn();

                /* Total des soldes */
                $sql = "SELECT SUM(solde_compte) FROM membres";
                $statsSoldes = number_format($pdo->query($sql)->fetchColumn(), 0, ',', ' ');

                /* Vols effectués ce mois */
                $sql = "
                    SELECT COUNT(*) 
                    FROM vols 
                    WHERE MONTH(date_vol) = MONTH(CURDATE())
                    AND YEAR(date_vol) = YEAR(CURDATE())
                ";
                $statsVols = $pdo->query($sql)->fetchColumn();

                /* Avions disponibles (statut = disponible) */
                $sql = "SELECT COUNT(*) FROM avions WHERE statut = 'disponible'";
                $statsAvions = $pdo->query($sql)->fetchColumn();
                ?>


                <!-- Vue d'ensemble -->
                <div class="content-block">
                    <h2 class="section-title">📊 Vue d'ensemble</h2>
                    <div class="stats-grid">

                        <div class="stat-item success">
                            <div class="stat-value"><?= $statsActifs ?></div>
                            <div class="stat-label">Membres actifs</div>
                        </div>

                        <div class="stat-item info">
                            <div class="stat-value"><?= $heuresMois ?></div>
                            <div class="stat-label">Heures de vol ce mois</div>
                        </div>

                        <div class="stat-item warning">
                            <div class="stat-value"><?= $statsCotisations ?></div>
                            <div class="stat-label">Cotisations à renouveler</div>
                        </div>

                        <div class="stat-item">
                            <div class="stat-value"><?= $statsSoldes ?>€</div>
                            <div class="stat-label">Total des soldes</div>
                        </div>

                        <div class="stat-item success">
                            <div class="stat-value"><?= $statsVols ?></div>
                            <div class="stat-label">Vols effectués ce mois</div>
                        </div>

                        <div class="stat-item info">
                            <div class="stat-value"><?= $statsAvions ?></div>
                            <div class="stat-label">Avions disponibles</div>
                        </div>

                    </div>
                </div>

                <hr class="section-divider">

                <!-- Activité récente -->

                <?php
                // Récupération de l'activité récente (vols, recharges, cotisations, nouveaux membres)
                $sql = "
                    (
                        SELECT 
                            v.date_vol AS date_event,
                            CONCAT(m.prenom, ' ', m.nom) AS membre,
                            'vol' AS type,
                            CONCAT(
                                a.immatriculation, ' - ',
                                FLOOR(v.duree), 'h',
                                LPAD(ROUND((v.duree - FLOOR(v.duree)) * 60), 2, '0'),
                                ' - ', v.type_vol
                            ) AS details,
                            v.cout AS montant
                        FROM vols v
                        JOIN membres m ON m.id = v.id_pilote
                        JOIN avions a ON a.id = v.id_avion
                        WHERE v.statut = 'termine'
                    )

                    UNION ALL

                    (
                        SELECT
                            o.date_operation AS date_event,
                            CONCAT(m.prenom, ' ', m.nom) AS membre,
                            'recharge' AS type,
                            o.libelle AS details,
                            o.montant AS montant
                        FROM operations o
                        JOIN membres m ON m.id = o.id_membre
                        WHERE o.type = 'credit'
                    )

                    UNION ALL

                    (
                        SELECT
                            c.date_debut AS date_event,
                            CONCAT(m.prenom, ' ', m.nom) AS membre,
                            'cotisation' AS type,
                            CONCAT('Cotisation', '') AS details,
                            c.montant AS montant
                        FROM cotisations c
                        JOIN membres m ON m.id = c.id_membre
                    )

                    UNION ALL

                    (
                        SELECT
                            m.created_at AS date_event,
                            CONCAT(m.prenom, ' ', m.nom) AS membre,
                            'nouveau' AS type,
                            'Nouveau membre inscrit' AS details,
                            NULL AS montant
                        FROM membres m
                    )

                    ORDER BY date_event DESC
                    LIMIT 20;
                ";

                $stmt = $pdo->query($sql);
                $activites = $stmt->fetchAll(PDO::FETCH_ASSOC);

                function badgeActivite($type) {
                    switch ($type) {
                        case 'vol':
                            return 'bg-success';
                        case 'recharge':
                            return 'bg-primary';
                        case 'cotisation':
                            return 'bg-warning';
                        case 'nouveau':
                            return 'bg-info';
                        default:
                            return 'bg-secondary';
                    }
                }
                ?>

                <div class="content-block">
                    <h2 class="section-title">🕒 Activité récente</h2>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Membre</th>
                                    <th>Type</th>
                                    <th>Détails</th>
                                    <th class="text-end">Montant</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php foreach ($activites as $act): ?>
                                    <tr>
                                        <td><?= date('d/m/Y H:i', strtotime($act['date_event'])) ?></td>
                                        <td><?= htmlspecialchars($act['membre']) ?></td>
                                        <td>
                                            <span class="badge <?= badgeActivite($act['type']) ?> badge-custom">
                                                <?= ucfirst($act['type']) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($act['details']) ?></td>
                                        <td class="text-end">
                                            <?php if ($act['montant'] === null): ?>
                                                -
                                            <?php else: ?>
                                                <?= ($act['type'] === 'recharge' ? '+' : '') . number_format($act['montant'], 2, ',', ' ') ?> €
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>
                </div>                    
                    <div class="text-end mt-3">
                        <a href="vols.php" class="btn btn-primary me-2">Voir tous les vols</a>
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
crossorigin="anonymous">
</script>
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
