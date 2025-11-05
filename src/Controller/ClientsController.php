<?php

namespace App\Controller;

use App\Repository\UsersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;


#[Route('/clients')]
class ClientsController extends AbstractController
{
    #[Route('/', name: 'app_clients_index', methods: ['GET'])]
    public function index(UsersRepository $usersRepository): Response
    {
        // Get all users with type 'client'
        $clients = $usersRepository->findBy(['user_type' => 'client']);
        
        return $this->render('clients/index.html.twig', [
            'clients' => $clients,
            'total_clients' => count($clients),
        ]);
    }

    #[Route('/{id}', name: 'app_client_delete', methods: ['POST'])]
public function delete(Request $request, UsersRepository $usersRepository, EntityManagerInterface $em, int $id): Response
{
    $client = $usersRepository->find($id);

    if (!$client) {
        throw $this->createNotFoundException('Client not found');
    }

    // Validate CSRF token
    if ($this->isCsrfTokenValid('delete' . $client->getId(), $request->request->get('_token'))) {
        $em->remove($client);
        $em->flush();
    }

    return $this->redirectToRoute('app_clients_index');
}
}