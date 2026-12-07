<html>
	<body>
		<?= validation_list_errors() ?>
		<?= form_open('/monControleur/validationFormulaire');  ?>
	
			<?= form_label('Nom : '); ?>
				<?= form_input('nom', set_value('nom')); ?>
				</br>
				</br>
			<?= form_label('Prenom : '); ?>
				<?= form_input('prenom', set_value('prenom')); ?>
				</br>
				</br>
			<?= form_label('Mail : '); ?>
				<?= form_input('mail', set_value('mail')); ?>
				</br>
				</br>
			<?= form_label('Téléphone : '); ?>
				<?= form_input('tel', set_value('tel')); ?>
				</br>
				</br>
			<?= form_label('Commentaire : '); ?>
				<?= form_textarea('commentaire', set_value('commentaire')); ?>
				</br>
				</br>
		
			<?= form_submit('envoie', 'Ajouter'); ?>
		<?= form_close(); 
		
		/*
		var_dump($data['nom']);
		var_dump($data['prenom']);
		var_dump($data['mail']);
		*/
		
		if($data != null){
			echo ol($data['nom']);
			echo ol($data['prenom']);
			echo ol($data['mail']);
			echo ol($data['tel']);
			echo ol($data['commentaire']);
		}
		
		?>
	</body>
</html>