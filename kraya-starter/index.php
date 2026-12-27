<?php
require_once __DIR__ . '/clients.php';
?>
<!doctype html>
<html lang="fr"> 
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Gestion de location</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body class="bg-[#061B40] text-[#10264D]">
    <header class="bg-[#061B40] border-b border-white/10">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center gap-3">
        <span class="text-4xl">🚗</span>
        <div>
          <h1 class="text-3xl font-bold text-white">KRAYA</h1>
          <p class="text-sm text-gray-300">Location de voitures</p>
        </div>
      </div>
    </header>
    <main class="max-w-7xl mx-auto px-6 py-6">
        <section class="relative h-64 rounded-2xl overflow-hidden shadow-lg mb-5">
            <img src="/Image/kraya-hero.webp" alt="Location de voitures" class="absolute w-full h-full object-cover opacity-50">
            <div class="relative bg-[#061B40]/50 h-full flex flex-col justify-center px-8">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                    Gestion de <span class="text-blue-400">location</span><br>
                    de voitures
                </h2>
                <p class="text-white text-sm md:text-base">
                    Bienvenue dans l'application de gestion de Kraya.<br>
                    Gérez facilement vos clients, véhicules et opérations de location.
                </p>
            </div>
        </section>
      <section class="bg-white rounded-xl shadow-lg p-4 mb-4">
        <div class="flex justify-between items-center gap-3 mb-3">
          <h3 class="text-xl font-bold">👥 Gestion des clients</h3>
          <button type="button" onclick="document.getElementById('form-client').showModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold focus:outline-none focus:ring-0"> + Ajouter un client</button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-center">
            <thead class="bg-[#E8EEF8]">
              <tr>
                <th class="p-3">Téléphone</th>
                <th class="p-3">Référence carnet</th>
                <th class="p-3">Nom complet</th>
                <th class="p-3">Email</th>
                <th class="p-3">Ville</th>
                <th class="p-3">Date permis</th>
                <th class="p-3">Source</th>
                <th class="p-3">Remarque</th>
                <th class="p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($clients) > 0) { ?>
                    <?php foreach ($clients as $client) { ?>
                        <tr class="border-b">
                          <td class="p-3"><?= e($client['telephone']) ?></td>
                          <td class="p-3"><?= e($client['ref_carnet']) ?></td>
                          <td class="p-3"><?= e($client['nom'] . ' ' . $client['prenom']) ?></td>
                          <td class="p-3"><?= e($client['email'] ?? '') ?></td>
                          <td class="p-3"><?= e($client['ville'] ?? '') ?></td>
                          <td class="p-3"><?= e($client['date_permis'] ?? '') ?></td>
                          <td class="p-3"><?= e($client['source'] ?? '') ?></td>
                          <td class="p-3"><?= e($client['remarque'] ?? '') ?></td>
                          <td class="p-3">-</td>
                        </tr>
                    <?php } ?>
              <?php } else { ?>
                  <tr>
                    <td colspan="9" class="p-4 text-gray-500">Aucun client trouvé.</td>
                  </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </section>
      <section class="bg-white rounded-xl shadow-lg p-4 mb-4">
        <div class="flex justify-between items-center gap-3 mb-3">
          <h3 class="text-xl font-bold">🚘 Gestion des véhicules</h3>
          <button type="button" onclick="document.getElementById('form-vehicule').showModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold focus:outline-none focus:ring-0">+ Ajouter un véhicule</button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-center">
            <thead class="bg-[#E8EEF8]">
              <tr>
                <th class="p-3">Immatriculation</th>
                <th class="p-3">Marque</th>
                <th class="p-3">Modèle</th>
                <th class="p-3">Année</th>
                <th class="p-3">Prix / jour</th>
                <th class="p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="6" class="p-4 text-gray-500">Aucun véhicule trouvé.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
      <section class="bg-white rounded-xl shadow-lg p-4 mb-4">
        <div class="flex justify-between items-center gap-3 mb-3">
          <h3 class="text-xl font-bold">📅 Gestion des réservations</h3>
          <button type="button" onclick="document.getElementById('form-reservation').showModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold focus:outline-none focus:ring-0">+ Nouvelle réservation</button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-center">
            <thead class="bg-[#E8EEF8]">
              <tr>
                <th class="p-3">Référence</th>
                <th class="p-3">Client</th>
                <th class="p-3">Véhicule</th>
                <th class="p-3">Date début</th>
                <th class="p-3">Date fin</th>
                <th class="p-3">Statut</th>
                <th class="p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="7" class="p-4 text-gray-500">Aucune réservation trouvée.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
      <section class="bg-white rounded-xl shadow-lg p-4 mb-4">
        <div class="flex justify-between items-center gap-3 mb-3">
          <h3 class="text-xl font-bold">💳 Gestion des paiements</h3>
          <button type="button" onclick="document.getElementById('form-paiement').showModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold focus:outline-none focus:ring-0">+ Ajouter un paiement</button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-center">
            <thead class="bg-[#E8EEF8]">
              <tr>
                <th class="p-3">Référence</th>
                <th class="p-3">Réservation</th>
                <th class="p-3">Date paiement</th>
                <th class="p-3">Montant</th>
                <th class="p-3">Mode paiement</th>
                <th class="p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="6" class="p-4 text-gray-500">Aucun paiement trouvé.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
      <section class="bg-white rounded-xl shadow-lg p-4 mb-4">
        <div class="flex justify-between items-center gap-3 mb-3">
          <h3 class="text-xl font-bold">🔧 Gestion des entretiens</h3>
          <button type="button" onclick="document.getElementById('form-entretien').showModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold focus:outline-none focus:ring-0">+ Ajouter un entretien</button>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-center">
            <thead class="bg-[#E8EEF8]">
              <tr>
                <th class="p-3">Référence</th>
                <th class="p-3">Véhicule</th>
                <th class="p-3">Date prévue</th>
                <th class="p-3">Date réalisée</th>
                <th class="p-3">Type</th>
                <th class="p-3">Coût</th>
                <th class="p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="7" class="p-4 text-gray-500">Aucun entretien trouvé.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
    <dialog id="form-client" class="m-auto w-11/12 max-w-lg rounded-xl p-6 shadow-xl backdrop:bg-black/60">
      <h2 class="text-xl font-bold mb-4">Ajouter un client</h2>
      <?php if (!empty($erreurs)) { ?>
      <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-700">
          <ul class="list-disc pl-5">
              <?php foreach ($erreurs as $erreur) { ?>
                  <li><?= e($erreur) ?></li>
              <?php } ?>
          </ul>
      </div>
      <?php } ?>
      <form method="POST" action="index.php" class="space-y-3">
        <input type="hidden" name="ajouter_client"  value="1">
        <input type="text" name="nom" placeholder="Nom" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" name="prenom" placeholder="Prénom" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="tel" name="telephone" placeholder="Téléphone (06XXXXXXXX)" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" name="ref_carnet" placeholder="Référence carnet" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="email" name="email" placeholder="Email" class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" name="ville" placeholder="Ville" class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Date du permis</label>
        <input type="date" name="date_permis" class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" name="source" placeholder="Source" class="w-full border border-gray-300 rounded-lg p-2">
        <textarea name="remarque" placeholder="Remarque" class="w-full border border-gray-300 rounded-lg p-2"></textarea>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById('form-client').close()" class="bg-gray-200 px-4 py-2 rounded-lg">Annuler</button>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
      </form>
    </dialog>
    <dialog id="form-vehicule" class="m-auto w-11/12 max-w-lg rounded-xl p-6 shadow-xl backdrop:bg-black/60">
      <h2 class="text-xl font-bold mb-4">Ajouter un véhicule</h2>
      <form method="dialog" class="space-y-3">
        <input type="text" placeholder="Immatriculation (12345-A-6)" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" placeholder="Marque" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" placeholder="Modèle" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Année</label>
        <input type="number" placeholder="Année" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" placeholder="Carburant" class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" placeholder="Couleur" class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Prix par jour (centimes)</label>
        <input type="number" placeholder="Exemple : 30000" min="20000" max="80000" required class="w-full border border-gray-300 rounded-lg p-2">
        <input type="number" placeholder="Kilométrage" min="0" required class="w-full border border-gray-300 rounded-lg p-2">
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById('form-vehicule').close()" class="bg-gray-200 px-4 py-2 rounded-lg">Annuler</button>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
      </form>
    </dialog>
    <dialog id="form-reservation" class="m-auto w-11/12 max-w-lg rounded-xl p-6 shadow-xl backdrop:bg-black/60">
      <h2 class="text-xl font-bold mb-4">Ajouter une réservation</h2>
      <form method="dialog" class="space-y-3">
        <input type="text" placeholder="Référence" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Client</label>
        <select required class="w-full border border-gray-300 rounded-lg p-2">
          <option value="">Choisir un client</option>
        </select>
        <label class="block text-sm">Véhicule</label>
        <select required class="w-full border border-gray-300 rounded-lg p-2">
          <option value="">Choisir un véhicule</option>
        </select>
        <label class="block text-sm">Date début</label>
        <input type="date" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Date fin</label>
        <input type="date" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Prix par jour (centimes)</label>
        <input type="number" min="20000" max="80000" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Caution (centimes)</label>
        <input type="number" min="0" max="500000" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Statut</label>
        <select required class="w-full border border-gray-300 rounded-lg p-2">
          <option value="en_attente">En attente</option>
          <option value="confirmee">Confirmée</option>
          <option value="en_cours">En cours</option>
          <option value="terminee">Terminée</option>
          <option value="annulee">Annulée</option>
        </select>
        <textarea placeholder="Note" class="w-full border border-gray-300 rounded-lg p-2"></textarea>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById('form-reservation').close()" class="bg-gray-200 px-4 py-2 rounded-lg">Annuler</button>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
      </form>
    </dialog>
    <dialog id="form-paiement" class="m-auto w-11/12 max-w-lg rounded-xl p-6 shadow-xl backdrop:bg-black/60">
      <h2 class="text-xl font-bold mb-4">Ajouter un paiement</h2>
      <form method="dialog" class="space-y-3">
        <input type="text" placeholder="Référence du paiement" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Réservation</label>
        <select required class="w-full border border-gray-300 rounded-lg p-2">
          <option value="">Choisir une réservation</option>
        </select>
        <label class="block text-sm">Date de paiement</label>
        <input type="date" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Montant (centimes)</label>
        <input type="number" min="1" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Mode de paiement</label>
        <select required class="w-full border border-gray-300 rounded-lg p-2">
          <option value="">Choisir un mode</option>
          <option value="especes">Espèces</option>
          <option value="carte">Carte</option>
          <option value="virement">Virement</option>
        </select>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById('form-paiement').close()" class="bg-gray-200 px-4 py-2 rounded-lg">Annuler</button>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
      </form>
    </dialog>
    <dialog id="form-entretien" class="m-auto w-11/12 max-w-lg rounded-xl p-6 shadow-xl backdrop:bg-black/60">
      <h2 class="text-xl font-bold mb-4">Ajouter un entretien</h2>
      <form method="dialog" class="space-y-3">
        <input type="text" placeholder="Référence de l'entretien" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Véhicule</label>
        <select required class="w-full border border-gray-300 rounded-lg p-2">
          <option value="">Choisir un véhicule</option>
        </select>
        <label class="block text-sm">Date prévue</label>
        <input type="date" required class="w-full border border-gray-300 rounded-lg p-2">
        <label class="block text-sm">Date réalisée</label>
        <input type="date" class="w-full border border-gray-300 rounded-lg p-2">
        <input type="text" placeholder="Type d'entretien" required class="w-full border border-gray-300 rounded-lg p-2">
        <textarea placeholder="Détail" class="w-full border border-gray-300 rounded-lg p-2"></textarea>
        <label class="block text-sm">Coût (centimes)</label>
        <input type="number" min="0" required class="w-full border border-gray-300 rounded-lg p-2">
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById('form-entretien').close()" class="bg-gray-200 px-4 py-2 rounded-lg">Annuler</button>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
      </form>
    </dialog>
    <footer class="bg-[#04152F] text-white text-center py-5 mt-6">
      <p class="text-sm">🚗 © 2026
        <span class="text-blue-400 font-bold">KRAYA</span>- Location de voitures à Nador
      </p>
    </footer>
    <?php if (!empty($erreurs)) { ?>
    <script>document.getElementById('form-client').showModal();</script>
    <?php } ?>
  </body>
</html>