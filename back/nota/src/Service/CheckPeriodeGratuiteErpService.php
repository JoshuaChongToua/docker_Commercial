<?php

namespace App\Service;

use App\Repository\EtudeRepository;
use Doctrine\ORM\EntityManagerInterface;

class CheckPeriodeGratuiteErpService
{
    public function __construct(private EtudeRepository $etudeRepo, private EntityManagerInterface $em){}
    function getEtudeEnPeriodeGratuiteErp(): void
    {
        $listeEtudeEnPeriodeGratuite = $this->etudeRepo->findBy(['periode_gratuite_erp' => true]);

        foreach ($listeEtudeEnPeriodeGratuite as $etude) {
            if(new \DateTime() > $etude->getDateFinPeriodeGratuiteErp()){
                echo 'date dépassée' . PHP_EOL;
                $etude->setPeriodeGratuiteErp(false);
                $etude->getCredit()->setSolde(0);
                $this->em->flush();
            }
            else{
                echo 'date encore dans la période'. PHP_EOL;
            }
        }
    }


}