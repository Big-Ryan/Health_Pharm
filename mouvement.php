<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Mouvements - HealthPharm</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        #debord{
            overflow-x: scroll;
        }
    </style>
</head>

<body class="bg-green-200">

    <?php include("header.html"); ?>

    <!-- Contenu principal -->
    <main class="container mx-auto py-20">
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-green-600 mb-4">Mouvements des Médicaments</h2>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex justify-between mb-4">
                    <button id="showAll" class="bg-green-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-green-700 transition duration-300 ease-in-out">Tous</button>
                    <button id="showCommande" class="bg-blue-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-blue-700 transition duration-300 ease-in-out" >Commandes</button>
                    <button id="showVente" class="bg-yellow-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-yellow-700 transition duration-300 ease-in-out">Ventes</button>
                    <button id="showApprovisionnement" class="bg-purple-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-purple-700 transition duration-300 ease-in-out">Approvisionnements</button>
                </div>
                <div id="debord">
                <table class="min-w-full divide-y divide-gray-200" >
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Médicament</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fournisseur/Client</th>
                        </tr>
                    </thead>
                    <tbody id="mouvementTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Les mouvements seront ajoutés ici dynamiquement -->
                    </tbody>
                </table>
                </div>
            </div>
        </section>
    </main>

    <!-- Pied de page -->
    <?php include("footer.html"); ?>

    <!-- Scripts JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mouvementTableBody = document.getElementById('mouvementTableBody');

            <?php
            
            function appr($nom){
                include("backend/connexionDB.php");
                $req = $con->query($nom);
               

                $monDic = array();
                
                while($row = $req->fetch()){
                    $tmp= array();
                    $tmp["NOM"] = $row["nom"];
                    $tmp["DOSAGE"] = $row["dosage"];
                    $tmp["FORME"] = $row["forme_pharmaceutique"]; 
                    $tmp["STOCKAGE"] = $row["quantite_en_stock"];
                    $tmp["TYPE"] = $row["type_m"];
                    $tmp["PEREMPTION"] = $row["date_peremption"];
                    $tmp["CODE"] = $row["code_produit"];
                    $tmp["quantite_en_stock"] = $row["quantite_en_stock"];
                    $tmp["prix"] = $row["prix"];
                    $tmp["TYP"] = $row["typ"];
                    $tmp["nomf"] = $row['nf'];

                    array_push($monDic, $tmp);
                 }
                 //$monDicJson = json_encode($monDic); 
                 
                 ?> //notesList.classList.remove('hidden');
                     mouvementTableBody.innerHTML = ''; <?php
                 foreach ($monDic as $soustab) {
                    ?> var row = document.createElement('tr'); <?php
                    ?>
                    row.innerHTML = ` <?php
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[PEREMPTION]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[TYP]</ td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[NOM]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[quantite_en_stock]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">Fournisseur: $soustab[nomf]</td>";
                    ?>  `; 
                    mouvementTableBody.appendChild(row); <?php   
                 }
            }
            
            ?>

            function appr(nom){
                <?php
                
                
                //$req = $con->query("select m.nom as m1, m.code_produit as id1,m.dosage, m.forme_pharmaceutique, m.unite_stockage, m.nom as m1, m.id as id1,m.dosage, m.forme_pharmaceutique, m.unite_stockage, m.type, m.date_peremption, m.code_produit, m.quantite_en_stock, m.prix, f.id, f.nom as m2 from medicaments m, fournisseurs f, mouvements mo where m.id = mo.id_medicament and f.id = mo.id_fournisseurm.type, m.date_peremption, m.code_produit, m.quantite_en_stock, m.prix, f.id, f.nom as m2 from medicaments m, fournisseurs f, mouvements mo where m.id = mo.id_medicament and f.id = mo.id_fournisseur");
                

                
            ?> 
            }
            const mouvements = [
                {
                    date: '2024-06-01',
                    type: 'Commande',
                    medicament: 'Paracétamol 500mg',
                    quantite: 50,
                    fournisseur_client: 'Fournisseur A'
                },
                {
                    date: '2024-06-15',
                    type: 'Vente',
                    medicament: 'Ibuprofène 200mg',
                    quantite: 30,
                    fournisseur_client: 'Client B'
                }/*,
                {
                    date: '2024-06-20',
                    type: 'Approvisionnement',
                    medicament: 'Aspirine 100mg',
                    quantite: 100,
                    fournisseur_client: 'Fournisseur C'
                }, */
                // Ajoutez d'autres mouvements ici
            ];

            /*function addMouvementRow(mouvement) {
                const row = document.createElement('tr');
                row.classList.add(mouvement.type.toLowerCase());
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${mouvement.date}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${mouvement.type}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${mouvement.medicament}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${mouvement.quantite}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${mouvement.fournisseur_client}</td>
                `;
                mouvementTableBody.appendChild(row);
            }

            mouvements.forEach(mouvement => {
                addMouvementRow(mouvement);
            });*/
            
            document.getElementById('showAll').addEventListener('click', () => {
                /*const rows = mouvementTableBody.querySelectorAll('tr');
                rows.forEach(row => row.style.display = '');*/
                <?php appr("select m.*, f.nom as nf from medicaments m, fournisseurs f where m.code = f.code"); ?>
            });

            document.getElementById('showCommande').addEventListener('click', () => {
                //filterMouvements('commande');
                <?php appr("select m.*, f.nom as nf from medicaments m, fournisseurs f where m.code = f.code and m.typ = 'Commande'"); ?>
            });

            document.getElementById('showVente').addEventListener('click', () => {
               // filterMouvements('vente');
                <?php appr("select m.*, f.nom as nf from medicaments m, fournisseurs f where m.code = f.code and m.typ = 'Vente'"); ?>
            });

            document.getElementById('showApprovisionnement').addEventListener('click', () => {
                //filterMouvements('approvisionnement');
                <?php appr("select m.*, f.nom as nf from medicaments m, fournisseurs f where m.code = f.code and m.typ = 'Approvisionnement'"); ?>
            });

            function filterMouvements(type) {
                const rows = mouvementTableBody.querySelectorAll('tr');
                rows.forEach(row => {
                    if (row.classList.contains(type)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        });
    </script>

</body>

</html>
