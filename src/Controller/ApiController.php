<?php

namespace App\Controller;

use App\Entity\Starship;
use App\Repository\Starship_repository;
use Doctrine\ORM\EntityManagerInterface;
use phpDocumentor\Reflection\Types\Null_;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ApiController extends AbstractController
{    #A FAIRE: Recuper la reponse des boutons de homepagestarship pour finir la methode post
    #[Route('/api/starships', name: 'starship_get', methods: ['GET'])]
    public function get_func(Starship_repository $repo,
                             Request $request)
    {
        $action = $request->query->get('action');

        if ($action === 'search') {
            $name = $request->query->get('name');
            return $this->render ('test_template/homepage_Starship.html.twig',[
                'ship_db' => $repo->findByNamePrefix($name), #on envoie la variable en tant que nb_banan
            ]);
        }
        $ship_db = $repo->findAll();

        return $this->render('test_template/homepage_Starship.html.twig',[
            'ship_db' => $ship_db, #on envoie la variable en tant que nb_banan


        ]);
    }



    #[Route('/api/starships',name: 'starship_post',  methods: ['POST'])]
    public function createShip(
        EntityManagerInterface $entityManager,
        Request $request
    ) {
        $contentType = $request->headers->get('Content-Type');

        if (str_contains($contentType, 'application/json')) {
            $data = json_decode($request->getContent(), true);
        } else {
            $data = $request->request->all();
        }

        $name = $data['name'] ?? null;
        $class = $data['class'] ?? null;
        $captain = $data['captain'] ?? null;
        $status = $data['status'] ?? null;
        $price = $data['price'] ?? null;



        if (!$name || !$class || !$captain || !$status) {
            # a fairre + plus tard
            return $this->redirectToRoute('starship_get');
        }
        $ship = new Starship( #Injection dans Entity
                id: null, # sera donné automatiquement quand transfere en sql
                name: $name,
                class: $class,
                captain: $captain,
                status: $status,
                price: $price
            );

        // prepare la requete
        $entityManager->persist($ship);

        // execution de la requete
        $entityManager->flush();

        #$this->get_func();

        return $this->redirectToRoute('starship_get');
        #return new Response('Saved new product with id '.$ship->getId());
    }
    #[Route('/api/starships/{id}', methods: ['DELETE', 'POST'])]
    public function suprShip(
        EntityManagerInterface $entityManager,
        int $id,
        Starship_repository $repo)
    {
        $ship = $repo->find($id);

        $entityManager->remove($ship);
        $entityManager->flush();
        return $this->redirectToRoute('starship_get');
    }

    #[Route('/api/starships/search', methods: ['GET'])]
    public function search(Request $request, Starship_repository $repo)
    {


        return $this->json();
    }
}
