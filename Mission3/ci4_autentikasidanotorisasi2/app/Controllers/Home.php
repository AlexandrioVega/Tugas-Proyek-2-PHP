<?php
namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Home Page',
            'content' => view('home')
        ];

        return view('template', $data);
    }
}
