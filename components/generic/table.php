<?php 


?>

<div class="max-w-5xl mx-auto p-6 mt-10">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Liste des <?= $tableName['table'] ?>
        </h2>

        <div class="overflow-x-auto bg-white rounded-lg shadow">

            <table class="w-full text-left">

                <thead class="bg-gray-800 text-white">
                    <tr>
                        <?php foreach ($keys  as $key) : ?>                     
                        <th class="px-6 py-4"><?= $key ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                <?php foreach($data as $value) : ?>
                    <tr class="hover:bg-gray-50">
                        <?php foreach ($keys as $key) : ?>
                        <?php if ($key == "photo") : ?>
                            <td class="px-6 py-4">
                            <img src="./../public/images/<?= $value[$key]; ?>"
                                 alt=""
                                 class="w-12 h-12 rounded-full object-cover">
                        </td>
                        <?php else : ?>
                        <td class="px-6 py-4"><?=  $value[$key]; ?></td>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>

    </div>
