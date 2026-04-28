<?php
session_start();
include("php/conexion.php");
if (!isset($_SESSION['erabiltzailea'])) { header("Location: index.html"); exit(); }

$id_banatzailea = $_SESSION['id_banatzaile'];

// Datuak jaso
$sql_kontua = "SELECT erabiltzailea, pasahitza FROM Kontua WHERE Banatzailea_ID_Ba = ?";
$stmt_kontua = $conn->prepare($sql_kontua);
$stmt_kontua->bind_param("i", $id_banatzailea);
$stmt_kontua->execute();
$erabiltzaile_datuak = $stmt_kontua->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Konfigurazioa - pakAG</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" type="image/png" href="img/logo2.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    /* 1. Egitura orokorra: Pantaila osoa aprobetxatu */
    html, body {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        background-color: #f8f9fa;
    }

    .konfig-inguratzailea {
        display: flex;
        justify-content: center;
        align-items: flex-start; 
        min-height: 100vh;
        padding: 40px 20px;
        box-sizing: border-box;
    }

    /* 2. Txartela: Handia eta garbia */
    .konfig-txartela {
        background: white;
        width: 100%;
        max-width: 550px; 
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        box-sizing: border-box;
    }

    /* 3. Testuak ezkutatu (Erroreak badira bakarrik erakutsi) */
    .errore-oharra, 
    .form-taldea p, 
    .laguntza-testua { 
        display: none; 
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    /* 4. Formularioa: Zutabeak eta tarteak */
    .form-lerroa { 
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 20px; 
        margin-bottom: 20px; 
    }

    .form-taldea label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        color: #444; 
        font-size: 14px; 
    }

    .form-taldea input { 
        width: 100%; 
        padding: 12px; 
        border: 1px solid #ddd; 
        border-radius: 10px; 
        box-sizing: border-box; 
        font-size: 16px; 
    }

    /* 5. Mugikorrerako doikuntza */
    @media (max-width: 600px) {
        .konfig-inguratzailea {
            padding: 20px 10px;
            align-items: flex-start;
        }

        .konfig-txartela { 
            width: 100%;
            max-width: 100%;
            border-radius: 0;
            padding: 25px 15px;
            box-shadow: none;
        }

        .form-lerroa { 
            grid-template-columns: 1fr; 
            gap: 15px;
        }

        h2 { font-size: 20px; }
        p { font-size: 14px; }
    }

    /* 6. Botoia: Urdina */
    .btn-gorde { 
        width: 100%; 
        padding: 16px; 
        background: #007BFF; 
        color: white; 
        border: none; 
        border-radius: 10px; 
        font-weight: bold; 
        font-size: 16px; 
        cursor: pointer;
    }

    .btn-utzi { 
        display: block; 
        text-align: center; 
        margin-top: 20px; 
        color: #007BFF; 
        text-decoration: none; 
    }

    .errore-kutxa-globala {
        display: none;
        background-color: #f8d7da;
        color: #721c24;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
        font-size: 14px;
    }
</style>
</head>
<body class="dashboard-body">

<div class="konfig-inguratzailea">
    <div class="konfig-txartela">
        <h2>⚙️ Profila Eguneratu</h2>
        <p>Segurtasunagatik, egiaztatu datu berriak ondo idatzi dituzula.</p>
        
        <div id="erroreGlobala" class="errore-kutxa-globala"></div>

        <form id="konfigFormularioa" action="php/eguneratu_profila.php" method="POST" novalidate>
            <div class="form-lerroa">
                <div class="form-taldea">
                    <label>Erabiltzaile berria</label>
                    <input type="text" name="erabiltzaile_berria" id="erabiltzailea" value="<?= htmlspecialchars($erabiltzaile_datuak['erabiltzailea']) ?>" required>
                    <div id="erabiltzaileRegexErrorea" class="errore-oharra">Gehienez 30 karaktere.</div>
                </div>
                <div class="form-taldea">
                    <label>Konfirmatu</label>
                    <input type="text" id="erabiltzaile_konf" value="<?= htmlspecialchars($erabiltzaile_datuak['erabiltzailea']) ?>" required>
                </div>
            </div>

            <div class="form-lerroa">
                <div class="form-taldea">
                    <label>Pasahitz berria</label>
                    <input type="password" name="pasahitz_berria" id="pasahitza" value="<?= htmlspecialchars($erabiltzaile_datuak['pasahitza']) ?>" required>
                    <div id="pasahitzRegexErrorea" class="errore-oharra">8-30 karaktere, Maiuskula, Minuskula, Zenbaki eta Ikur bat gutxienez.</div>
                </div>
                <div class="form-taldea">
                    <label>Konfirmatu</label>
                    <input type="password" id="pasahitz_konf" value="<?= htmlspecialchars($erabiltzaile_datuak['pasahitza']) ?>" required>
                </div>
            </div>
            
            <button type="submit" class="btn-gorde">Gorde Aldaketak</button>
            <a href="dashboard.php" class="btn-utzi">Utzi eta bueltatu</a>
        </form>
    </div>
</div>

<script>
    const formularioa = document.getElementById('konfigFormularioa');
    const erroreGlobala = document.getElementById('erroreGlobala');
    const erabiltzaileErrorea = document.getElementById('erabiltzaileRegexErrorea');
    const pasahitzErrorea = document.getElementById('pasahitzRegexErrorea');

    formularioa.onsubmit = function(e) {
        const erabil = document.getElementById('erabiltzailea').value.trim();
        const erabilKonf = document.getElementById('erabiltzaile_konf').value.trim();
        const pasa = document.getElementById('pasahitza').value;
        const pasaKonf = document.getElementById('pasahitz_konf').value;

        const erabilRegex = /^[a-zA-Z0-9_]{1,30}$/;
        const pasaRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,30}$/;

        let zuzena = true;
        let erroreMezua = "";

        if (!erabilRegex.test(erabil)) {
            erabiltzaileErrorea.style.display = 'block';
            zuzena = false;
        } else {
            erabiltzaileErrorea.style.display = 'none';
        }

        if (!pasaRegex.test(pasa)) {
            pasahitzErrorea.style.display = 'block';
            zuzena = false;
        } else {
            pasahitzErrorea.style.display = 'none';
        }

        if (erabil !== erabilKonf) {
            erroreMezua = "⚠️ Erabiltzaile izenak ez datoz bat!";
            zuzena = false;
        } else if (pasa !== pasaKonf) {
            erroreMezua = "⚠️ Pasahitzak ez datoz bat!";
            zuzena = false;
        }

        if (!zuzena) {
            e.preventDefault();
            if (erroreMezua !== "") {
                erroreGlobala.textContent = erroreMezua;
                erroreGlobala.style.display = 'block';
            } else {
                erroreGlobala.style.display = 'none';
            }
            return false;
        }
    };
</script>

</body>
</html>