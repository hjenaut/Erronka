<?php
session_start();

include("php/conexion.php");

if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: index.html");
    exit();
}

$id_ba = $_SESSION['id_banatzaile'];
$seccion = isset($_GET['seccion']) ? $_GET['seccion'] : 'entregak';
?>

<?php
function lortuHasieraXMLtik($fitxategia) {
    $hasieraLat = 43.3128;
    $hasieraLon = -1.9750;

    if (file_exists($fitxategia)) {
        $xml = simplexml_load_file($fitxategia);
        if ($xml && isset($xml->start)) {
            $lat = floatval($xml->start['lat']);
            $lon = floatval($xml->start['lon']);

            if (!is_nan($lat) && !is_nan($lon)) {
                $hasieraLat = $lat;
                $hasieraLon = $lon;
            }
        }
    }

    return [$hasieraLat, $hasieraLon];
}
?>
<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orri nagusia - pakAG</title>
    
    <link rel="stylesheet" href="css/styles.css?v=2.6">
    <link rel="icon" type="image/png" href="img/logo2.png">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    
    <style>
        .dashboard-edukiontzia { padding: 20px; max-width: 1300px; margin: auto; padding-bottom: 100px; }
        
        #mapaEdukiontzia { 
            display: flex; height: 75vh; background: #fff; border-radius: 12px; border: 1px solid #ddd; 
            overflow: hidden; margin-top: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); position: relative; z-index: 10; 
        }
        
        #mapa { width: 75%; height: 100%; z-index: 1; }
        
        #panela { 
            width: 25%; padding: 20px; background: #fdfdfd; overflow-y: auto; 
            border-left: 1px solid #eee; display: flex; flex-direction: column; 
        }
        
        .datu-taula { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; }
        .datu-taula th { background-color: #3498db; color: white; padding: 15px; text-align: left; font-weight: 600; }
        .datu-taula td { padding: 12px 15px; border-bottom: 1px solid #eee; }
        .datu-taula tr:hover { background-color: #f9f9f9; }

        .txapa-eginda { background: #2ecc71; color: white; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
        .txapa-gabea { background: #e74c3c; color: white; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }

        .egoera-formularioa { display: flex; gap: 8px; align-items: center; }
        .egoera-formularioa input[type="text"] { padding: 6px; border: 1px solid #ccc; border-radius: 4px; width: 180px; }
        .btn-gorde { background: #2ecc71; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; }

        .ekintza-sarea { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 15px; }
        .btn-mapa-kolorea { padding: 12px; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 0.9rem; transition: all 0.2s ease; }
        .btn-urdina { background: #3498db; }
        .btn-morea { background: #9b59b6; }
        .btn-laranja { background: #e67e22; }

        #zerrenda { list-style: none; padding: 0; margin: 0; }
        #zerrenda li { 
            background: #fff; margin-bottom: 8px; padding: 12px; border-radius: 6px; 
            border: 1px solid #eee; font-size: 0.85rem; border-left: 5px solid #3498db;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        #info-panela { 
            margin-top: auto; padding: 15px; background: #f1f3f5; border-radius: 8px; 
            font-size: 0.9rem; border: 1px solid #dee2e6; font-weight: bold; color: #495057; 
        }

        @media (max-width: 768px) {
            #mapaEdukiontzia { flex-direction: column; height: auto; }
            #mapa { width: 100%; height: 400px; }
            #panela { width: 100%; border-left: none; }
            .datu-taula thead { display: none; }
            .datu-taula tr { display: block; border: 1px solid #eee; margin-bottom: 15px; padding: 15px; border-radius: 12px; }
            .datu-taula td { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f9f9f9; width: 100%; }
            .datu-taula td::before { content: attr(data-label); font-weight: bold; color: #3498db; }
            .egoera-formularioa { flex-direction: column; }
            .egoera-formularioa input[type="text"], .egoera-formularioa select { width: 100%; }
        }
    </style>
</head>
<body class="dashboard-gorputza">

<header class="goiburua-nagusia">
    <div class="goiburua-ezkerra"><img src="img/logo.png" alt="Logo" class="logotipoa"></div>
    <div class="goiburua-eskubia">
        <div class="erabiltzaile-menua">
            <button class="erabiltzaile-btn" id="menuBotoia">👤 Kaixo, <?= htmlspecialchars($_SESSION['erabiltzailea']); ?></button>
            <div class="dropdown-edukia" id="erabiltzaileDropdown">
                <a href="konfigurazioa.php">⚙️ Konfigurazioa</a>
                <a href="php/logout.php" style="color: #e74c3c;">🚪 Saioa itxi</a>
            </div>
        </div>
    </div>
</header>

<div class="goiko-kontrolak">
    <form action="dashboard.php" method="GET">
        <select name="seccion" class="menu-hautatzailea" onchange="this.form.submit()">
            <option value="entregak" <?= ($seccion == 'entregak') ? 'selected' : '' ?>>📦 Gaurko Entregak</option>
            <option value="historiala" <?= ($seccion == 'historiala') ? 'selected' : '' ?>>📜 Historiala</option>
            <option value="mapa" <?= ($seccion == 'mapa') ? 'selected' : '' ?>>🗺️ Mapa </option>
        </select>
    </form>
</div>

<div class="dashboard-edukiontzia">

    <?php if ($seccion == 'entregak'): ?>
        <h2>📦 Bidalketa Pendienteak (Esleituta / Bidean)</h2>
        <div class="taula-wrapper">
            <table class="datu-taula">
                <thead>
                    <tr><th>Pakete ID</th><th>Bezeroa</th><th>Herria</th><th>Helbidea</th><th>Egoera Aldatu & Oharra</th></tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.ID_P, b.izena, b.abizena, p.helbidea, p.herria, e.egoera, e.ID_E FROM Paketea p JOIN Entrega e ON p.Entrega_ID_E = e.ID_E JOIN Bezeroa b ON p.Bezeroa_ID_Be = b.ID_Be WHERE e.Banatzailea_ID_Ba = ? AND (e.egoera = 'esleituta' OR e.egoera = 'Bidean')";
                    $stmt = $conn->prepare($sql); $stmt->bind_param("i", $id_ba); $stmt->execute();
                    $resultado = $stmt->get_result();
                    while($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td data-label="Pakete ID"><strong>#<?= $row['ID_P'] ?></strong></td>
                            <td data-label="Bezeroa"><?= htmlspecialchars($row['izena']." ".$row['abizena']) ?></td>
                            <td data-label="Herria"><?= htmlspecialchars($row['herria']) ?></td>
                            <td data-label="Helbidea"><?= htmlspecialchars($row['helbidea']) ?></td>
                            <td data-label="Ekintza">
                                <form action="php/egoera_eguneratu.php" method="POST" class="egoera-formularioa">
                                    <input type="hidden" name="id_entrega" value="<?= $row['ID_E'] ?>">
                                    <select name="nuevo_estado" class="egoera-select">
                                        <option value="esleituta" <?= ($row['egoera']=='esleituta')?'selected':'' ?>>Esleituta</option>
                                        <option value="Bidean" <?= ($row['egoera']=='Bidean')?'selected':'' ?>>Bidean</option>
                                        <option value="Entregatuta">Entregatuta</option>
                                        <option value="Entregatu gabe">Entregatu gabe</option>
                                    </select>
                                    <input type="text" name="mezua" placeholder="Oharra (aukerakoa)...">
                                    <button type="submit" class="btn-gorde">Gorde</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($seccion == 'historiala'): ?>
        <h2>📜 Historiala</h2>
        <div class="taula-wrapper">
            <table class="datu-taula">
                <thead>
                    <tr><th>Pakete ID</th><th>Bezeroa</th><th>Herria</th><th>Helbidea</th><th>Mezua / Oharra</th><th>Egoera</th></tr>
                </thead>
                <tbody>
                    <?php
                    $sql_h = "SELECT p.ID_P, b.izena, b.abizena, p.helbidea, p.herria, e.egoera, e.mezua FROM Paketea p JOIN Entrega e ON p.Entrega_ID_E = e.ID_E JOIN Bezeroa b ON p.Bezeroa_ID_Be = b.ID_Be WHERE e.Banatzailea_ID_Ba = ? AND (e.egoera = 'Entregatuta' OR e.egoera = 'Entregatu gabe') ORDER BY e.ID_E DESC";
                    $stmt_h = $conn->prepare($sql_h); $stmt_h->bind_param("i", $id_ba); $stmt_h->execute();
                    $res_h = $stmt_h->get_result();
                    while($row = $res_h->fetch_assoc()): 
                        $clase = ($row['egoera'] == 'Entregatuta') ? 'txapa-eginda' : 'txapa-gabea';
                    ?>
                        <tr>
                            <td data-label="Pakete ID">#<?= $row['ID_P'] ?></td>
                            <td data-label="Bezeroa"><?= htmlspecialchars($row['izena']." ".$row['abizena']) ?></td>
                            <td data-label="Herria"><?= htmlspecialchars($row['herria']) ?></td>
                            <td data-label="Helbidea"><?= htmlspecialchars($row['helbidea']) ?></td>
                            <td data-label="Mezua"><em style="color: #666; font-size: 0.85rem;"><?= htmlspecialchars($row['mezua'] ?? '-') ?></em></td>
                            <td data-label="Egoera"><span class="<?= $clase ?>"><?= ($row['egoera'] == 'Entregatuta') ? 'ENTREGATUA' : 'ENTREGATU GABE' ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($seccion == 'mapa'): ?>
        <h2>🗺️ Ibilbide Optimizatua</h2>
        <div id="mapaEdukiontzia">
            <div id="mapa"></div>
            <div id="panela">
                <div class="ekintza-sarea">
                    <button class="btn-mapa-kolorea btn-urdina" onclick="enableStartMode()">🚀 Hasiera</button>
                    <button class="btn-mapa-kolorea btn-urdina" onclick="exportXML()">⬇️ XML</button>
                </div>
                <ul id="zerrenda"></ul>
                <hr style="margin: 15px 0;">
                <button class="btn-mapa-kolorea btn-morea" style="width:100%; margin-bottom:8px;" onclick="calcRoute()">📍 Kalkulatu Ibilbidea</button>
                <button class="btn-mapa-kolorea btn-laranja" style="width:100%;" onclick="optimizeRoute()">🔄 Optimizatu Ordena</button>
                <div id="info-panela">Prestatzen...</div>
            </div>
        </div>
        
        <?php
        $sql_m = "SELECT p.helbidea, p.herria, p.ID_P FROM Paketea p JOIN Entrega e ON p.Entrega_ID_E = e.ID_E WHERE e.Banatzailea_ID_Ba = ? AND (e.egoera = 'esleituta' OR e.egoera = 'Bidean')";
        $stmt_m = $conn->prepare($sql_m); $stmt_m->bind_param("i", $id_ba); $stmt_m->execute();
        $res_m = $stmt_m->get_result();
        $direcciones = [];
        while($r = $res_m->fetch_assoc()) { 
            $direcciones[] = ["full_addr" => $r['helbidea'].", ".$r['herria'].", Spain", "short_name" => $r['helbidea'], "id" => $r['ID_P']]; 
        }
        ?>
        <?php
        list($startLat, $startLon) = lortuHasieraXMLtik("ruta_pakAG.xml");
        ?>
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
        <script>
            const dbData = <?php echo json_encode($direcciones); ?>;
            let map, route = null, points = [], markers = [], names = [], startPoint = [<?= $startLat ?>, <?= $startLon ?>], startMarker;
            async function initMap() {
                map = L.map("mapa").setView(startPoint, 13);
                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png").addTo(map);
                
                startMarker = L.marker(startPoint, {
                    icon: L.divIcon({ className: '', html: `<div style="font-size:26px">🏠</div>`, iconSize: [30, 30], iconAnchor: [15, 15] })
                }).addTo(map).bindPopup("Biltegia");

                for (let i = 0; i < dbData.length; i++) {
                    await geocodeAddress(dbData[i]);
                    if (i < dbData.length - 1) await new Promise(r => setTimeout(r, 1000));
                }
                document.getElementById("info-panela").innerHTML = `✅ <b>${points.length}</b> pakete kokatuta.`;
                if(markers.length > 0) map.fitBounds(new L.featureGroup([startMarker, ...markers]).getBounds().pad(0.2));
            }

            async function geocodeAddress(item) {
                const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(item.full_addr)}&limit=1`;
                try {
                    let res = await fetch(url); let data = await res.json();
                    if (data[0]) {
                        const lat = parseFloat(data[0].lat), lon = parseFloat(data[0].lon);
                        points.push([lon, lat]); names.push(`[${item.id}] ${item.short_name}`);
                        
                        const m = L.marker([lat, lon], {
                            icon: L.divIcon({ className: '', html: `<div style="font-size:22px">📦</div>`, iconSize: [25, 25], iconAnchor: [12, 12] })
                        }).addTo(map).bindPopup(item.short_name);
                        markers.push(m); renderList();
                    }
                } catch (e) { console.log(e); }
            }

            function renderList() {
                document.getElementById("zerrenda").innerHTML = names.map((n, i) => `<li><strong>${i+1}.</strong> ${n}</li>`).join('');
            }

            async function calcRoute() {
                const coords = [[startPoint[1], startPoint[0]], ...points];
                try {
                    const res = await fetch("https://api.openrouteservice.org/v2/directions/driving-car/geojson", {
                        method: "POST",
                        headers: { 
                            "Authorization": "eyJvcmciOiI1YjNjZTM1OTc4NTExMTAwMDFjZjYyNDgiLCJpZCI6ImNmMTVhMDhlZWViMjQzNjQ5MzQ5YmRiZTUyZjVhMTkxIiwiaCI6Im11cm11cjY0In0=", 
                            "Content-Type": "application/json" 
                        },
                        body: JSON.stringify({ coordinates: coords })
                    });
                    const data = await res.json();
                    if (route) map.removeLayer(route);
                    route = L.geoJSON(data, { style: { color: '#9b59b6', weight: 6, opacity: 0.8 } }).addTo(map);
                    map.fitBounds(route.getBounds().pad(0.1));
                } catch(e) { console.error(e); }
            }

            function optimizeRoute() {
                if (points.length < 2) return;
                const dist = (a, b) => Math.hypot(a[0]-b[0], a[1]-b[1]);
                let p = [...points], n = [...names], optP = [], optN = [], curr = [startPoint[1], startPoint[0]];
                while(p.length > 0) {
                    let b = 0, minD = dist(curr, p[0]);
                    for(let i=1; i<p.length; i++) { let d = dist(curr, p[i]); if(d < minD) { minD = d; b = i; } }
                    curr = p[b]; optP.push(p.splice(b, 1)[0]); optN.push(n.splice(b, 1)[0]);
                }
                points = optP; names = optN; renderList(); calcRoute();
            }

            function exportXML() {
                let xml = `<?xml version="1.0" encoding="UTF-8"?>\n<route>\n<start lat="${startPoint[0]}" lon="${startPoint[1]}"/>\n`;
                points.forEach((p, i) => xml += `<point label="${names[i]}" lat="${p[1]}" lon="${p[0]}"/>\n`);
                xml += `</route>`;
                const a = document.createElement("a"); a.href = URL.createObjectURL(new Blob([xml], {type: "text/xml"})); a.download = "ruta_pakAG.xml"; a.click();
            }

            function enableStartMode() { 
                document.getElementById("info-panela").innerHTML = "🖱️ Klik mapan hasiera aldatzeko.";
                map.once("click", e => { 
                    startPoint = [e.latlng.lat, e.latlng.lng]; 
                    startMarker.setLatLng(startPoint); 
                    document.getElementById("info-panela").innerHTML = "🚀 Hasiera ezarrita.";
                }); 
            }

            window.onload = initMap;
        </script>
    <?php endif; ?>
</div>

<footer class="oina-nagusia">
    <div class="oina-ezkerra">
        <p style="margin:0;">© 2026 pakAG - Eskubide guztiak erreserbatuta.</p>
    </div>
    <div class="oina-eskubia">
        <p style="margin:0;">Kontaktua: info@pakag.com | +34 943 00 00 00</p>
    </div>
</footer>

<script>
    const menuBtn = document.getElementById('menuBotoia');
    const dropdown = document.getElementById('erabiltzaileDropdown');
    if(menuBtn) menuBtn.onclick = (e) => { e.stopPropagation(); dropdown.classList.toggle('show'); };
    window.onclick = () => dropdown.classList.remove('show');
</script>

</body>
</html>