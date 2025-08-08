<?php

namespace App\Controller;

use App\Entity\Season;
use App\Form\SeasonType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class SeasonController extends AbstractController
{
    #[Route('/season/create', name: 'season_create')]
    public function create(Request $request , EntityManagerInterface $entityManager): Response
    {
        $season= new Season();
        $seasoForm = $this->createForm(SeasonType::class, $season);
        $seasoForm->handleRequest($request);

        if($seasoForm->isSubmitted() && $seasoForm->isValid()){
        $entityManager->persist($season);
        $entityManager->flush();
        }
        return $this->render('season/create.html.twig', [
            'seasonForm' => $seasoForm->createView()
        ]);
    }
}
