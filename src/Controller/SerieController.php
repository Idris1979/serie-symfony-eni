<?php

namespace App\Controller;

use App\Entity\Serie;
use App\Form\SerieType;
use App\Repository\SerieRepository;
use DateTime;
use Doctrine\ORM\EntityManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/series', name: 'serie_')]
class SerieController extends AbstractController
{
   // #[Route('/series', name: 'serie_list')]
    #[Route('', name: 'list')]
    public function list(SerieRepository $serieRepository): Response
    {
        $series = $serieRepository->findBestSeries();
        return $this->render('serie/list.html.twig', [
            'series' => $series
        ]);
    }

    //#[Route('/series/details/{id}', name: 'serie_details')]
    #[Route('/details/{id}', name: 'details')]
    public function details(int $id, SerieRepository $serieRepository): Response
    {
        $serie = $serieRepository->find($id);

        if(!$serie){
            throw $this->createNotFoundException("oh no!!!, la série est partie en vacances");
        }

        return $this->render('serie/details.html.twig', ["serie" => $serie
        ]);
    }

    #[Route('/create', name: 'create')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $serie = new Serie();
        $serie->setDateCreated(new DateTime());

        $serieForm = $this->createForm(SerieType::class, $serie);
        $serieForm->handleRequest($request);
        if ($serieForm->isSubmitted() && $serieForm->isValid()){
           $entityManager->persist($serie);
           $entityManager->flush();
           $this->addFlash('success', 'serie added! god job.');
           return $this->redirectToRoute('serie_details', ['id'=> $serie->getId()]);

        }

        return $this->render('serie/create.html.twig', [
            'serieForm'=>$serieForm->createView()
        ]);
    }

    #[Route('//demo', name: 'demo')]
    public function demo(Request $request, EntityManagerInterface $entityManager): Response
    {
        // créer une instance de mon entité
        $serie = new Serie();

        // hydrater toutes les propriétés
        $serie->setName('Game of throne');
        $serie->setBackdrop(backdrop: 'dsljks');
        $serie->setPoster(poster: 'dslj');
        $serie->setDateCreated(new \DateTime("-1 year"));
        $serie->setFirstAirDate(new \DateTime("-6 months"));
        $serie->setLateAirDate(new \DateTime());
        $serie->setGenres(genres:'drama');
        $serie->setOverview(overview: 'dsdsdsds');
        $serie->setPopularity(popularity: 123.00);
        $serie->setVote(vote: 8.2);
        $serie->setStatus(status: 'Canceled');
        $serie->setTmdbId(tmdbId: 329432);
        dump($serie);
        //pour sauvegarder dans la base de données, j'ai besoin d'Entity Manager avec cette
        //ligne commentée mais je peux le passer en argument de la fonction et ce que je vais faire
        //$entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($serie); // j'ai besoin de flush car sans flush ça met juste en mémoire
        $entityManager->flush(); // ici il va mettre dans la bdd
        dump($serie);

       // $entityManager->remove($serie);//pour supprimer ma serie
        //si je veux changer une attribut de mon objet
        $serie->setGenres('Comedy');
        $entityManager->flush();
        return $this->render('serie/create.html.twig', [
        ]);
    }

        #[Route('/delete/{id}', name: 'delete')]
        public function delete(Serie $serie, EntityManagerInterface $entityManager)
        {
            $entityManager->remove($serie);
            $entityManager->flush();

            return $this->redirectToRoute('main_home'); 
    
    }

}
