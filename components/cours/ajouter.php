<div class="flex justify-center pt-5">
    <div class="w-[75%]">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
           Formulaire pour les cours
        </h2>
        <form action="./../utils/cours/store.php"
              method="POST"
              class="space-y-5"
              >
                
            <div>
                <label for="nom" class="block font-medium text-gray-700 mb-2">
                    Nom
                </label>

                <input type="text"
                       id="nom"
                       name="nom"
                       placeholder="Entrez le nom du cours"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <!-- Prénom -->
            <div>
                <label for="formation" class="block font-medium text-gray-700 mb-2">
                    Formation
                </label>
                <select name="formation" id="formation"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <?php foreach ($formations as $formation) : ?>
                        <option value="<?= $formation['id'] ?>"><?= $formation['titre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Photo de profil -->
            
            <!-- Bouton -->
            <button type="submit"
                    class="w-full bg-black hover:bg-blue-700 text-white font-medium py-3 rounded-lg cursor-pointer transition">
                Enregistrer
            </button>

        </form>

</div>
</div>