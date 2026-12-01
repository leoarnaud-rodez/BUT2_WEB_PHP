<?php
	require 'tp5Modele.php';

	$erreurBD = false; // passe à true si la base de données est inaccessible
	$insertionFaite = false; // passe à true quand l'insertion a réussi

	try {
		$pdo = connecte();
		$resultats = recupCategorie($pdo);
		
		// variables de classes d'erreur ou non
		if (isset($_POST['codeClient']) && $_POST['codeClient'] == "" && strlen($_POST['codeClient']) <= 15) {	
			$classCodeClient = "enRouge";
		} else { $classCodeClient = ""; }
		if (isset($_POST['nomMagasin']) && $_POST['nomMagasin'] == "" && strlen($_POST['nomMagasin']) <= 35) {	
			$classNomMagasin = "enRouge";
		} else { $classNomMagasin = ""; }
		if (isset($_POST['responsable']) && $_POST['responsable'] == "" && strlen($_POST['responsable']) <= 35) {	
			$classNomResponsable = "enRouge";
		} else { $classNomResponsable = ""; }
		if (isset($_POST['adresse1']) && $_POST['adresse1'] == "" && strlen($_POST['adresse1']) <= 35) {	
			$classAdresseUn = "enRouge";
		} else { $classAdresseUn = ""; }
		if (isset($_POST['adresse2']) && $_POST['adresse2'] == "" && strlen($_POST['adresse2']) <= 35) {	
			$classAdresseDeux = "enRouge";
		} else { $classAdresseDeux = ""; }
		if (isset($_POST['cdp']) && $_POST['cdp'] == "" && !preg_match("/^(?:0[1-9]|[1-8]\d|9[0-8])\d{3}$/",$_POST['cdp'])) {	
			$classCodePostal = "enRouge";
		} else { $classCodePostal = ""; }
		if (isset($_POST['ville']) && $_POST['ville'] == "" && strlen($_POST['ville']) <= 35) {	
			$classVille = "enRouge";
		} else { $classVille = ""; }
		if (isset($_POST['categorie']) && $_POST['categorie'] == "") {	 // tester l'existance dans la BD
			$classCategorie = "enRouge";
		} else { $classCategorie = ""; }
		if (isset($_POST['noTel']) && $_POST['noTel'] == "" && !preg_match("/^[0-9]{10}$/",$_POST['noTel'])) {	
			$classNumTel = "enRouge";
		} else { $classNumTel = ""; }
		if (isset($_POST['mail']) && $_POST['mail'] == "" && !filter_var($_POST['mail'], FILTER_VALIDATE_EMAIL)) {	
			$classAdresseMail = "enRouge";
		} else { $classAdresseMail = ""; }


		// tests d'existence dans $_POST
		if (isset($_POST['codeClient'], $_POST['nomMagasin'], $_POST['responsable'], $_POST['adresse1'], $_POST['adresse2'], $_POST['cdp'], $_POST['ville'], $_POST['categorie'], $_POST['noTel'], $_POST['mail'])
			&& $_POST['codeClient'] != "" && $_POST['nomMagasin'] != "" && $_POST['responsable'] != "" && $_POST['adresse1'] != ""
			&& $_POST['cdp'] != "" && $_POST['ville'] != "" && $_POST['categorie'] != "" && $_POST['noTel'] != "" && $_POST['mail'] != "") {
			$idCree = insererClient($pdo, $_POST['codeClient'], $_POST['nomMagasin'], $_POST['responsable'], $_POST['adresse1'], $_POST['adresse2'], $_POST['cdp'], $_POST['ville'], $_POST['categorie'], $_POST['noTel'], $_POST['mail']);
			$insertionFaite = true;
		}
	} catch(PDOException $e) {
		// on n'affiche pas le détail de l'erreur à l'utilisateur
		$erreurBD = true;
	}
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="utf-8">
		<title>TP 5 SQL dans un langage de programmation PDO</title>
		
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

		
		<!-- Lien vers mon CSS -->
		<link href="TP5-PDO.css" rel="stylesheet">					
    </head>

	<body>
		<?php
		if ($erreurBD) {
		?>
			<div class="container">
				<div class="col-12  cadre">
				<h1>Le formulaire d'inscription est momentanément indisponible, veuillez réessayer plus tard.</h1>
				</div>
			</div>
		<?php	
		} else if ($insertionFaite) { // les données sont insérées : on n'affiche plus le formulaire
		?>
			<div class="container">
				<div class="col-12  cadre">
				<h1>Insertion dans la base de données effectuée.</h1>
				<h1>Id de l'enregistrement créé : <?php echo htmlspecialchars($idCree); ?></h1>
				</div>
			</div>
		<?php
		} else { // fin du if qui affiche un message sans charger le formulaire en cas d'erreur et début de l'affichage du formulaire.
		?>
			<div class="container">
				<div class="col-12  cadre">		
				<h1>Formulaire d'inscription</h1><br>				
					<form method="post" action="TP5-PDO-Q3.php">
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="codeClient" class=<?php echo $classCodeClient ?>>Code Client : </label>
								<input type="text" name="codeClient" id="codeClient" placeholder="Code client (maximum 15 caractères)" class="form-control" value="<?php if (isset($_POST['codeClient'])) { echo htmlspecialchars($_POST['codeClient']); } ?>">
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col-md-12">
								<label for="nomMagasin" class=<?php echo $classNomMagasin ?>>Nom magasin : </label>
								<input type="text" name="nomMagasin" id="nomMagasin" placeholder="Nom du magasin (maximum 35 caractères)" class="form-control" value="<?php if (isset($_POST['nomMagasin'])) { echo htmlspecialchars($_POST['nomMagasin']); } ?>"> 
							</div>
							<div class="form-group col-md-12">
								<label for="responsable" class=<?php echo $classNomResponsable ?>>Nom du Responsable : </label>
								<input type="text" name="responsable" id="responsable" placeholder="Nom du responsable (maximum 35 caractères)" class="form-control" value="<?php if (isset($_POST['responsable'])) { echo htmlspecialchars($_POST['responsable']); } ?>">
							</div>
							<div class="form-group col-md-12">
								<label for="adresse1" class=<?php echo $classAdresseUn ?>>Adresse ligne 1 : </label>
								<input type="text" name="adresse1" id="adresse1" placeholder="Ligne d'adresse 1 (maximum 35 caractères)" class="form-control" value="<?php if (isset($_POST['adresse1'])) { echo htmlspecialchars($_POST['adresse1']); } ?>"> 
							</div>
							<div class="form-group col-md-12">
								<label for="adresse2"class=<?php echo $classAdresseDeux ?>>Adresse ligne 2 : </label>
								<input type="text" name="adresse2" id="adresse2" placeholder="Ligne d'adresse 2 (maximum 35 caractères)" class="form-control" value="<?php if (isset($_POST['adresse2'])) { echo htmlspecialchars($_POST['adresse2']); } ?>"> 
							</div>
						</div>
						
						<div class="form-row">
							<div class="form-group col-md-2">
							  <label for="cdp" class=<?php echo $classCodePostal ?>>Code postal :</label>
							  <input type="text" name="cdp" id="cdp" placeholder="5 chiffres (Obligatoire)" class="form-control" value="<?php if (isset($_POST['cdp'])) { echo htmlspecialchars($_POST['cdp']); } ?>">
							</div>
							<div class="form-group col-md-10">
								<label for="ville" class=<?php echo $classVille ?>>Ville : </label>
								<input type="text" name="ville" id="ville" placeholder="Taper votre bureau distributeur (maximum 35 caractères)" class="form-control" value="<?php if (isset($_POST['ville'])) { echo htmlspecialchars($_POST['ville']); } ?>">
							</div>
						</div>
						
						<div class="form-row">
							<div class="form-group col-md-6">
								<label for="categorie" class=<?php echo $classCategorie ?>>Catégorie : </label>
								<?php 
									echo "<select class='form-select' name='categorie'>" ;
									echo "<option><value>Choisir dans la liste</value></option>";
									
									while($ligne = $resultats->fetch() ) { 									
										echo "<option ";															
											echo "value=".htmlspecialchars($ligne->CODE_TYPE);
											if (isset($_POST['categorie']) && $_POST['categorie'] == $ligne->CODE_TYPE) {
												echo " selected";
											}
										echo ">".htmlspecialchars($ligne->DESIGNATION)."</option>";															
									}
									echo "</select>" ;
								?>
							</div>
							<div class="form-group col-md-3">
							  <label for="noTel" class=<?php echo $classNumTel ?>>Numéro de téléphone :</label>
							  <input type="text" name="noTel" id="noTel" placeholder="Format 0565656565" class="form-control" value="<?php if (isset($_POST['noTel'])) { echo htmlspecialchars($_POST['noTel']); } ?>">
							</div>
							<div class="form-group col-md-3">
								<label for="mail" class=<?php echo $classAdresseMail ?>>Adresse Mail : </label>
								<input type="text" name="mail" id="mail" placeholder="Taper votre adresse E-mail" class="form-control" value="<?php if (isset($_POST['mail'])) { echo htmlspecialchars($_POST['mail']); } ?>">
							</div>
						</div>
						<br>
						<button type="submit" class="btn btn-primary btn-block">Valider le formulaire</button>
						<br>
					</form>
				</div>
			</div>
		<?php
		} // fin du else permettant de gérer l'affichage du formulaire si il n'y a pas d'erreurs.
		?>	
	</body>
</html>