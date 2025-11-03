<?php
namespace App\Command;


use App\Message\CheckDueMessage;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;


class DispatchCheckDueCommand extends Command
{
protected static $defaultName = 'app:dispatch-check-due';


private MessageBusInterface $bus;


public function __construct(MessageBusInterface $bus)
{
parent::__construct();
$this->bus = $bus;
}


protected function configure()
{
$this->setDescription('Dispatch CheckDueMessage to async transport');
}


protected function execute(InputInterface $input, OutputInterface $output): int
{
$this->bus->dispatch(new CheckDueMessage());
$output->writeln('Message dispatched');
return Command::SUCCESS;
}
}