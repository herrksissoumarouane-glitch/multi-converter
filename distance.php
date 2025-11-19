<?php
function convertDistance($value, $from, $to) {
    // toutes les conversions en meter comme référence
    $m = 0;
    switch($from) {
        case "km": $m = $value * 1000; break;
        case "m": $m = $value; break;
        case "cm": $m = $value / 100; break;
        case "mm": $m = $value / 1000; break;
        case "mile": $m = $value * 1609.34; break;
        case "ft": $m = $value * 0.3048; break;
    }

    switch($to) {
        case "km": return $m / 1000;
        case "m": return $m;
        case "cm": return $m * 100;
        case "mm": return $m * 1000;
        case "mile": return $m / 1609.34;
        case "ft": return $m / 0.3048;
    }
    return $value;
}

$result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = floatval($_POST["num"]);
    $from = $_POST["from"];
    $to = $_POST["to"];
    $result = round(convertDistance($num, $from, $to), 3);
}
?>

<!DOCTYPE html>
<html lang="fr" class="dark:bg-gray-900 dark:text-white">
<head>
    <meta charset="UTF-8">
    <title>Conversion Distance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<?php include "components/navbar.php"; ?>

<div class="max-w-xl mx-auto mt-20 bg-gray-100 p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Convertisseur de Distance</h2>

    <form method="POST" class="space-y-6">

        <input type="number" step="any" name="num" placeholder="Entrez une valeur"
               class="w-full p-3 rounded-md border border-gray-300 bg-white text-gray-800" required>

        <div class="flex justify-between items-center">
            <select name="from" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="km">km</option>
                <option value="m">m</option>
                <option value="cm">cm</option>
                <option value="mm">mm</option>
                <option value="mile">mile</option>
                <option value="ft">ft</option>
            </select>

            <span class="text-xl font-bold mx-2 text-gray-800">→</span>

            <select name="to" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="km">km</option>
                <option value="m">m</option>
                <option value="cm">cm</option>
                <option value="mm">mm</option>
                <option value="mile">mile</option>
                <option value="ft">ft</option>
            </select>
        </div>

        <button class="w-full p-3 bg-blue-100 text-gray-800 rounded-lg hover:bg-blue-200">
            Convertir
        </button>
    </form>

    <?php if ($result !== null): ?>
        <div class="mt-6 p-4 bg-blue-100 text-blue-800 rounded-lg text-center">
            Résultat : <?= $result ?>
        </div>
    <?php endif; ?>
</div>


<?php include "components/footer.php"; ?>

</body>
</html>
