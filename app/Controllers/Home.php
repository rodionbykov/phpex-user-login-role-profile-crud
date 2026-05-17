<?php
namespace PHPEX\Controllers;

use PHPEX\Model\View\View;

class Home
{
    public function index()
    {
        $view = new View('home/index');
        $view->render([
            'message' => 'Welcome to our MVC framework!'
        ]);
    }
}