 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Gestion de location</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#F1F4FA] text-gray-800">
    <header class="bg-white border-b border-gray-200">
        <nav class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap justify-between items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-blue-600">🚗 KRAYA</h1>
                <p class="text-sm text-gray-500">Location de voitures</p>
            </div>
            <div class="flex flex-wrap gap-5 text-sm font-medium">
                <a href="clients.php" class="hover:text-blue-600">Clients</a>
                <a href="vehicules.php" class="hover:text-blue-600">Véhicules</a>
                <a href="reservations.php" class="hover:text-blue-600">Réservations</a>
                <a href="paiements.php" class="hover:text-blue-600">Paiements</a>
                <a href="entretiens.php" class="hover:text-blue-600">Entretiens</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="mb-10">
            <h2 class="text-3xl font-bold mb-3 text-gray-900">Gestion de location de voitures</h2>
            <p class="text-gray-600 leading-7">Bienvenue dans l'application de gestion de Kraya.<br>
                Gérez vos clients, véhicules et opérations de location.</p>
        </div>
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <a href="clients.php" class="bg-white border border-gray-300 rounded-xl p-7 hover:border-blue-500 transition-colors">
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Clients</h3>
                <p class="text-gray-600 leading-7">Gérer la liste des clients et leurs informations.</p>
                <p class="text-blue-600 font-medium mt-6">Gérer les clients →</p>
            </a>
            <a href="vehicules.php" class="bg-white border border-gray-300 rounded-xl p-7 hover:border-blue-500 transition-colors">
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Véhicules</h3>
                <p class="text-gray-600 leading-7">Gérer les véhicules et leurs informations.</p>
                <p class="text-blue-600 font-medium mt-6">Gérer les véhicules →</p>
            </a>
            <a href="reservations.php" class="bg-white border border-gray-300 rounded-xl p-7 hover:border-blue-500 transition-colors">
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Réservations</h3>
                <p class="text-gray-600 leading-7">Créer et gérer les réservations et leurs statuts.</p>
                <p class="text-blue-600 font-medium mt-6">Gérer les réservations →</p>
            </a>
            <a href="paiements.php" class="bg-white border border-gray-300 rounded-xl p-7 hover:border-blue-500 transition-colors">
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Paiements</h3>
                <p class="text-gray-600 leading-7">Ajouter et suivre les paiements des réservations.</p>
                <p class="text-blue-600 font-medium mt-6">Gérer les paiements →</p>
            </a>
            <a href="entretiens.php" class="bg-white border border-gray-300 rounded-xl p-7 hover:border-blue-500 transition-colors">
                <h3 class="text-xl font-semibold mb-3 text-gray-900">Entretiens</h3>
                <p class="text-gray-600 leading-7">Ajouter les entretiens et consulter leur historique.</p>
                <p class="text-blue-600 font-medium mt-6">Gérer les entretiens →</p>
            </a>
        </section>
    </main>
    <footer class="border-t border-gray-200 bg-white mt-12">
        <div class="max-w-7xl mx-auto px-6 py-7 text-center">
            <p class="text-sm text-gray-500">© 2026 KRAYA - Location de voitures à Nador</p>
        </div>
    </footer>
</body>
</html>
