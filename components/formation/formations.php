<?php 

    include "./../config/database.php";
    
$keys = ["titre", "description"];
$tableName = ['table' => "formation"];

    include "./../utils/formation/select.php";
   
?>
<div class="max-w-5xl mx-auto p-6 mt-10">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Liste des formations
        </h2>

        <div class="overflow-x-auto bg-white rounded-lg shadow">

            <table class="w-full text-left">

                <thead class="bg-gray-800 text-white">
                    <tr>
                       
                        <th class="px-6 py-4">titre</th>
                        <th class="px-6 py-4">description</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                <?php foreach($formations as $formation) : ?>
                    <tr class="hover:bg-gray-50">
                           
                        <td class="px-6 py-4"><?=  $formation["titre"]; ?></td>
                        <td class="px-6 py-4"><?=  $formation["description"]; ?></td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>

    </div>
