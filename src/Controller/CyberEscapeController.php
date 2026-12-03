<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CyberEscapeController extends AbstractController
{
    #[Route('/cyber-escape', name: 'app_cyber_escape')]
    public function index(): Response
    {
        return $this->render('cyber_escape/index.html.twig');
    }

    #[Route('/cyber-escape/briefing', name: 'app_cyber_escape_briefing')]
    public function briefing(): Response
    {
        return $this->render('cyber_escape/briefing.html.twig');
    }

    #[Route('/cyber-escape/enigmes', name: 'app_cyber_escape_enigmes')]
    public function enigmes(): Response
    {
        return $this->render('cyber_escape/enigmes.html.twig');
    }
}

