<?php
function convertSpeed($value, $from, $to) {
    // Convertir tout en m/s comme référence
    $ms = 0;
    switch($from) {
        case "m/s": $ms = $value; break;
        case "km/h": $ms = $value / 3.6; break;
        case "mph": $ms = $value * 0.44704; break;
        case "ft/s": $ms = $value * 0.3048; break;
    }

    switch($to) {
        case "m/s": return $ms;
        case "km/h": return $ms * 3.6;
        case "mph": return $ms / 0.44704;
        case "ft/s": return $ms / 0.3048;
    }
    return $value;
}

$result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = floatval($_POST["num"]);
    $from = $_POST["from"];
    $to = $_POST["to"];
    $result = round(convertSpeed($num, $from, $to), 3);
}
?>

<!DOCTYPE html>
<html lang="fr" class="dark:bg-gray-900 dark:text-white">
<head>
    <meta charset="UTF-8">
    <title>Conversion Vitesse</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<?php include "components/navbar.php"; ?>

<div class="max-w-xl mx-auto mt-20 bg-gray-100 p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Convertisseur de Vitesse</h2>

    <form method="POST" class="space-y-6">

        <input type="number" step="any" name="num" placeholder="Entrez une valeur"
               class="w-full p-3 rounded-md border border-gray-300 bg-white text-gray-800" required>

        <div class="flex justify-between items-center">
            <select name="from" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="m/s">m/s</option>
                <option value="km/h">km/h</option>
                <option value="mph">mph</option>
                <option value="ft/s">ft/s</option>
            </select>

            <span class="text-xl font-bold mx-2 text-gray-800">→</span>

            <select name="to" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="m/s">m/s</option>
                <option value="km/h">km/h</option>
                <option value="mph">mph</option>
                <option value="ft/s">ft/s</option>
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
