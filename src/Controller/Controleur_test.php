<?php
#pour avoir un code propre automatiquement installer terminal: composer require cs-fixer-shim
# puis pour lancer:  ./vendor/bin/php-cs-fixer fix

#debbuger :

#Installer Twig pour creer des templates propres (elle seront situe dans le dossier template)
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; #render
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route; #necessaire pour #[Route]

class Controleur_test extends AbstractController #extend necessaire pour render
{
    #[Route('/')] #url pour envoyer requete
    public function homepage() :Response #reponse ça sert a rien mais c'est plus lisible
    {
        $nb_banane1 = 356;

        $my_ship = [
            'name' => 'Black Pearl',
            'class' => 'Garden',
            'captain' => 'jean luc',
            'status' => 'under construction ',
        ];

        return $this->render('test_template/homepage.html.twig',[
            'nb_banane' => $nb_banane1, #on envoie la variable en tant que nb_banane
            'my_ship' => $my_ship, #base de donné test
        ]);
        #return new Response('<h1> test banane </h1>'); #Reponse --> html ou json
    }
}

?>
