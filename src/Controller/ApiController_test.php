<?php

namespace App\Controller;

use App\Entity\Starship;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ApiController_test extends AbstractController
{
    #[Route(path: '/api/test', name: 'api_test', methods: ['GET'])] # url, surnom, methodes acceptés (Get, Post..)
    public function get_collection(LoggerInterface $logger) : Response
    {
    $ships = [
            new Starship(1, 'Black Pearl', 'Galleon', 'Jack Sparrow', 'operational'),
            new Starship(2, 'Flying Dutchman', 'Ghost Ship', 'Davy Jones', 'cursed'),
            new Starship(3, 'Queen Anne’s Revenge', 'Frigate', 'Blackbeard', 'damaged'),
            new Starship(4, 'HMS Victory', 'Ship of the Line', 'Nelson', 'museum'),
            new Starship(5, 'Sea Serpent', 'Corvette', 'Morgan Black', 'under construction'),
        ];
        # installere serializer pour ligne suivante
        return $this->json($ships);
    }

}
