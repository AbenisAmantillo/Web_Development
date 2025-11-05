<?php

namespace App\Controller;

use App\Entity\Furniture;
use App\Form\FurnitureType;
use App\Repository\FurnitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/furniture')]
final class FurnitureController extends AbstractController
{
    #[Route(name: 'app_furniture_index', methods: ['GET'])]
    public function index(FurnitureRepository $furnitureRepository): Response
    {
        return $this->render('furniture/index.html.twig', [
            'furniture' => $furnitureRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_furniture_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $furniture = new Furniture();
        $form = $this->createForm(FurnitureType::class, $furniture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle image upload
            $imageFile = $form->get('imageFile')->getData();
            
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('furniture_images_directory'),
                        $newFilename
                    );
                    
                    $furniture->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload image');
                }
            }

            $entityManager->persist($furniture);
            $entityManager->flush();

            return $this->redirectToRoute('app_furniture_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('furniture/new.html.twig', [
            'furniture' => $furniture,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_furniture_show', methods: ['GET'])]
    public function show(Furniture $furniture): Response
    {
        return $this->render('furniture/show.html.twig', [
            'furniture' => $furniture,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_furniture_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Furniture $furniture, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(FurnitureType::class, $furniture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle image upload
            $imageFile = $form->get('imageFile')->getData();
            
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('furniture_images_directory'),
                        $newFilename
                    );
                    
                    // Delete old image if exists
                    if ($furniture->getImage()) {
                        $oldImagePath = $this->getParameter('furniture_images_directory').'/'.$furniture->getImage();
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    
                    $furniture->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Failed to upload image');
                }
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_furniture_index');
        }

        return $this->render('furniture/edit.html.twig', [
            'furniture' => $furniture,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_furniture_delete', methods: ['POST'])]
    public function delete(Request $request, Furniture $furniture, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$furniture->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($furniture);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_furniture_index', [], Response::HTTP_SEE_OTHER);
    }
}
