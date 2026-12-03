<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CyberEscapeController extends AbstractController
{
    #[Route('/cyber-escape', name: 'app_cyber_escape', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $session = $request->getSession();

        $success = false;
        $error = null;

        if ($request->isMethod('POST')) {
            $answer = strtoupper(trim(
                $request->request->get('answer', '')
            ));

            $token = $request->request->get('_token', '');

            if (!$this->isCsrfTokenValid('level1', $token)) {
                $error = 'Invalid security token.';
            } elseif ($answer === 'SECRET CODE') {
                $session->set('level1_completed', true);
                $success = true;
            } else {
                $error = 'Incorrect answer. Try again!';
            }
        }

        return $this->render('cyber_escape/index.html.twig', [
            'success' => $success,
            'error' => $error,
            'level1_completed' => $session->get('level1_completed', false),
        ]);
    }

    #[Route('/cyber-escape/briefing', name: 'app_cyber_escape_briefing')]
    public function briefing(): Response
    {
        return $this->render('cyber_escape/briefing.html.twig');
    }
}
