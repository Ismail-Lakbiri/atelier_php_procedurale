d<?php 
    include "./../config/database.php";

    $tableName = ["table" => "apprenants"];
    include "./../utils/apprenant/select.php";
?>


<div class="max-w-5xl mx-auto p-6 mt-10">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Liste des Apprenants
        </h2>

        <div class="overflow-x-auto bg-white rounded-lg shadow">

            <table class="w-full text-left">

                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-4">Photo</th>
                        <th class="px-6 py-4">Nom</th>
                        <th class="px-6 py-4">Prénom</th>
                        <th class="px-6 py-4">Action</th>   
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                <?php foreach($apprenants as $apprenant) : ?>
                    <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                            <img src="./../public/images/<?= $apprenant['photo']; ?>"
                                 alt=""
                                 class="w-12 h-12 rounded-full object-cover">
                        </td>
                        <td class="px-6 py-4"><?=  $apprenant["nom"]; ?></td>
                        <td class="px-6 py-4"><?=  $apprenant["prenom"]; ?></td>
                        <td class="px-6 py-4">
                            <a href="./../utils/apprenant/edit.php?id=<?= $apprenant['id'] ?>">Modifier</a>
                            <form action="./../utils/apprenant/delete.php" method="post"
                                onsubmit="return confirm('Voulez vous supprimez cet apprenants ? ' )"
                            >
                                <input type="hidden" name="id" value="<?= $apprenant['id'] ?>"/>
                                <input type="submit" name="submit" value="supprimer">
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>

    </div>
