<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
class MainController extends AbstractController
{
    #[Route(path: '/', name: 'homepage')]
    /**
     * @Route("/home", name="main-home")
     */
    public function home(){
        echo "coucou Idris";
        die();

    }
}