<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
class MainController extends AbstractController
{
    #[Route(path: '/', name: 'dd')]

    public function home(){
        return $this->render('main/home.html.twig');

    }

    #[Route(path: '/test', name: 'bb')]

    public function test(){
        return $this->render('main/test.html.twig');

    }

    #[Route(path: '/test2', name: 'cc')]

    public function test2(){
        return $this->render('main/test2.html.twig');

    }
}

