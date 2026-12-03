<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ForensicsController extends AbstractController
{
    #[Route(
        '/cyber-escape/forensics',
        name: 'app_cyber_escape_forensics',
        methods: ['GET', 'POST']
    )]
    public function index(Request $request): Response
    {
        $session = $request->getSession();

        // Current investigation stage
        $stage = $session->get('forensics_stage', 1);

        if ($request->isMethod('POST')) {
            $answer = strtolower(trim(
                (string) $request->request->get('answer', '')
            ));

            $correctAnswers = [
                1 => '45.83.21.90',
                2 => 'svc_archive',
                3 => 'archive-2046',
            ];

            if (isset($correctAnswers[$stage])
                && $answer === $correctAnswers[$stage]) {

                $stage++;

                $session->set('forensics_stage', $stage);

                if ($stage === 4) {
                    $this->addFlash(
                        'success',
                        'Investigation completed. The archive recovery key has been recovered!'
                    );
                } else {
                    $this->addFlash(
                        'success',
                        'Correct evidence! Investigation stage unlocked.'
                    );
                }
            } else {
                $this->addFlash(
                    'error',
                    'Incorrect answer. Analyze the evidence again.'
                );
            }

            return $this->redirectToRoute('app_cyber_escape_forensics');
        }

        return $this->render('cyber_escape/forensics.html.twig', [
            'stage' => $stage,
        ]);
    }
}

