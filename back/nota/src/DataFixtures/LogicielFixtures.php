<?php

namespace App\DataFixtures;

use App\Entity\Logiciel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LogicielFixtures extends Fixture
{

    public function __construct() {}


    public function load(ObjectManager $manager): void
    {
        $noms = [
            "AC3 Distribution",
            "Activimmo",
            "Alfa Concept",
            "Analysimmo",
            "Apimo",
            "Aptalis",
            "ArchiWIZARD",
            "Atlante Xpert",
            "Axessia",
            "Bati-Cube",
            "BC2E",
            "C2Partner",
            "Casasoft",
            "Crypto",
            "DiagINBOX",
            "Diagnostic Suite",
            "Diffusions",
            "Dii",
            "Distotablet",
            "DjeserDiag",
            "Domus transaction",
            "DPE-Bâtiment",
            "DPEWin",
            "DTImmo",
            "Eco-Diag",
            "Erecie",
            "Esimmo",
            "Expertec",
            "FICHORGA",
            "FIDUCIAL",
            "Fisa-DPE",
            "GENAPI",
            "Gercop",
            "Hektor",
            "Imm'PACT module DPE",
            "Imminence",
            "Immoenfrance",
            "Immostore",
            "Immovision",
            "Ipso Facto",
            "Jview Immobilier",
            "Leximmo",
            "LICIEL Diagnostics",
            "Mig Technology",
            "MLI",
            "Naxos",
            "OBBC",
            "OdigiImmo",
            "Packimmo",
            "PAP",
            "Pericles",
            "Pilotim",
            "Planitron",
            "Rodacom",
            "SiMeTric",
            "Skarabee",
            "Tekimmo",
            "Transactimo",
            "W-TAB",
            "X-immo",
        ];

        foreach ($noms as $nom) {
            $logiciel = new Logiciel();
            $logiciel->setNom($nom);
            $logiciel->setActif(true);
            $manager->persist($logiciel);
        }

        $manager->flush();
    }

}
