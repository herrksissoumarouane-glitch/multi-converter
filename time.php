<?php
function convertTime($value, $from, $to) {
    // Convertir tout en secondes comme référence
    $s = 0;
    switch($from) {
        case "h": $s = $value * 3600; break;
        case "min": $s = $value * 60; break;
        case "s": $s = $value; break;
    }

    switch($to) {
        case "h": return $s / 3600;
        case "min": return $s / 60;
        case "s": return $s;
    }
    return $value;
}

$result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = floatval($_POST["num"]);
    $from = $_POST["from"];
    $to = $_POST["to"];
    $result = round(convertTime($num, $from, $to), 3);
}
?>

<!DOCTYPE html>
<html lang="fr" class="dark:bg-gray-900 dark:text-white">
<head>
    <meta charset="UTF-8">
    <title>Conversion Temps</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<?php include "components/navbar.php"; ?>

<div class="max-w-xl mx-auto mt-20 bg-gray-100 p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Convertisseur de Temps</h2>

    <form method="POST" class="space-y-6">

        <input type="number" step="any" name="num" placeholder="Entrez une valeur"
               class="w-full p-3 rounded-md border border-gray-300 bg-white text-gray-800" required>

        <div class="flex justify-between items-center">
            <select name="from" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="h">heures (h)</option>
                <option value="min">minutes (min)</option>
                <option value="s">secondes (s)</option>
            </select>

            <span class="text-xl font-bold mx-2 text-gray-800">→</span>

            <select name="to" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="h">heures (h)</option>
                <option value="min">minutes (min)</option>
                <option value="s">secondes (s)</option>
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
