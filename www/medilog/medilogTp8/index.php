<?php
	$tentativeConnection = false;
	session_start()
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
		<meta charset="utf-8">
		<title>MEDILOG - TP8 - Accueil</title>
		<!-- Lien vers mon CSS -->
		<link href="css/style.css" rel="stylesheet">
		
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">		
		
		<!-- Police Font Awesome pour les icônes -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
		
   </head>

	<body>
		<div class="container">
			<div class="row"><!--- Ligne d'Entete -->
				<div class="hidden-xs col-sm-12 col-md-3 sansCadre texteCentre">
					<!--- Colonne Logo -->
					<a href="index.php" ><img src="images/medicaments2.jpg" alt="Logo medicaments" id="imageHaut"></a>
				</div>
				<div class="col-12 col-sm-12 col-md-9 sansCadre texteCentre">
					<!--- Colonne Titre -->
					<h1><span class="fas fa-user-md"></span><br>APPLICATION<br>MEDILOG</h1>
				</div>
				<div class="hidden-xs hidden-sm col-md-12 texteCentre">
					<!--- Colonne Présentation -->
					<h2>
						<i class="fas fa-lock fa-2x">&nbsp;</i>
					</h2>
					<div class="texte">	
						 Merci de rentrer votre login et votre mot de passe pour accéder à l'application..<br><br>
					</div>
				</div>
			</div>
			<form action="index.php" method="post">
				<div class="row ligne texte"><!--- Ligne d'Accueil -->
				
					<?php 
					if ($tentativeConnection) { ?>
						<!-- On a essayé de se connecter mais cela a échoué, affichage d'un message d'erreur -->
						<div class="col-12">
							<span class="enRouge"><i class="fas fa-exclamation-circle fa-bounce"></i> Identifiant ou mot de passe incorrect</span> <i class="fas fa-exclamation-circle fa-bounce"></i>
						</div>
					<?php
					}
					?>
					<!--- Contenu -->
					<?php
						$donneesEnvoyees=true;
						$login="";
						
						if (isset($_COOKIE['login'])) {
							$login=$_COOKIE['login'];
						}
						
						$password="";
						
						if (isset($_GET['login']) && $_GET['login']!="") {
							$login=htmlspecialchars($_GET['login']);
						} else {
							$donneesEnvoyees=false;
							$tentativeConnection=false;
						}
						
						if (isset($_GET['password']) && $_GET['password']!="") {
							$login=htmlspecialchars($_GET['password']);
						} else {
							$donneesEnvoyees=false;
							$tentativeConnection=false;
						}
						
						if ($donneesEnvoyees) {
							$_SESSION['login']=$login;
							$_SESSION['password']=$password;
							$_SESSION['maSession']=session_id();
						}
					?>
					<div class="col-md-6 col-12">
						Identifiant : <input type="text" name="login" placeholder="Tapez votre numéro de compte" class="form-control">
					</div>
					<div class="col-md-6 col-12">
						Mot de passe : <input type="password" name="password" placeholder="Tapez votre mot de passe" class="form-control">
						
					</div>
					<div class="col-md-12">
						<input class="btn btn-danger" type="submit" value="Me connecter">
					</div>
								
				</div>
			</form>
		</div>
	</body>
</html>