<?php

namespace App\Controllers;

class monControleur extends BaseController
{
    public function index(): string
    {
		
		//$data = $this->init();
        return view('header').view('index').view('footer');
    }
	
	/*
	public function init()
	{
		return $data;
	}
	*/
	
	public function formulaireContact() 
	{
		return view('/formContact');
	}
	
	public function nombreContact()
	{
		$monModel = new \App\Models\monModel();
		$data['nbContacts'] = $monModel->getNbContact();
		/*
		 * permet de regarder si il existe des données et son type pour $data 
		 * et die() permet d'empecher le reste du programme de continuer 
		 * avec une potentiel erreur dans la variable 
		 *
		var_dump($data['nbContact']);
		die();
		*/
		
		// var_dump($data['nbContacts']);
		// die();
		
		return view('nbContact', $data);
	}
	
	public function listeContact()
	{
		$monModel = new \App\Models\monModel();
		$data['lesContacts'] = $monModel->getLesContacts();
		
		
		return view('/listeContact', $data);
	}
	
	
	public function validationFormulaire()
	{
		
		if(!$this->request->is('post')) {
			$rep = '';
		}
		
		$rules = [
			'nom' => 'required|max_length[50]|min_length[3]',
			'prenom' => 'required|max_length[50]',
			'mail' => 'required|max_length[80]|valid_email',
			'tel' => 'required|max_length[14]',
			'commentaire' => 'max_length[100]',
			];
			
		$data = [
			'nom' => $this->request->getPost('nom'),
			'prenom' => $this->request->getPost('prenom'),
			'mail' => $this->request->getPost('mail'),
			'tel' => $this->request->getPost('tel'),
			'commentaire' => $this->request->getPost('commentaire'),
			];
		
		$monModel = new \App\Models\monModel();
		
		$ajout = $monModel->ajoutContact($data);
		
		
		/*
		var_dump($data['nom']);
		var_dump($data['prenom']);
		var_dump($data['mail']);
		die();
		*/
		
		
		
		if (! $this->validate($rules)) {
			$rep = '';
		}
		else {
			$rep = "Les données ont bien été insérés";
		}
		
		echo $rep;
		return view('formContact', $data);
		
	}	
	
}