
<!doctype html> 
<html> 
    <head>
        <meta charset="UTF-8">
        <title>Administration GAB</title>
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                margin: 20px;
                background-color: #f5f5f5;
                font-size: 16px;
            }

            h1 {
                color: #003366;
                font-size: 30px;
            }

            .barre-action {
                display: flex;
                justify-content: flex-end;
                margin-bottom: 16px;
            }

            button {
                background-color: #003366;
                color: white;
                border: none;
                padding: 12px 20px;
                border-radius: 4px;
                cursor: pointer;
                font-size: 17px;
                
            }

            table {
                width: 100%;
                border-collapse: collapse;
                background-color: white;
            }

            th, td {
                text-align: left;
                padding: 12px 14px;
                border-bottom: 1px solid #ddd;
                font-size: 17px;
            }

            th {
                background-color: #003366;
                color: white;
            }

            tr:hover {
                background-color: #f1f1f1;
            }

            #fond-flou {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                justify-content: center;
                align-items: center;
            }

            #formulaire-ajout {
                background-color: white;
                padding: 40px;
                border-radius: 10px;
                width: 700px;
                display: flex;
                flex-direction: column;
                gap: 14px;
                position : relative ;
            }
            #formulaire-ajout label {
                font-weight: 600;
                color: #003366;
                font-size: 20px;
                margin-bottom: -6px;
            }

            #formulaire-ajout input[type="text"] {
                padding: 20px;
                border: 1px solid #ccc;
                border-radius: 6px;
                font-size: 17px;
                outline: none;
                margin : px;
            }

            #formulaire-ajout input[type="text"]:focus {
                border-color: #003366;
                box-shadow: 0 0 4px rgba(0, 51, 102, 0.4);
            }

            #formulaire-ajout input[type="submit"] {
                background-color: #003366;
                color: white;
                border: none;
                padding: 18px;
                border-radius: 6px;
                cursor: pointer;
                font-size: 18px;
                margin-top: 10px;
            }

            #formulaire-ajout input[type="submit"]:hover {
                background-color: #00509e;
            }

            #btn-fermer {
                position: absolute;
                top: 15px;
                right: 20px;
                font-size: 22px;
                cursor: pointer;
                color: #003366;
                font-weight: bold;
            }
            
        </style>
    </head>
    <body>

        <h1>Ecobank — Administration GAB</h1>
        <div class="barre-action">
            <button id="btn-ajouter">Ajouter un GAB</button>
        </div>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>IP</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
            <tr>
                <td>1</td>
                <td>GAB Almadies</td>
                <td>192.168.1.5</td>
                <td>Opérationnel</td>
                <td>Modifier | Supprimer</td>
            </tr>
            <tr>
                <td>2</td>
                <td>GAB Plateau</td>
                <td>192.168.1.8</td>
                <td>Hors service</td>
                <td>Modifier | Supprimer</td>
            </tr>
        </table>

        <div id="fond-flou">
            <form id="formulaire-ajout" action="traitement_ajout_gab.php" method="post">
                <span id="btn-fermer">✕</span>
                <label for="nom_gab">Nom du Gab</label>
                <input type="text" name="nom_gab" id="nom_gab" placeholder="Ex: GAB Almadies">

                <label for="description_gab">Description</label>
                <input type="text" name="description_gab" id="description_gab" placeholder="Ex: gab des almadies situé en face du marché">

                <label for="adresse_ip">Adresse IP</label>
                <input type="text" name="adresse_ip" id="adresse_ip" placeholder="Ex: 192.168.2.1">

                <label for="ATM">Numero_dossierATM</label>
                <input type="text" name="num_atm" id="ATM" placeholder="Ex: 246">

                <label for="Lat">Latitude</label>
                <input type="text" name="latitude" id="Lat" placeholder="Ex: 13.5145">

                <label for="long">Longitude</label>
                <input type="text" name="longitude" id="long" placeholder="Ex: 2.1055">

                <input type="submit" value="Enregistrer le Gab">
            </form>
        </div>

        <script>
            document.getElementById("btn-ajouter").addEventListener("click", function() {
                document.getElementById("fond-flou").style.display = "flex";
            });
             document.getElementById("btn-fermer").addEventListener("click", function() {
                document.getElementById("fond-flou").style.display = "none";
            });
        </script>
    </body>
</html>