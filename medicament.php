
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Médicaments - HealthPharm</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        #debord{
            overflow-x: scroll;
            overflow-y: scroll;
        }
    </style>
</head>

<body class="bg-green-200">

    <?php include("header.html");?>

    <!-- Contenu principal -->
    <main class="container mx-auto py-20">
        <h2 class="text-2xl font-bold text-green-600 mb-4" style="text-align:center ;"> Gestion des médicaments</h2>
        <!-- Section d'ajout de médicaments -->
        <section class="mb-12">
            <h2 class="text-xl font-bold text-green-600 mb-4">Ajouter un Médicament</h2>
            <form id="addMedicamentForm" class="bg-white p-6 rounded-lg shadow-md" method="POST">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nom" class="block text-sm font-bold text-gray-700">Nom</label>
                        <input type="text" id="nom" name="nom" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="dosage" class="block text-sm font-bold text-gray-700">Dosage</label>
                        <input type="text" id="dosage" name="dosage" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="forme_pharmaceutique" class="block text-sm font-bold text-gray-700">Forme Pharmaceutique</label>
                        <input type="text" id="forme" name="forme" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="unite_stockage" class="block text-sm font-bold text-gray-700">Unité de Stockage</label>
                        <input type="text" id="unite" name="unite" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="type" class="block text-sm font-bold text-gray-700">Type</label>
                        <input type="text" id="type" name="type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="date_peremption" class="block text-sm font-bold text-gray-700">Date de Péremption</label>
                        <input type="date" id="date" name="date" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="code_produit" class="block text-sm font-bold text-gray-700">Code du Produit</label>
                        <input type="text" id="code" name="code" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="quantite_en_stock" class="block text-sm font-bold text-gray-700">Quantité en Stock</label>
                        <input type="number" id="quantite" name="quantite" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="prix" class="block text-sm font-bold text-gray-700">Prix</label>
                        <input type="number" step="0.01" id="prix" name="prix" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label for="fournisseur" class="block text-sm font-bold text-gray-700">Fournisseur (ID)</label>
                        <input type="text" id="fournisseur" name="fournisseur" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm" required>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" name="envoyer" class="bg-green-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-green-700 transition duration-300 ease-in-out">Ajouter / Modifier</button>
                    <button type="submit" name="supr" class="bg-red-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-red-700 transition duration-300 ease-in-out">Supprimer</button>

                </div>
            </form>
            <div class="mt-6">
                <button name="voir" class="bg-blue-600 text-white py-2 px-4 rounded-md shadow-sm hover:bg-blue-700 transition duration-300 ease-in-out" onclick="consulter()">voir la liste</button>

            </div>
            <?php include("backend/ajout_medoc.php"); ?>
        </section>

        <!-- Section d'affichage des médicaments -->
        <section>
            <h2 class="text-xl font-bold text-green-600 mb-4">Liste des Médicaments</h2>
            <input type="text" id="search" placeholder="Rechercher un médicament par nom..." class="w-full p-2 border rounded-md mb-4 focus:outline-none focus:border-blue-500">
            <div class="bg-white p-6 rounded-lg shadow-md" id="debord">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosage</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Forme</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stockage</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Péremption</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fournisseur (ID)</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="medicamentTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Les médicaments seront ajoutés ici dynamiquement -->
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <?php include("footer.html");?>
    <!-- Scripts JavaScript -->
    <script>

        const medicamentTableBody = document.getElementById('medicamentTableBody');
        
        function consulter(){
            <?php
            $req = $con->query("select * from medicaments where typ = 'Approvisionnement'");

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
                    $tmp["FOURNISSEUR"] = $row["code"];

                    array_push($monDic, $tmp);
                 }
                 //$monDicJson = json_encode($monDic); 
                 
                 ?> //notesList.classList.remove('hidden');
                     medicamentTableBody.innerHTML = ''; <?php
                 foreach ($monDic as $soustab) {
                    ?> var row = document.createElement('tr'); <?php
                    ?>
                    row.innerHTML = ` <?php
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[NOM]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[DOSAGE]</ td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[FORME]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[STOCKAGE]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[TYPE]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[PEREMPTION]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[CODE]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[quantite_en_stock]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[prix]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[FOURNISSEUR]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\"><button class=\"bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 ease-in-out\">Modifier</button></td>";
                    ?>  `; 
                    medicamentTableBody.appendChild(row); <?php   
                 }
                 
            ?> 
        }

        document.addEventListener('DOMContentLoaded', () => {
            
            // Fonction pour vérifier si la date de péremption est inférieure ou égale à 3 mois
            function isExpirationDateNear(expirationDate) {
                const currentDate = new Date();
                const expiration = new Date(expirationDate);
                const threeMonthsFromNow = new Date();
                threeMonthsFromNow.setMonth(currentDate.getMonth() + 3);
                return expiration <= threeMonthsFromNow;
            }

            // Fonction pour ajouter un médicament à la table
            /*function addMedicamentRow(medicament) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.nom}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.dosage}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.forme_pharmaceutique}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.unite_stockage}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.type}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm ${isExpirationDateNear(medicament.date_peremption) ? 'text-red-600' : 'text-gray-500'}">${medicament.date_peremption}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.quantite_en_stock}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.prix}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${medicament.fournisseur}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <button class="bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 ease-in-out">Modifier</button>
                        <button class="bg-red-500 text-white px-2 py-1 rounded-md hover:bg-red-600 transition duration-300 ease-in-out">Supprimer</button>
                    </td>
                `;
                medicamentTableBody.appendChild(row);
            }

            // Exemple d'ajout de médicaments (à remplacer par la récupération des données depuis la base de données)
            const medicaments = [
                {
                    nom: 'Paracétamol',
                    dosage: '500mg',
                    forme_pharmaceutique: 'Comprimé',
                    unite_stockage: 'Plaquettes',
                    type: 'Autorisé',
                    date_peremption: '2024-12-01',
                    code_produit: 'PAR500',
                    quantite_en_stock: 100,
                    prix: 5.50,
                    fournisseur: 1
                },
                {
                    nom: 'Ibuprofène',
                    dosage: '200mg',
                    forme_pharmaceutique: 'Comprimé',
                    unite_stockage: 'Plaquettes',
                    type: 'Autorisé',
                    date_peremption: '2024-08-01',
                    code_produit: 'IBU200',
                    quantite_en_stock: 150,
                    prix: 3.50,
                    fournisseur: 2
                },
                // Ajoutez d'autres médicaments ici
            ];

            medicaments.forEach(medicament => {
                addMedicamentRow(medicament);
            });

            // Gestionnaire d'événement pour le formulaire d'ajout de médicament
            document.getElementById('addMedicamentForm').addEventListener('submit', (event) => {
                event.preventDefault();
                const formData = new FormData(event.target);

                const newMedicament = {
                    nom: formData.get('nom'),
                    dosage: formData.get('dosage'),
                    forme_pharmaceutique: formData.get('forme_pharmaceutique'),
                    unite_stockage: formData.get('unite_stockage'),
                    type: formData.get('type'),
                    date_peremption: formData.get('date_peremption'),
                    code_produit: formData.get('code_produit'),
                    quantite_en_stock: parseInt(formData.get('quantite_en_stock')),
                    prix: parseFloat(formData.get('prix')),
                    fournisseur: formData.get('fournisseur')
                };

                addMedicamentRow(newMedicament);
                event.target.reset();
            });*/

            <?php
                if (isset($_POST["envoyer"])){ 
                $nom = $_POST["nom"];
                $dosage = $_POST["dosage"];
                $forme = $_POST["forme"];
                $unite = $_POST["unite"];
                $type = $_POST["type"];
                $date = $_POST["date"];
                $code = $_POST["code"];
                $quantite = $_POST["quantite"];
                $prix = $_POST["prix"];
                $fournisseur = $_POST["fournisseur"];
                
                //$req = $con->query("select m.nom as m1, m.code_produit as id1,m.dosage, m.forme_pharmaceutique, m.unite_stockage, m.nom as m1, m.id as id1,m.dosage, m.forme_pharmaceutique, m.unite_stockage, m.type, m.date_peremption, m.code_produit, m.quantite_en_stock, m.prix, f.id, f.nom as m2 from medicaments m, fournisseurs f, mouvements mo where m.id = mo.id_medicament and f.id = mo.id_fournisseurm.type, m.date_peremption, m.code_produit, m.quantite_en_stock, m.prix, f.id, f.nom as m2 from medicaments m, fournisseurs f, mouvements mo where m.id = mo.id_medicament and f.id = mo.id_fournisseur");
                $req = $con->query("select m.*, f.nom as nf from medicaments m, fournisseurs f where m.code = f.code and m.typ = 'Approvisionnement'");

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
                    $tmp["FOURNISSEUR"] = $row["code"];

                    array_push($monDic, $tmp);
                 }
                 //$monDicJson = json_encode($monDic); 
                 
                 ?> //notesList.classList.remove('hidden');
                     medicamentTableBody.innerHTML = ''; <?php
                 foreach ($monDic as $soustab) {
                    ?> var row = document.createElement('tr'); <?php
                    ?>
                    row.innerHTML = ` <?php
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[NOM]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[DOSAGE]</ td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[FORME]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[STOCKAGE]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[TYPE]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[PEREMPTION]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[CODE]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[quantite_en_stock]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[prix]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\">$soustab[FOURNISSEUR]</td>";
                        echo "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-gray-500\"><button class=\"bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 ease-in-out\">Modifier</button></td>";
                    ?>  `; 
                    medicamentTableBody.appendChild(row); <?php   
                 }
                 
                } 
            ?> 

            medicamentTableBody.addEventListener('click', function(event) {
                const target = event.target;
                if (target.tagName === 'BUTTON') {
                    // Récupérer les informations de l'étudiant sélectionné
                    const selectedRow = target.parentNode.parentNode;
                    const nom = selectedRow.cells[0].innerText;
                    const dosage = selectedRow.cells[1].innerText;
                    const forme = selectedRow.cells[2].innerText;
                    const unite = selectedRow.cells[3].innerText;
                    const type = selectedRow.cells[4].innerText;
                    const date = selectedRow.cells[5].innerText;
                    const code = selectedRow.cells[6].innerText;
                    const quantite = selectedRow.cells[7].innerText;
                    const prix = selectedRow.cells[8].innerText;
                    const fournisseur = selectedRow.cells[9].innerText;

                    // Afficher les informations dans le formulaire de saisie des notes
                    document.getElementById('nom').value = nom;
                    document.getElementById('dosage').value = dosage;
                    document.getElementById('forme').value = forme;
                    document.getElementById('unite').value = unite;
                    document.getElementById('type').value = type;
                    document.getElementById('date').value = date;
                    document.getElementById('code').value = code;
                    document.getElementById('quantite').value = quantite;
                    document.getElementById('prix').value = prix;
                    document.getElementById('fournisseur').value = fournisseur;
                }
            });

            searchInput = document.getElementById('search');
            searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim().toLowerCase();
            const rows = medicamentTableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const nameCell = row.querySelector('td:nth-child(1)');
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
            
        }); 

        
    </script>

</body>

</html>
