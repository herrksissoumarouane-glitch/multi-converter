<?php
function convertTemp($value, $from, $to) {

    if ($from == $to) return $value;

    // convert everything to Celsius
    if ($from == "F") $value = ($value - 32) * 5/9;
    if ($from == "K") $value = $value - 273.15;

    // convert from Celsius to target
    if ($to == "F") return ($value * 9/5) + 32;
    if ($to == "K") return $value + 273.15;

    return $value;
}

$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = floatval($_POST["num"]);
    $from = $_POST["from"];
    $to = $_POST["to"];
    $result = round(convertTemp($num, $from, $to), 3);
}
?>

<!DOCTYPE html>
<html lang="fr" class="dark:bg-gray-900 dark:text-white">
<head>
    <meta charset="UTF-8">
    <title>Conversion Température</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<?php include "components/navbar.php"; ?>
<div class="max-w-xl mx-auto mt-20 bg-white p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Convertisseur de Température</h2>

    <form method="POST" class="space-y-6">

        <input type="number" step="any" name="num" placeholder="Entrez une valeur"
               class="w-full p-3 rounded-md border border-gray-300 bg-white text-gray-800" required>

        <div class="flex justify-between items-center">
            <select name="from" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="C">Celsius</option>
                <option value="F">Fahrenheit</option>
                <option value="K">Kelvin</option>
            </select>

            <span class="text-xl font-bold mx-2 text-gray-800">→</span>

            <select name="to" class="p-3 rounded-md border border-gray-300 bg-white text-gray-800">
                <option value="C">Celsius</option>
                <option value="F">Fahrenheit</option>
                <option value="K">Kelvin</option>
            </select>
        </div>

        <button class="w-full p-3 bg-blue-100 text-gray-800 rounded-lg hover:bg-blue-200">
            Convertir
        </button>
    </form>

    <?php if ($result !== null): ?>
        <div class="mt-6 p-4 bg-gray-100 text-gray-800 rounded-lg text-center">
            Résultat : <?= $result ?>
        </div>
    <?php endif; ?>

</div>

<?php include "components/footer.php"; ?>

</body>
</html>
