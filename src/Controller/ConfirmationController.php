<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ConfirmationController extends AbstractController
{
    // Ancienne page : son gabarit (confirmation/backoffice.html.twig) n'existe pas et
    // provoquait une erreur 500. La vraie confirmation de réservation est
    // /reservation/confirmation ; cette adresse renvoie donc vers l'accueil.
    #[Route('/confirmation', name: 'app_confirmation')]
    public function index(): Response
    {
        return $this->redirectToRoute('app_accueil');
    }
}
