<?php

namespace App\Controller;

use App\Message\SaludoAsincrono;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use \Symfony\Component\Routing\Attribute\Route;

class PruebaWorkerController extends AbstractController
{
    #[Route('/api/prueba', methods: ['GET'])]
    public function index(Request $request, MessageBusInterface $bus): JsonResponse
    {
        // 1. Despachamos el mensaje hacia Redis

        $dato = $request->query->get("test");
        $bus->dispatch(new SaludoAsincrono('Desarrollador ' . $dato));


        // 2. Retornamos la respuesta INMEDIATA al navegador
        return new JsonResponse([
            'status' => 'Petición recibida.',
            'instruccion' => 'Revisa tu archivo var/log/dev.log en 5 segundos.'
        ], 200);
  
    }
}
