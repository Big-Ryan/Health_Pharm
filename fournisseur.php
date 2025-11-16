<?php


?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Fournisseurs - HealthPharm</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        #debord{
            overflow-x: scroll;
            overflow-y: scroll;
        }
    </style>
</head>

<body class="bg-green-200">

    <?php include("header.html"); ?>

    <!-- Contenu principal -->
    <main class="container mx-auto py-20">
        <h2 class="text-2xl font-bold text-green-600 mb-4" style="text-align: center;">Gestion des fournisseurs</h2>
        <!-- Section d'ajout de fournisseurs -->
        <section class="mb-12">
            <h2 class="text-xl font-bold text-green-600 mb-4">Ajouter un Fournisseur</h2>
            <form id="addFournisseurForm" class="bg-white p-6 rounded-lg shadow-md" method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nom" class="block text-sm font-bold text-gray-700">Code</label>
                        <input type="text" id="code" name="code" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="nom" class="block text-sm font-bold text-gray-700">Nom</label>
                        <input type="text" id="nom" name="nom" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="adresse" class="block text-sm font-bold text-gray-700">Adresse</label>
                        <input type="text" id="adresse" name="adresse" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700">Email</label>
                        <input type="email" id="email" name="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="telephone" class="block text-sm font-bold text-gray-700">Téléphone</label>
                        <input type="text" id="telephone" name="telephone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="duree_contrat" class="block text-sm font-bold text-gray-700">Durée de Contrat(en mois)</label>
                        <input type="number" id="duree_contrat" name="duree_contrat" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" name="envoyer" class="bg-green-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-green-700 transition duration-300 ease-in-out">Ajouter</button>
                    <button type="submit" name="supr" class="bg-red-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-red-700 transition duration-300 ease-in-out">Supprimer</button>
                </div>

                
            </form>
            <div class="mt-6">
                <button name="voir" class="bg-blue-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-blue-700 transition duration-300 ease-in-out" onclick="consulter()">voir la liste</button>

            </div>

            <?php include("backend/ajout_four.php"); ?>
        </section>

        <!-- Section d'affichage des fournisseurs -->
        <section>
            <h2 class="text-xl font-bold text-green-600 mb-4">Liste des Fournisseurs</h2>
            <input type="text" id="search" placeholder="Rechercher un fournisseur par nom..." class="w-full p-2 border rounded-md mb-4 focus:outline-none focus:border-blue-500">
            <div class="bg-white p-6 rounded-lg shadow-md" id="debord">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>

                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Adresse</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée de Contrat</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="fournisseurTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Les fournisseurs seront ajoutés ici dynamiquement -->
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Pied de page -->
    <?php include("footer.html"); ?>

    <!-- Scripts JavaScript -->
    <script>
        function consulter(){
            <?php
            $req = $con->query("select * from fournisseurs");

                $monDic = array();
                
                while($row = $req->fetch()){
                    $tmp= array();
                    $tmp["code"] = $row["code"];
                    $tmp["adresse"] = $row["adresse"];
                    $tmp["email"] = $row["email"]; 
                    $tmp["telephone"] = $row["telephone"];
                    $tmp["duree_contrat"] = $row["duree_contrat"];
                    $tmp["nom"] = $row["nom"];

                    array_push($monDic, $tmp);
                 }
                 //$monDicJson = json_encode($monDic); 
                 
                 ?> //notesList.classList.remove('hidden');
                     fournisseurTableBody.innerHTML = ''; <?php
                 foreach ($monDic as $soustab) {
                    ?> var row = document.createElement('tr'); <?php
                    ?>
                    row.innerHTML = ` <?php
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[code]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[nom]</ td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[adresse]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[email]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[telephone]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[duree_contrat]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\"><button class=\"bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 ease-in-out\">Modifier</button></td>";
                    ?>  `; 
                    fournisseurTableBody.appendChild(row); <?php   
                 }
                 
            ?> 
        }
        document.addEventListener('DOMContentLoaded', () => {
            const fournisseurTableBody = document.getElementById('fournisseurTableBody');

            searchInput = document.getElementById('search');
            searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim().toLowerCase();
            const rows = fournisseurTableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const nameCell = row.querySelector('td:nth-child(2)');
                if (nameCell) {
                    const name = nameCell.textContent.trim().toLowerCase();
                    if (name.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
            });
            // Fonction pour ajouter un fournisseur à la table
           /* function addFournisseurRow(fournisseur) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${fournisseur.nom}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${fournisseur.adresse}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${fournisseur.email}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${fournisseur.telephone}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${fournisseur.duree_contrat}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 ease-in-out">Modifier</button>
                        <button class="bg-red-500 text-white px-2 py-1 rounded-md hover:bg-red-600 transition duration-300 ease-in-out">Supprimer</button>
                    </td>
                `;
                fournisseurTableBody.appendChild(row);
            }

            // Exemple d'ajout de fournisseurs (à remplacer par la récupération des données depuis la base de données)
            const fournisseurs = [
                {
                    nom: 'Fournisseur A',
                    adresse: '123 Rue Principale, Ville',
                    email: 'contact@fournisseura.com',
                    telephone: '0123456789',
                    duree_contrat: '12 mois'
                },
                {
                    nom: 'Fournisseur B',
                    adresse: '456 Avenue Centrale, Ville',
                    email: 'contact@fournisseurb.com',
                    telephone: '0987654321',
                    duree_contrat: '24 mois'
                },
                // Ajoutez d'autres fournisseurs ici
            ];

            fournisseurs.forEach(fournisseur => {
                addFournisseurRow(fournisseur);
            });

            // Gestionnaire d'événement pour le formulaire d'ajout de fournisseur
            document.getElementById('addFournisseurForm').addEventListener('submit', (event) => {
                event.preventDefault();
                const formData = new FormData(event.target);

                const newFournisseur = {
                    nom: formData.get('nom'),
                    adresse: formData.get('adresse'),
                    email: formData.get('email'),
                    telephone: formData.get('telephone'),
                    duree_contrat: formData.get('duree_contrat')
                };

                addFournisseurRow(newFournisseur);
                event.target.reset();
            });*/

            <?php
                if (isset($_POST["envoyer"])){ 
                $nom = $_POST["nom"];
                $adresse = $_POST["adresse"];
                $email = $_POST["email"];
                $telephone = $_POST["telephone"];
                $duree_contrat = $_POST["duree_contrat"];
                $code = $_POST["code"];
                
                
                //$req = $con->query("select m.nom as m1, m.code_produit as id1,m.dosage, m.forme_pharmaceutique, m.unite_stockage, m.nom as m1, m.id as id1,m.dosage, m.forme_pharmaceutique, m.unite_stockage, m.type, m.date_peremption, m.code_produit, m.quantite_en_stock, m.prix, f.id, f.nom as m2 from medicaments m, fournisseurs f, mouvements mo where m.id = mo.id_medicament and f.id = mo.id_fournisseurm.type, m.date_peremption, m.code_produit, m.quantite_en_stock, m.prix, f.id, f.nom as m2 from medicaments m, fournisseurs f, mouvements mo where m.id = mo.id_medicament and f.id = mo.id_fournisseur");
                $req = $con->query("select * from fournisseurs");

                $monDic = array();
                
                while($row = $req->fetch()){
                    $tmp= array();
                    $tmp["code"] = $row["code"];
                    $tmp["adresse"] = $row["adresse"];
                    $tmp["email"] = $row["email"]; 
                    $tmp["telephone"] = $row["telephone"];
                    $tmp["duree_contrat"] = $row["duree_contrat"];
                    $tmp["nom"] = $row["nom"];

                    array_push($monDic, $tmp);
                 }
                 //$monDicJson = json_encode($monDic); 
                 
                 ?> //notesList.classList.remove('hidden');
                     fournisseurTableBody.innerHTML = ''; <?php
                 foreach ($monDic as $soustab) {
                    ?> var row = document.createElement('tr'); <?php
                    ?>
                    row.innerHTML = ` <?php
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[code]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[nom]</ td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[adresse]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[email]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[telephone]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[duree_contrat]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\"><button class=\"bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 ease-in-out\">Modifier</button></td>";
                    ?>  `; 
                    fournisseurTableBody.appendChild(row); <?php   
                 }
                 
                } 
            ?> 

                fournisseurTableBody.addEventListener('click', function(event) {
                const target = event.target;
                if (target.tagName === 'BUTTON') {
                    // Récupérer les informations de l'étudiant sélectionné
                    const selectedRow = target.parentNode.parentNode;
                    const code = selectedRow.cells[0].innerText;
                    const nom = selectedRow.cells[1].innerText;
                    const adresse = selectedRow.cells[2].innerText;
                    const email = selectedRow.cells[3].innerText;
                    const telephone = selectedRow.cells[4].innerText;
                    const duree = selectedRow.cells[5].innerText;
                    

                    // Afficher les informations dans le formulaire de saisie des notes
                    document.getElementById('code').value = code;
                    document.getElementById('nom').value = nom;
                    document.getElementById('adresse').value = adresse;
                    document.getElementById('email').value = email;
                    document.getElementById('telephone').value = telephone;
                    document.getElementById('duree_contrat').value = duree;
                    
                }
            });

            

        });
    </script>

</body>

</html>
