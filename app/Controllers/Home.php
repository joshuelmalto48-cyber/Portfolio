<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function about()
    {
        echo "This is about page";
        return view('about');
    }
        public function contact(){
        return view('contact');
        
    }
        public function home(){
        return view('home');
    }

}


