<?php

namespace App\MessageHandler;

use App\Message\SaludoAsincrono;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SaludoAsincronoHandler
{
    public function __construct(
        private LoggerInterface $logger
    ) {}

    public function __invoke(SaludoAsincrono $mensaje)
    {
        // 1. Simulamos un proceso que bloquea el sistema durante 5 segundos
        sleep(5);

        // 2. Escribimos en el archivo de logs de Symfony para dejar prueba de que terminó
        $this->logger->info('====== TAREA FINALIZADA ======');
        $this->logger->info('El worker saludó a: ' . $mensaje->nombre);
    }
}