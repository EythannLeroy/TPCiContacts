<?php 

namespace App\Models;
 
use CodeIgniter\Model; 

	class monModel extends Model
	{
		// fonctionnel
		public function getLesContacts() 
		{
			$db = \Config\Database::connect(); 
			$builder = $db->table('Contacts'); 
			$results = $builder->get(); 
			$db->close();  
			return $results->getResultArray(); 
		}
		
		// fonctionnel
		public function getNbContact()
		{
			$db = \Config\Database::connect(); 
			$builder= $db->table('Contacts');
			$builder->selectCount('nom');
			$query = $builder->get(); 
			
			// var_dump($query);
			// die();
			
			$result = $query->getResult(); 
			
			// var_dump($result);
			// die();
			
			$db->close();
			return $result[0]->nom;
		}
		
		
		/*
		 * version fonctionnel sans helper
		 *
		public function getNbContact()
		{
			$db = \Config\Database::connect(); 
			$sql = "SELECT COUNT(*) AS nb FROM Contacts"; 
			$results = $db->query($sql);
			$row = $results->getRow();
			$db->close();  
			return $row->nb;
		}
		*/
		
		// fonctionnel
		/*
		public function ajoutContact($data)
		{
			$db = \Config\Database::connect();
			$builder = $db->table('Contacts');
			$builder->insert($data);
			$db->close();
			
		}
		*/
		
		
		// fontionnel
		public function ajoutContact($data)
		{
			$db = \Config\Database::connect();
			$pQuery = $db->prepare(static fn ($db) => $db->table('Contacts')->insert([
				'nom'    => 'x',
				'prenom'   => 'y',
				'mail' => 'z',
				'tel' => 'z',
				'commentaire' => 'z',
			]));
			
			/*
			$nom = $data['nom'];
			$prenom = $data['prenom'];
			$mail = $data['mail'];
			$tel = $data['tel'];
			$commentaire = $data['commentaire'];

			$results = $pQuery->execute($nom, $prenom, $mail, $tel, $commentaire);
			*/
			
			$results = $pQuery->execute(
				$data['nom'], 
				$data['prenom'], 
				$data['mail'], 
				$data['tel'], 
				$data['commentaire']);
		}
		
		
		// fonctionnel 
		/*
		public function ajoutContact($data)
		{
			$db = \Config\Database::connect(); 
			$sql = "INSERT INTO Contacts(nom, prenom, mail, tel, commentaire) 
					VALUES (".$db->escape($data['nom']).",
					".$db->escape($data['prenom']).",
					".$db->escape($data['mail']).",
					".$db->escape($data['tel']).",
					".$db->escape($data['commentaire']).")"; 
			$results = $db->query($sql); 
			$db->close();
		}
		*/
	}