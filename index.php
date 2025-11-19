<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MultiConverter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<?php include "components/navbar.php"; ?>
  
<div class="max-w-2xl mx-auto text-center mt-20">
    <h1 class="text-4xl font-bold mb-4">Bienvenue dans MultiConverter</h1>
    <p class="text-lg mb-10">Choisissez votre type de conversion :</p>

    <div class="grid grid-cols-2 gap-6">
        <a href="temperature.php" class="p-6 bg-blue-200 text-gray-800 rounded-lg shadow hover:bg-blue-300">Température</a>
        <a href="weight.php" class="p-6 bg-blue-200 text-gray-800 rounded-lg shadow hover:bg-blue-300">Poids</a>
        <a href="distance.php" class="p-6 bg-blue-200 text-gray-800 rounded-lg shadow hover:bg-blue-300">Distance</a>
        <a href="speed.php" class="p-6 bg-blue-200 text-gray-800 rounded-lg shadow hover:bg-blue-300">Vitesse</a>
        <a href="time.php" class="p-6 bg-blue-200 text-gray-800 rounded-lg shadow hover:bg-blue-300 col-span-2">Temps</a>
    </div>
</div>
  
<?php include "components/footer.php"; ?>

</body>
</html>
