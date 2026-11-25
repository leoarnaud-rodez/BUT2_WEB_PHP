<?php
	function connecte() {
			
		try {	
			$host = 'localhost';   // Serveur de BD
			$db = 'medicaments';   // Nom de la BD
			$user = 'root';        // User 
			$pass = 'root';        // Mot de passe
			$charset = 'utf8mb4';  // charset utilisé
			
			$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
			
			// Réglage des options
			$options = [                                                                             
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
				PDO::ATTR_EMULATE_PREPARES => false
			];
			
			return new PDO($dsn, $user, $pass, $options); // Connexion PDO	
		} catch (Exception $e) { // Excpetion pour être large
			throw $e;
		}
	}

	function recupTypeMedicament($pdo) {
			
		try {	
			$requete = "SELECT DISTINCT Type FROM medicaments ORDER BY Type ASC"; 		
			return $pdo->query($requete);		
		} catch (Exception $e) { // Excpetion pour être large
			throw $e;
		}
	}
	
	function recupLaboratoire($pdo) {
			
		try {	
			$requete = "SELECT DISTINCT Labo FROM medicaments ORDER BY Labo ASC"; 		
			return $pdo->query($requete);		
		} catch (Exception $e) { // Excpetion pour être large
			throw $e;
		}
	}
	
	function recupResultatRecherche($connexion,$leMotRech,$leTypeRech,$leLaboRech) {
		// Retourne la liste des Medicaments satisfaisant les critères dans un tableau constitué d'élements sous forme d'une collection 

		$tableauRetour=array() ; // Tableau qui sera retourné 
		try {
			$requete="SELECT Designation, Type, Labo FROM medicaments ";
			$criteres="" ; // Liste des critères avec and 
			$tabCriteres=array(); // Liste des valeurs des critères
			
			// Constitution tableau des criteres
			if ($leMotRech!="") {
				// On est passé par le formulaire et on récupère le mot tapé
				$criteres.=" where designation like ? "  ;
				$tabCriteres[]='%'.$leMotRech.'%';
			} 

			if ($leTypeRech!="TOUS") {
				// On est passé par le formulaire et on récupère le type choisi
				if ($criteres!="") {$criteres.=" and ";} else {$criteres.=" where ";}
				$criteres.=" Type = ? "  ;
				$tabCriteres[]=$leTypeRech;
			}
			
			if ($leLaboRech!="TOUS" ) {
				// On est passé par le formulaire et on récupère le laboratoire choisi
				if ($criteres!="") {$criteres.=" and ";} else {$criteres.=" where ";}
				$criteres.=" Labo = ? "  ;
				$tabCriteres[]=$leLaboRech;
			}
			
			$requete.=$criteres." ORDER BY Designation ASC" ;  // fin de la requete, ajous du tris
			
			if ($criteres==""){
				// Pas de critere demandé
				$resultats=$connexion->query($requete);  // Pas de parametres à envoyer
			} else {
				// Au moins 1 critere
				$resultats=$connexion->prepare($requete); // Utilisation d'une requete préparée pour eviter les injection de code
				$resultats->execute($tabCriteres); // Envoi des parametres dans la requete sous forme de tableau
			}
			
			// Remplissage du tableau pour le renvoyer
			while( $ligne = $resultats->fetch() ) {
				$tabMedicament["Designation"]=$ligne->Designation;
				$tabMedicament["Type"]=$ligne->Type;
				$tabMedicament["Labo"]=$ligne->Labo;
				$tableauRetour[]=$tabMedicament;
			}
				
			return $tableauRetour;
		}
		catch ( Exception $e ) {
			throw new PDOException($e->getMessage(), $e->getCode() );
		} 
	}
?>