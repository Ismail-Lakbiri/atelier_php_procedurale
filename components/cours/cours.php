<?php 

    include "./../config/database.php";
    include "./../utils/cours/select.php";
   
?>

<div class="max-w-5xl mx-auto p-6 mt-10">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Liste des Cours
        </h2>

        <div class="overflow-x-auto bg-white rounded-lg shadow">

            <table class="w-full text-left">

                <thead class="bg-gray-800 text-white">
                    <tr>
                       
                        <th class="px-6 py-4">Nom</th></th>
                        <th class="px-6 py-4">Formation</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                <?php foreach($cours as $coursItem) : ?>
                    <tr class="hover:bg-gray-50">
                           
                        <td class="px-6 py-4"><?=  $coursItem["nom"]; ?></td>
                        <td class="px-6 py-4"><?=  $coursItem["formation"]; ?></td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>

    </div>
