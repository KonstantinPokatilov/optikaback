<?php

namespace App\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomePageController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function index(): Response
    {
        $isAdmin = false;
        $isDoctor = false;

        $user = $this->getUser();

        if ($user instanceof User) {
            $isAdmin = $user->isAdmin();
            $isDoctor = $user->isDoctor();
        }

        return $this->render('home_page/index.html.twig', [
            'controller_name' => 'HomePageController',
            'isAdmin' => $isAdmin,
            'isDoctor' => $isDoctor,
        ]);
    }
}
