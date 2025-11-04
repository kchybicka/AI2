<?php

namespace App\Controller;

use App\Repository\LocationRepository;
use App\Repository\MeasurementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route('/weather/{id}', name: 'app_weather_city_id', requirements: ['id' => '\d+'])]
    public function cityById(
        Location $location,
        MeasurementRepository $measurementRepository
    ): Response
    {
        $measurements = $measurementRepository->findByLocation($location);

        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'measurements' => $measurements,
        ]);
    }

    #[Route('/weather/{country}/{city}', name: 'app_weather_city', requirements: ['country' => '[A-Z]{2}', 'city' => '.+'])]
    #[Route('/weather/{city}', name: 'app_weather_city_no_country', requirements: ['city' => '[^/\d].*'])]
    public function city(
        string $city,
        LocationRepository $locationRepository,
        MeasurementRepository $measurementRepository,
        ?string $country = null
    ): Response
    {
        $location = $locationRepository->findByNameAndCountry($city, $country);

        if (!$location) {
            throw new NotFoundHttpException('Location not found');
        }

        $measurements = $measurementRepository->findByLocation($location);

        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'measurements' => $measurements,
        ]);
    }
}
