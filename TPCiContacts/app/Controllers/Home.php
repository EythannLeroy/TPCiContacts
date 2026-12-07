<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('header').view('index').view('footer');
    }
	
	public function formContact()
	{
		return view('header').view('formContact').view('footer');
	}
	
	public function nbContact()
	{
		return view('header').view('nbContact').view('footer');
	}
	
	
	
}
