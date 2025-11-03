<?php
namespace App\Handler;


use App\Message\CheckDueMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Handler\MessageHandlerInterface;
use Psr\Log\LoggerInterface;


class CheckDueHandler implements MessageHandlerInterface
{
private EntityManagerInterface $em;
private LoggerInterface $logger;


public function __construct(EntityManagerInterface $em, LoggerInterface $logger)
{
$this->em = $em;
$this->logger = $logger;
}


public function __invoke(CheckDueMessage $message)
{
$this->logger->info('CheckDueHandler invoked');
// Implémenter la logique métier : recherche des échéances, envoi des notifications.
}
}