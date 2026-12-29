<div class="flex justify-center pt-5">
    <div class="w-[75%]">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
           Formulaire pour Modifier l'apprenant : <?= $apprenant['prenom'] ?>
        </h2>
        <form action="./update.php"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5"
              >
              <input type="hidden" name="id" value="<?= $apprenant['id'] ?>">
                <div class="flex justify-center">
                    <img src="./../../public/images/<?= $apprenant['photo']; ?>"
                                 alt=""
                                 class="w-24 h-24 rounded-full object-cover">
                </div>
            <div>
                <label for="nom" class="block font-medium text-gray-700 mb-2">
                    Nom
                </label>

                <input type="text"
                       id="nom"
                       name="nom"
                       placeholder="Entrez le nom"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       value="<?= $apprenant['nom'] ?>">
            </div>

            <!-- Prénom -->
            <div>
                <label for="prenom" class="block font-medium text-gray-700 mb-2">
                    Prénom
                </label>

                <input type="text"
                       id="prenom"
                       name="prenom"
                       placeholder="Entrez le prénom"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       value="<?= $apprenant['prenom'] ?>">
            </div>

            <!-- Photo de profil -->
            <div>
                <label for="photo" class="block font-medium text-gray-700 mb-2">
                    Photo de profil
                </label>

                <input type="file"
                       id="photo"
                       name="photo"
                       accept=".jpg,.jpeg,.png"
                       class="w-full border border-gray-300 rounded-lg p-2 file:bg-gray-100 file:border-0 file:rounded-md file:px-4 file:py-2 file:mr-4 file:cursor-pointer"
                       value="<?= $apprenant['photo'] ?>">

                <p class="text-sm text-gray-500 mt-2">
                    Formats acceptés : JPG, JPEG, PNG.
                </p>
            </div>

            <!-- Bouton -->
            <button type="submit"
                    class="w-full bg-black hover:bg-blue-700 text-white font-medium py-3 rounded-lg cursor-pointer transition">
                Enregistrer
            </button>

        </form>

</div>
</div>