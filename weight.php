<?php
function convertWeight($value, $from, $to) {
    // toutes les conversions en kg comme référence
    $kg = 0;
    switch($from) {
        case "kg": $kg = $value; break;
        case "g": $kg = $value / 1000; break;
        case "mg": $kg = $value / 1000000; break;
        case "lb": $kg = $value * 0.453592; break;
        case "oz": $kg = $value * 0.0283495; break;
    }

    switch($to) {
        case "kg": return $kg;
        case "g": return $kg * 1000;
        case "mg": return $kg * 1000000;
        case "lb": return $kg / 0.453592;
        case "oz": return $kg / 0.0283495;
    }
    return $value;
}

$result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = floatval($_POST["num"]);
    $from = $_POST["from"];
    $to = $_POST["to"];
    $result = round(convertWeight($num, $from, $to), 3);
}
?>

<!DOCTYPE html>
<html lang="fr" class="dark:bg-gray-900 dark:text-white">
<head>
    <meta charset="UTF-8">
    <title>Conversion Poids</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<?php include "components/navbar.php"; ?>
<div class="max-w-xl mx-auto mt-20 bg-white p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Convertisseur de Poids</h2>

    <form method="POST" class="space-y-6">
        <input type="number" step="any" name="num" placeholder="Entrez une valeur"
               class="w-full p-3 rounded-md border border-gray-300 bg-white text-gray-800" required>

        <div class="flex justify-between items-center">
            <select name="from" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="kg">kg</option>
                <option value="g">g</option>
                <option value="mg">mg</option>
                <option value="lb">lb</option>
                <option value="oz">oz</option>
            </select>

            <span class="text-xl font-bold mx-2 text-gray-800">→</span>

            <select name="to" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="kg">kg</option>
                <option value="g">g</option>
                <option value="mg">mg</option>
                <option value="lb">lb</option>
                <option value="oz">oz</option>
            </select>
        </div>

        <button class="w-full p-3 bg-blue-100 text-gray-800 rounded-lg hover:bg-blue-200">
            Convertir
        </button>
    </form>

    <?php if ($result !== null): ?>
        <div class="mt-6 p-4 bg-blue-50 text-gray-800 rounded-lg text-center">
            Résultat : <?= $result ?>
        </div>
    <?php endif; ?>
</div>


<?php include "components/footer.php"; ?>

</body>
</html>
