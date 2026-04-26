<?php
session_start();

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

require_once 'pdo.php';
$pdo = connecter_db();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Mes Vols - Aéroclub</title>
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

        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .filters-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #e7f3ff;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }

        .stat-box {
            text-align: center;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #007bff;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 0.3rem;
        }

        .table-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .badge-type {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
            border-radius: 4px;
            font-weight: 600;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .filter-input {
            max-width: 200px;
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
            if(isset($_POST['id_membre'])){
                $id_membre = $_POST['id_membre'];
            }

            $stmt = $pdo->prepare("SELECT * FROM membres WHERE id = :id_membre");
            $stmt->execute(['id_membre' => $id_membre]);
            $membre = $stmt->fetch();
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

            $stmt = $pdo->prepare("
            SELECT 
                SUM(duree) AS heures_totales,
                COUNT(*) AS nombre_vols,
                SUM(cout) AS cout_total,
                AVG(duree) AS duree_moyenne
            FROM vols
            WHERE id_pilote = :id_membre
            AND statut = 'terminé'
            ");
            $stmt->execute(['id_membre' => $id_membre]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare("
            SELECT 
                v.date_vol,
                a.immatriculation,
                v.duree,
                v.type_vol,
                i.nom AS instructeur_nom,
                i.prenom AS instructeur_prenom,
                v.cout
            FROM vols v
            LEFT JOIN avions a ON v.id_avion = a.id
            LEFT JOIN membres i ON v.id_instructeur = i.id
            WHERE v.id_pilote = :id_membre
            ORDER BY v.date_vol DESC, v.heure_depart DESC
            ");

            $stmt->execute(['id_membre' => $id_membre]);
            $vols = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <!-- Zone globale -->
            <div class="global-section">

                <h1 class="mb-2">Mes vols</h1>
                <hr class="section-divider">
                
                <!-- Résumé statistiques -->
                <div class="stats-summary">
                    <div class="stat-box">
                        <div class="stat-value"><?php echo(formatDuree($stats['heures_totales'])); ?></div>
                        <div class="stat-label">Heures totales</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value"><?php echo($stats['nombre_vols']); ?></div>
                        <div class="stat-label">Nombre de vols</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value"><?php echo number_format($stats['cout_total'], 2, ',', ' ') . " €"; ?></div>
                        <div class="stat-label">Coût total</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-value"><?php echo(formatDuree($stats['duree_moyenne'])); ?></div>
                        <div class="stat-label">Durée moyenne</div>
                    </div>
                </div>

                <h2 class="section-title">📋 Historique des vols</h2>

    <!-- Filtres -->
    <div class="filters-section mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold">Date de début</label>
                <input type="date" class="form-control" id="dateDebut">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Date de fin</label>
                <input type="date" class="form-control" id="dateFin">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Avion</label>
                <select class="form-select" id="filtreAvion">
                    <option value="">Tous</option>
                    <option value="F-ABC1">F-ABC1</option>
                    <option value="F-ABC2">F-ABC2</option>
                    <option value="F-XYZ1">F-XYZ1</option>
                    <option value="F-ULM3">F-ULM3</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Type</label>
                <select class="form-select" id="filtreType">
                    <option value="">Tous</option>
                    <option value="local">Local</option>
                    <option value="navigation">Navigation</option>
                    <option value="instruction">Instruction</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Recherche</label>
                <input type="text" class="form-control" id="searchInput" placeholder="Rechercher...">
            </div>
        </div>
    </div>

    <!-- Tableau -->
    <div class="table-responsive">
        <table class="table table-hover" id="tableVols">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Avion</th>
                    <th>Durée</th>
                    <th>Type</th>
                    <th>Instructeur</th>
                    <th class="text-end">Coût</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($vols as $vol): ?>
                <tr 
                    data-avion="<?= strtolower($vol['immatriculation']) ?>"
                    data-type="<?= strtolower($vol['type_vol']) ?>"
                    data-date="<?= $vol['date_vol'] ?>"
                >
                    <td><?= date('d/m/Y', strtotime($vol['date_vol'])) ?></td>
                    <td><?= htmlspecialchars($vol['immatriculation']) ?></td>
                    <td><?= formatDuree($vol['duree']) ?></td>

                    <!-- Badge avec DATA-TYPE correct -->
                    <td>
                        <span class="badge <?= badgeType($vol['type_vol']) ?> badge-type">
                            <?= ucfirst($vol['type_vol']) ?>
                        </span>
                    </td>

                    <td>
                        <?= $vol['instructeur_nom'] 
                            ? htmlspecialchars($vol['instructeur_prenom'] . ' ' . $vol['instructeur_nom'])
                            : '-' ?>
                    </td>

                    <td class="text-end">
                        <?= number_format($vol['cout'], 2, ',', ' ') ?> €
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>
    </div>

</div>
</div>
</article>

<footer style="background:#3d4040;color:white;text-align:center;padding:20px;margin-top:60px;">
    © 2025 Aéroclub - Tous droits réservés
</footer>

<script>
function applyFilters() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const dateDebut = document.getElementById('dateDebut').value;
    const dateFin = document.getElementById('dateFin').value;
    const avion = document.getElementById('filtreAvion').value.toLowerCase();
    const type = document.getElementById('filtreType').value.toLowerCase();

    document.querySelectorAll('#tableVols tbody tr').forEach(row => {

        const rowText = row.innerText.toLowerCase();
        const rowDate = row.dataset.date;
        const rowAvion = row.dataset.avion;
        const rowType = row.dataset.type;

        let visible = true;

        if (search && !rowText.includes(search)) visible = false;
        if (dateDebut && rowDate < dateDebut) visible = false;
        if (dateFin && rowDate > dateFin) visible = false;
        if (avion && rowAvion !== avion) visible = false;
        if (type && rowType !== type) visible = false;

        row.style.display = visible ? "" : "none";
    });
}

document.getElementById('searchInput').addEventListener('input', applyFilters);
document.getElementById('dateDebut').addEventListener('change', applyFilters);
document.getElementById('dateFin').addEventListener('change', applyFilters);
document.getElementById('filtreAvion').addEventListener('change', applyFilters);
document.getElementById('filtreType').addEventListener('change', applyFilters);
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