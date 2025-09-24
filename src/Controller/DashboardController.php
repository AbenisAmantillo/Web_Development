<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $metrics = [
            'active_listings' => 0,
            'monthly_revenue' => '₱0.00',
            'properties_sold' => 0,
            'active_clients' => 0,
            'growth_data' => [
                'listings_growth' => '0%',
                'revenue_growth' => '0%',
                'sold_growth' => '0%',
                'clients_growth' => '0%'
            ]
        ];

        $properties = [
            [
                'id' => 1,
                'title' => 'Modern Villa in Ayala Heights',
                'price' => '₱8,500,000',
                'location' => 'Cebu City, Philippines',
                'status' => 'available',
                'icon' => '🏡'
            ],
            [
                'id' => 2,
                'title' => 'Luxury Condo in IT Park',
                'price' => '₱4,200,000',
                'location' => 'Lahug, Cebu City',
                'status' => 'available',
                'icon' => '🏢'
            ],
            [
                'id' => 3,
                'title' => 'Townhouse in Banilad',
                'price' => '₱6,800,000',
                'location' => 'Banilad, Cebu City',
                'status' => 'available',
                'icon' => '🏘️'
            ],
            [
                'id' => 4,
                'title' => 'Beach House in Mactan',
                'price' => '₱12,000,000',
                'location' => 'Mactan Island, Lapu-Lapu',
                'status' => 'available',
                'icon' => '🏠'
            ]
        ];

        $activities = [
            [
                'icon' => '✅',
                'title' => 'Property Sold',
                'description' => 'Villa in Maria Luisa - 2 hours ago',
                'timestamp' => new \DateTime('-2 hours')
            ],
            [
                'icon' => '📋',
                'title' => 'New Listing',
                'description' => 'Condo in Ayala Center - 5 hours ago',
                'timestamp' => new \DateTime('-5 hours')
            ],
            [
                'icon' => '👤',
                'title' => 'Client Meeting',
                'description' => 'Property viewing scheduled - 1 day ago',
                'timestamp' => new \DateTime('-1 day')
            ],
            [
                'icon' => '💼',
                'title' => 'Contract Signed',
                'description' => 'Townhouse purchase - 2 days ago',
                'timestamp' => new \DateTime('-2 days')
            ],
            [
                'icon' => '📊',
                'title' => 'Market Analysis',
                'description' => 'Q3 report completed - 3 days ago',
                'timestamp' => new \DateTime('-3 days')
            ]
        ];

        return $this->render('dashboard/index.html.twig', [
            'metrics' => $metrics,
            'properties' => $properties,
            'activities' => $activities,
            'company_name' => 'THE AMANTILLO PROPERTY CO.',
            'tagline' => 'Invest with confidence, Live with pride'
        ]);
    }

    #[Route('/api/dashboard/metrics', name: 'api_dashboard_metrics', methods: ['GET'])]
    public function getMetrics(): Response
    {
        $metrics = [
            'active_listings' => rand(40, 60),
            'monthly_revenue' => '₱' . number_format(rand(20, 30), 1) . 'M',
            'properties_sold' => rand(80, 100),
            'active_clients' => rand(140, 180)
        ];

        return $this->json($metrics);
    }

    #[Route('/api/dashboard/activities', name: 'api_dashboard_activities', methods: ['GET'])]
    public function getRecentActivities(): Response
    {
        $activities = [
            [
                'icon' => '✅',
                'title' => 'New Property Sold',
                'description' => 'Condo in Ayala Business Park - Just now',
                'timestamp' => new \DateTime()
            ]
        ];

        return $this->json($activities);
    }
}