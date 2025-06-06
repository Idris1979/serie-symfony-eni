<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
class MainController extends AbstractController
{
    #[Route(path: '/', name: 'main_home')]

    public function home(){
        $serie = [
            /*
             * ici imagine que je dois mettre mon titre en balise h1 il faut que j'aille de le fichier twig
             * et appliquer un filtre sur la variable serie.title pour me proteger des attaques XSS
             */
            "title" => "<h1>Game of th throne</h1>",
            "year" => 2010,
            "actors" => ["Aland", "Jouri","Dima"]
        ];
        return $this->render('main/home.html.twig', ["myserie" => $serie]);

    }

    #[Route(path: '/test', name: 'main_test')]

    public function test(){

        return $this->render('main/test.html.twig');

    }

    #[Route(path: '/test2', name: 'main_test2')]

    public function test2(){
        return $this->render('main/test2.html.twig');

    }
}

