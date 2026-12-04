<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CyberEscapeController extends AbstractController
{
    // LEVEL 01 - CRYPTOGRAPHY
    #[Route('/cyber-escape', name: 'app_cyber_escape', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $session = $request->getSession();

        if ($request->isMethod('POST')) {
            $answer = strtoupper(trim($request->request->get('answer', '')));
            $token = $request->request->get('_token', '');

            if (!$this->isCsrfTokenValid('level1', $token)) {
                $this->addFlash('level1_error', 'Invalid security token.');
            } elseif ($answer === 'SECRET CODE') {
                $session->set('level1_completed', true);
                $this->addFlash('level1_success', 'ok');
            } else {
                $this->addFlash('level1_error', 'Incorrect answer. Try again!');
            }

            return $this->redirectToRoute('app_cyber_escape');
        }

        $success = !empty($session->getFlashBag()->get('level1_success'));
        $error = $session->getFlashBag()->get('level1_error')[0] ?? null;

        return $this->render('cyber_escape/index.html.twig', [
            'success' => $success,
            'error' => $error,
            'level1_completed' => $success,
        ]);
    }

    // MISSION BRIEFING
    #[Route('/cyber-escape/briefing', name: 'app_cyber_escape_briefing')]
    public function briefing(): Response
    {
        return $this->render('cyber_escape/briefing.html.twig');
    }

    // LEVEL 02 - SQL INJECTION
    #[Route('/cyber-escape/level2', name: 'app_cyber_escape_level2', methods: ['GET', 'POST'])]
    public function level2(Request $request): Response
    {
        $session = $request->getSession();

        if (!$session->get('level1_completed', false)) {
            return $this->redirectToRoute('app_cyber_escape');
        }

        $loginError = null;
        $flagError = null;
        $loginSuccess = $session->get('level2_login_success', false);

        if ($request->isMethod('POST')) {
            $action = $request->request->get('action', 'login');
            $token = $request->request->get('_token', '');

            // LOGIN
            if ($action === 'login') {
                $username = $request->request->get('username', '');
                $password = $request->request->get('password', '');

                if (!$this->isCsrfTokenValid('level2_login', $token)) {
                    $loginError = 'Invalid security token.';
                } else {
                    $combinedInput = $username . ' ' . $password;

                    // Simulation pédagogique de SQL Injection
                    $patterns = [
                        "/('|%27)\\s*OR\\s*('?\\d+'?\\s*=\\s*'?\\d+'?|TRUE)/i",
                        "/\\bOR\\s+\\d+\\s*=\\s*\\d+/i",
                        "/\\bOR\\s+TRUE\\b/i",
                    ];

                    $sqliDetected = false;

                    foreach ($patterns as $pattern) {
                        if (preg_match($pattern, $combinedInput) === 1) {
                            $sqliDetected = true;
                            break;
                        }
                    }

                    if ($sqliDetected) {
                        $loginSuccess = true;
                        $session->set('level2_login_success', true);
                    } else {
                        $loginError = 'ACCESS DENIED: Invalid credentials.';
                    }
                }
            }

            // FLAG VALIDATION
            elseif ($action === 'validate_flag') {
                $flag = trim($request->request->get('flag', ''));

                if (!$this->isCsrfTokenValid('level2_flag', $token)) {
                    $flagError = 'Invalid security token.';
                } elseif (!$loginSuccess) {
                    $flagError = 'Complete the login challenge first.';
                } elseif (hash_equals('CYBER{SQLI_ACCESS_GRANTED}', $flag)) {
                    $session->set('level2_completed', true);

                    return $this->redirectToRoute('app_cyber_escape_level3');
                } else {
                    $flagError = 'Incorrect flag. Try again!';
                }
            }
        } else {
            // Rechargement : on redemande username et password
            $session->remove('level2_login_success');
            $loginSuccess = false;
        }

        return $this->render('cyber_escape/level2.html.twig', [
            'login_error' => $loginError,
            'login_success' => $loginSuccess,
            'flag_error' => $flagError,
            'level2_completed' => $session->get('level2_completed', false),
        ]);
    }

    // LEVEL 03 - REVERSE ENGINEERING
    #[Route('/cyber-escape/level3', name: 'app_cyber_escape_level3', methods: ['GET', 'POST'])]
    public function level3(Request $request): Response
    {
        $session = $request->getSession();

        if ($request->isMethod('POST')) {
            $answer = strtoupper(trim($request->request->get('answer', '')));
            $token = $request->request->get('_token', '');

            if (!$this->isCsrfTokenValid('level3', $token)) {
                $this->addFlash('level3_error', 'Invalid security token.');
            } elseif (hash_equals('MUSEUM42', $answer)) {
                $session->set('level3_completed', true);
                $this->addFlash('level3_success', 'ok');
            } else {
                $this->addFlash('level3_error', 'Incorrect password. Try again!');
            }

            return $this->redirectToRoute('app_cyber_escape_level3');
        }

        $success = !empty($session->getFlashBag()->get('level3_success'));
        $error = $session->getFlashBag()->get('level3_error')[0] ?? null;

        return $this->render('cyber_escape/level3.html.twig', [
            'success' => $success,
            'error' => $error,
        ]);
    }
     // LEVEL 04 - PWN (BUFFER OVERFLOW)
    #[Route('/cyber-escape/level4', name: 'app_cyber_escape_level4', methods: ['GET', 'POST'])]
    public function level4(Request $request): Response
    {
        $session = $request->getSession();

        if (!$session->get('level3_completed', false)) {
            return $this->redirectToRoute('app_cyber_escape_level3');
        }

        if ($request->isMethod('POST')) {
            $payload = $request->request->get('payload', '');
            $token = $request->request->get('_token', '');

            // Simulation : les octets après le 16e écrasent "role"
            $role = strlen($payload) > 16 ? substr($payload, 16) : 'GUEST';

            if (!$this->isCsrfTokenValid('level4', $token)) {
                $this->addFlash('level4_error', 'Invalid security token.');
            } elseif ($role === 'ADMIN') {
                $session->set('level4_completed', true);
                $this->addFlash('level4_success', 'ok');
            } elseif (strlen($payload) > 16) {
                $this->addFlash('level4_error', 'Overflow detected! role = ' . $role);
            } else {
                $this->addFlash('level4_error', 'ACCESS DENIED: role = GUEST');
            }

            return $this->redirectToRoute('app_cyber_escape_level4');
        }

        return $this->render('cyber_escape/level4.html.twig', [
            'success' => !empty($session->getFlashBag()->get('level4_success')),
            'error' => $session->getFlashBag()->get('level4_error')[0] ?? null,
        ]);
    }
     // LEVEL 05 - NETWORK SECURITY
    #[Route('/cyber-escape/level5', name: 'app_cyber_escape_level5', methods: ['GET', 'POST'])]
    public function level5(Request $request): Response
    {
        $session = $request->getSession();

        if (!$session->get('level4_completed', false)) {
            return $this->redirectToRoute('app_cyber_escape_level4');
        }

        if ($request->isMethod('POST')) {
            $ip = trim($request->request->get('ip', ''));
            $password = trim($request->request->get('password', ''));
            $token = $request->request->get('_token', '');

            if (!$this->isCsrfTokenValid('level5', $token)) {
                $this->addFlash('level5_error', 'Invalid security token.');
            } elseif ($ip === '10.0.0.66' && hash_equals('N3T_Sh13ld', $password)) {
                $session->set('level5_completed', true);
                $this->addFlash('level5_success', 'ok');
            } else {
                $this->addFlash('level5_error', 'Wrong report. Analyze the capture again!');
            }

            return $this->redirectToRoute('app_cyber_escape_level5');
        }

        return $this->render('cyber_escape/level5.html.twig', [
            'success' => !empty($session->getFlashBag()->get('level5_success')),
            'error' => $session->getFlashBag()->get('level5_error')[0] ?? null,
        ]);
    }
}