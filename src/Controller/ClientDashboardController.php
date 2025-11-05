<?php

namespace App\Controller;

use App\Repository\PropertyRepository;
use App\Repository\FurnitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ClientDashboardController extends AbstractController
{
    #[Route('/client_dashboard', name: 'app_client_dashboard')]
    public function index(PropertyRepository $propertyRepository, FurnitureRepository $furnitureRepository): Response
    {
        // Get featured properties (you can add a featured field to Property entity)
        $featuredProperties = $propertyRepository->findBy([], ['id' => 'DESC'], 6);
        
        // Get available furniture - handle both "Available" and "available" status
        try {
            $availableFurniture = $furnitureRepository->findBy(['status' => 'Available'], ['id' => 'DESC'], 6);
            if (empty($availableFurniture)) {
                // Try lowercase if no results
                $availableFurniture = $furnitureRepository->findBy(['status' => 'available'], ['id' => 'DESC'], 6);
            }
        } catch (\Exception $e) {
            // If there's an error, just get all furniture
            $availableFurniture = $furnitureRepository->findBy([], ['id' => 'DESC'], 6);
        }
        
        // Get statistics
        try {
            $totalProperties = count($propertyRepository->findAll());
            $totalFurniture = count($furnitureRepository->findAll());
        } catch (\Exception $e) {
            $totalProperties = 0;
            $totalFurniture = 0;
        }
        
        return $this->render('client_dashboard/index.html.twig', [
            'featured_properties' => $featuredProperties,
            'available_furniture' => $availableFurniture,
            'total_properties' => $totalProperties,
            'total_furniture' => $totalFurniture,
        ]);
    }
}