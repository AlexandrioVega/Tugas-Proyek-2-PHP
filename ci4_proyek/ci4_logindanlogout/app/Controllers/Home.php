<?php

namespace App\Controllers;

class Home extends BaseController
{

    private function checkLogin()
    {
        if (!session()->get('logged_in')) {
            redirect()->to('/login')->send();
            exit;
        }
    }

    public function index(): string
    {
        $this->checkLogin();
        

       $data = [
              'title' => 'Home Page',
              'content' => view('home')
       ];

       return view('template', $data);
    }
}