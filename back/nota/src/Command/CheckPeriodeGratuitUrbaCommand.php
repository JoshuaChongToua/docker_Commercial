<?php

namespace App\Command;

use App\Service\TraitementPeriodeGratuitUrbaService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:check-periode-gratuit-urba',
    description: 'Check les dates de fin de periodes d\'essai urba des clients et met fin à la période d\'essai urba si la date est dépassée.'
)]
class CheckPeriodeGratuitUrbaCommand extends Command
{
    public function __construct(private readonly TraitementPeriodeGratuitUrbaService $traitementPeriodeGratuitUrba)
    {
        parent::__construct();
    }


    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->traitementPeriodeGratuitUrba->getAllClientPeriodeGratuitUrba();

            return Command::SUCCESS;
        } catch (\Exception $e) {
            echo $e->getMessage();
            return Command::FAILURE;
        }
    }
}
