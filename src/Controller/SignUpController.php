<?php

namespace App\Controller;

use App\Entity\Users;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SignUpController extends AbstractController
{
        #[Route('/signup', name: 'app_signup')]
        public function index(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher, ValidatorInterface $validator): Response
        {
            $type = $request->query->get('type');
            $existingAdmin = $em->getRepository(Users::class)->findOneBy(['user_type' => 'admin']);
            if ($existingAdmin && $type === 'admin') $type = 'client';

            $errors = [];

            if ($request->isMethod('POST')) {
                $username = $request->request->get('username');
                $plainPassword = $request->request->get('password');
                $phone = (string) $request->request->get('phone'); // cast to string

                $user = new Users();
                $user->setName($username);
                $user->setPhoneNumber($phone);

                $user->setUserType(!$existingAdmin && $type === 'admin' ? 'admin' : 'client');
                $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));

                // Validate entity
                $validationErrors = $validator->validate($user);
                if (count($validationErrors) > 0) {
                    foreach ($validationErrors as $error) {
                        $errors[] = $error->getMessage();
                    }
                } else {
                    $em->persist($user);
                    $em->flush();
                    return $this->redirectToRoute('app_login');
                }
            }

            return $this->render('sign_up/index.html.twig', [
                'user_type' => $type,
                'errors' => $errors,
            ]);
        }
}