<div class="flex justify-center pt-5">
    <div class="w-[75%]">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
           Formulaire pour ajouter
        </h2>
        <form action="./../utils/formation/create.php"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5"
              >
                
            <div>
                <label for="titre" class="block font-medium text-gray-700 mb-2">
                    Titre
                </label>

                <input type="text"
                       id="titre"
                       name="titre"
                       placeholder="Entrez le Titre : "
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <!-- Prénom -->
            <div>
                <label for="description" class="block font-medium text-gray-700 mb-2">
                    Description
                </label>

                <input type="text"
                       id="description"
                       name="description"
                       placeholder="Entrez la description"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       >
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