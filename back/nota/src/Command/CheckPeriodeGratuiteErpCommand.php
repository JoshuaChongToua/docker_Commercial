<?php

namespace App\Command;

use App\Service\CheckPeriodeGratuiteErpService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:check-periode-gratuite-erp',
    description: 'Permet de verifier les dates de fin de période d\'essai ERP et de reset les crédits à lancer idéalement toutes les heures ou demi heures',
)]
class CheckPeriodeGratuiteErpCommand extends Command
{
    public function __construct(private CheckPeriodeGratuiteErpService $checkPeriodeGratuiteErpService)
    {
        parent::__construct();
    }

//    protected function configure(): void
//    {
//        $this
//            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
//            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
//        ;
//    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $this->checkPeriodeGratuiteErpService->getEtudeEnPeriodeGratuiteErp();
            return Command::SUCCESS;
        } catch (\Exception $e) {
            echo $e->getMessage();
            return COMMAND::FAILURE;
        }
    }
}
