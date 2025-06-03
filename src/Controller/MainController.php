<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
class MainController extends AbstractController
{
    #[Route(path: '/', name: 'homepage')]

    public function home(){
        echo "coucou Idris";
        die();

    }

    #[Route(path: '/bb', name: 'bb')]

    public function test(){
        echo "couch jour";
        die();

    }
}

