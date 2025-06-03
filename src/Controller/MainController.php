<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
class MainController extends AbstractController
{
    #[Route(path: '/', name: 'homepage')]

    public function home(){
        return $this->render('main/home.html.twig');

    }

    #[Route(path: '/bb', name: 'bb')]

    public function test(){
        return $this->render('main/test.html.twig');

    }
}

