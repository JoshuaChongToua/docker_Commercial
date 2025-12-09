<?php

namespace App\Command;

use App\Service\CreditService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:notif-fin-pack',
    description: 'Cette commande symfony récupere la derniere facture ayant un champs "notification_fin_pack" false  par étude, et verifie si son solde de credits est inferieur à 5. Dans ce cas le super Admin est notifié via mail et par les notifications de  l application et est dirigé vers l achat de crédits. Une fois cela fait on update le champs "notification_fin_pack" de la facture à true',
)]

class NotifFinPackCreditsCommand extends Command
{
    public function __construct(private readonly CreditService $creditService)
    {
        parent::__construct();
    }

    
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->creditService->getSoldeCreditsByEtude();

            return Command::SUCCESS;
        } catch (\Exception $e) {
            echo $e->getMessage();
            return Command::FAILURE;
        }
    }
}
