<?php


namespace App\DataFixtures;

use DateTimeImmutable;

class fakeDatas
{

    private $siren = [
        '387622327',
        '828730796',
        '500090998',
        '833206923',
        '514068881',
        '490842440',
        '887614295',
        '451124218',
        '414870295',
        '477596167'
    ];
    /**
     * societes
     *
     * @var array
     */
    private $societes = [
        'Notaires du Grand Pavois',
        'Étude notariale Lumière & Associés',
        'SCP Varenne & Hautbois',
        'Cabinet Renard & Gauthier',
        'Étude notariale des Coteaux',
        'SCP Briand et Fils Notaires',
        'Notaires des Arcades',
        'Étude notariale Lemoine & Châtillon',
        'SCP Rivière et Lac',
        'Cabinet Notarial Fontaine & Boisvert',
    ];


    private $numerosTelephone = [
        "0123456789",
        "0234567890",
        "0345678901",
        "0456789012",
        "0567890123",
        "0198765432",
        "0287654321",
        "0376543210",
        "0465432109",
        "0554321098",
        "0111223344",
        "0222334455",
        "0333445566",
        "0444556677",
        "0555667788",
        "0112345678",
        "0223456789",
        "0334567890",
        "0445678901",
        "0556789012"
    ];
    private $numerosMobiles = [
        "0601020304",
        "0612345678",
        "0623456789",
        "0634567890",
        "0645678901",
        "0656789012",
        "0667890123",
        "0678901234",
        "0689012345",
        "0690123456",
        "0701020304",
        "0712345678",
        "0723456789",
        "0734567890",
        "0745678901",
        "0756789012",
        "0767890123",
        "0778901234",
        "0789012345",
        "0790123456"
    ];
    private $noms = [
        "Martin",
        "Dubois",
        "Leroy",
        "Moreau",
        "Lambert",
        "Dupont",
        "Laurent",
        "Garcia",
        "Bonnet",
        "Francois",
        "Rossi",
        "Lefevre",
        "Durand",
        "Girard",
        "Roux",
        "Lemoine",
        "Petit",
        "Caron",
        "Mercier",
        "Dupuis"
    ];
    private $prenoms = [
        "Lucas",
        "Emma",
        "Louis",
        "Chloe",
        "Adam",
        "Lea",
        "Gabriel",
        "Lina",
        "Jules",
        "Lena",
        "Raphael",
        "Ines",
        "Arthur",
        "Manon",
        "Hugo",
        "Jade",
        "Leo",
        "Zoe",
        "Nathan",
        "Lola"
    ];
    private $adresses = [
        "1 rue de la Paix",
        "8 avenue des Champs-Élysées",
        "25 rue du Faubourg Saint-Honoré",
        "12 boulevard Haussmann",
        "6 place de la Concorde",
        "9 rue de Rivoli",
        "17 rue Royale",
        "3 rue de la République",
        "11 avenue de l'Opéra",
        "4 rue Cambon",
        "2 rue de Castiglione",
        "7 quai d'Orsay",
        "10 rue de Solférino",
        "15 rue de Varenne",
        "19 boulevard Malesherbes",
        "5 rue du Bac",
        "18 avenue Montaigne",
        "14 rue de l'Université",
        "22 rue de la Boétie",
        "13 rue de la Rochefoucauld"
    ];
    private $codesPostaux = [
        "13001",
        "31000",
        "44000",
        "59000",
        "67000",
        "75001",
        "83000",
        "21000",
        "33000",
        "54000",
        "72000",
        "35000",
        "49000",
        "66000",
        "88000",
        "25000",
        "86000",
        "34000",
        "27000",
        "42000"
    ];
    private $villes = [
        "Paris",
        "Marseille",
        "Lyon",
        "Toulouse",
        "Nice",
        "Nantes",
        "Strasbourg",
        "Montpellier",
        "Bordeaux",
        "Lille",
        "Rennes",
        "Reims",
        "Le Havre",
        "Saint-Étienne",
        "Toulon",
        "Grenoble",
        "Dijon",
        "Angers",
        "Nîmes",
        "Villeurbanne"
    ];

    private $commentaires = [
        "Pollution de l'air critique",
        "Risque d'inondation élevé",
        "Zone industrielle polluée",
        "Niveau d'ozone inquiétant",
        "Déchets toxiques signalés",
        "Risque de contamination",
        "Qualité de l'eau dégradée",
        "Bruit urbain excessif",
        "Vapeurs chimiques détectées",
        "Sol contaminé détecté",
        "Pollution marine en hausse",
        "Déforestation alarmante",
        "Pollution lumineuse croît",
        "Gaz à effet de serre",
        "Risque de feu de forêt",
        "Déversement de pétrole",
        "Microplastiques trouvés",
        "Pesticides dangereux",
        "Nappes phréatiques à risque",
        "Incendies fréquents"
    ];
    private $typeFact = [
        'ABONNEMENT',
        'PACK-CREDIT',
        'PIECE-URBANISME',
        'PACK-URBANISME',
    ];

    private $moyenPaiement = [
        'PRELEVEMENT',
        'CB',
        'VIREMENT',
    ];

    private $titreConversation = [
        "Problème de téléchargement de rapport",
        "Erreur 404 sur le document",
        "Lien de téléchargement invalide",
        "Document non disponible",
        "Chargement du rapport interminable",
        "Format de fichier non supporté",
        "Problème d'authentification",
        "Document corrompu",
        "Rapport incomplet ou manquant",
        "Erreur de serveur",
        "Document non trouvé",
        "Impossible d'ouvrir le PDF",
        "Temps de réponse long",
        "Données erronées dans le document",
        "Site inaccessible",
        "Lien du document expiré",
        "Qualité du fichier téléchargé",
        "Compatibilité navigateur",
        "Erreur de paiement",
        "Problème technique non résolu"
    ];

    private $messages = [
        "Impossible de télécharger mon rapport.",
        "Erreur 404 lors de l'accès au document.",
        "Le lien de téléchargement est invalide.",
        "Mon document n'est pas disponible.",
        "Chargement interminable du rapport.",
        "Format de fichier non supporté.",
        "Problème d'authentification.",
        "Document corrompu à la réception.",
        "Rapport incomplet ou manquant.",
        "Erreur de serveur, réessayez plus tard.",
        "Message d'erreur 'Document non trouvé'.",
        "Impossible d'ouvrir le PDF reçu.",
        "Temps de réponse très long.",
        "Données erronées dans le document.",
        "Site inaccessible pendant des heures.",
        "Document expiré, lien non valide.",
        "Mauvaise qualité du fichier téléchargé.",
        "Problème de compatibilité navigateur.",
        "Erreur de paiement à la validation.",
        "Problème technique non résolu."
    ];

    private $bics = [
        "BNPAFRPPXXX",
        "AGRIFRPPXXX",
        "CMCIFRPPXXX",
        "SGFRFRPPXXX",
        "CCFRFRPPXXX",
        "PSSTFRPPXXX",
        "CRLYFRPPXXX",
        "BSUIFRPPXXX",
        "SOGEFRPPXXX",
        "CMBRFR2BXXX",
        "CEPAFRPPXXX",
        "BDFEFR2LXXX",
        "AXAFRPPXXX",
        "CCBPFRPPXXX",
        "BNCEFRPPXXX",
        "BCMRFRPPXXX",
        "BOUSFRPPXXX",
        "BDESFRPPXXX",
        "BCPPFRPPXXX",
        "NORDFRPPXXX",
        "GENOFRPPXXX",
        "SOGEFRPPXXX",
        "PSSTFRPPXXX",
        "UBSWFRPPXXX",
        "CCBPFRPPXXX",
        "CICFFRPPXXX",
        "BSUIFRPPXXX",
        "CMBRFRPPXXX",
        "CCOPFRPPXXX",
        "CRLYFRPPXXX",
        "BDFEFRPPXXX",
        "BSUIFRPPXXX",
        "SGFRFRPPXXX",
        "BNPAFRPPXXX",
        "BICFFRPPXXX",
        "CMCIFRPPXXX",
        "AGRIFRPPXXX",
        "NORDFRPPXXX",
        "BICFFRPPXXX",
        "BDESFRPPXXX",
        "CCOPFRPPXXX",
        "AXAFRPPXXX",
        "GENOFRPPXXX",
        "UBSWFRPPXXX",
        "NORDFRPPXXX",
        "CMBRFRPPXXX",
        "BOUSFRPPXXX",
        "CMCIFRPPXXX",
        "BNPAFRPPXXX",
        "SGFRFRPPXXX"
    ];
    private $formesJuridiques = [
        "SCP (Société Civile Professionnelle)",
        "SELARL (Société d'Exercice Libéral à Responsabilité Limitée)",
        "SELAS (Société d'Exercice Libéral par Actions Simplifiée)",
        "SELCA (Société d'Exercice Libéral en Commandite par Actions)",
        "SELAF (Société d'Exercice Libéral à Forme Anonyme)",
        "Société Civile de Moyens (SCM)",
        "Société de Participations Financières de Professions Libérales (SPFPL)",
        "Entreprise Individuelle",
        "Société Civile Immobilière (SCI)",
        "Société d'Exercice Libéral à Responsabilité Professionnelle (SELARL)",
        "Société en Nom Collectif (SNC)",
        "Société Anonyme (SA)",
        "Société à Responsabilité Limitée (SARL)",
        "Société par Actions Simplifiée (SAS)",
        "Groupement d'Intérêt Économique (GIE)",
        "Association",
        "Coopérative",
        "Fondation",
        "Établissement Public"
    ];

    private $libelleTypeNotification = [
        "Demande Erp",
        "Demande Urbanisme",
        "Administration",
        "Information"
    ];

    private $adressesIp = [
        "192.168.0.1",
        "192.168.0.2",
        "192.168.0.3",
        "192.168.0.4",
        "192.168.0.5",
        "192.168.0.6",
        "192.168.0.7",
        "192.168.0.8",
        "192.168.0.9",
        "192.168.0.10",
        "10.0.0.1",
        "10.0.0.2",
        "10.0.0.3",
        "10.0.0.4",
        "10.0.0.5",
        "10.0.0.6",
        "10.0.0.7",
        "10.0.0.8",
        "10.0.0.9",
        "10.0.0.10"
    ];
    private $slogans = [
        "Just Do It",
        "Think Different",
        "Because You're Worth It",
        "Melts in Your Mouth, Not in Your Hands",
        "Have It Your Way",
        "I'm Lovin' It",
        "The Ultimate Driving Machine",
        "Snap! Crackle! Pop!",
        "Taste the Rainbow",
        "Finger Lickin' Good",
        "Open Happiness",
        "The Quicker Picker Upper",
        "Betcha Can't Eat Just One",
        "The Breakfast of Champions",
        "The Happiest Place on Earth",
        "Have a Break, Have a KitKat",
        "It Gives You Wings",
        "Can You Hear Me Now?",
        "What's in Your Wallet?",
        "The King of Beers"
    ];
    private $typeNotifs = [
        "Demande Erp",
        " Demande Urbanisme",
        "Administration",
        "Information",
    ];
    /**
     * crpcen
     *
     * @var array
     */
    private $crpcen = [
        '1234567890',
        '9876543210',
        '4561237890',
        '7890123456',
        '3210987654',
        '6547893210',
        '1029384756',
        '5647382910',
        '8473629105',
        '2093847561',
    ];

    public function getSiren()
    {
        return $this->siren;
    }

    public function getNumerosTelephone()
    {
        return $this->numerosTelephone;
    }

    public function getNumerosMobiles()
    {
        return $this->numerosMobiles;
    }

    public function getPrenoms()
    {
        return $this->prenoms;
    }

    public function getAdresses()
    {
        return $this->adresses;
    }

    public function getCodesPostaux()
    {
        return $this->codesPostaux;
    }

    public function getVilles()
    {
        return $this->villes;
    }

    public function genereRefDossier()
    {
        $chaine = '';

        while (strlen($chaine) < 6) {
            $chaine .= round(rand(1, 9));
        }
        return $chaine;
    }

    public function genereCle()
    {
        $chaine = '';

        while (strlen($chaine) < 4) {
            $chaine .= round(rand(1, 9));
        }
        return $chaine;
    }

    public function getCommentaires()
    {
        return $this->commentaires;
    }

    public function getNoms()
    {
        return $this->noms;
    }

    public function genereNumFacture()
    {
        $numFact = 'FANOT2024';
        while (strlen($numFact) < 20) {
            $numFact .= round(rand(1, 9));
        }
        return $numFact;
    }

    public function getMoyenPaiement()
    {
        return $this->moyenPaiement;
    }

    public function getTypeFact()
    {
        return $this->typeFact;
    }

    public function getMessages()
    {
        return $this->messages;
    }

    public function getTitreConversation()
    {
        return $this->titreConversation;
    }

    public function genereNumAvoir(string $numFact)
    {
        $numAvoir = str_replace('FA', 'AV', $numFact);
        return $numAvoir;
    }

    function generateRandomDateTimeImmutable($startDate)
    {
        $startTimestamp = strtotime($startDate);
        $endTimestamp = (new DateTimeImmutable())->getTimestamp();

        $randomTimestamp = rand($startTimestamp, $endTimestamp);

        return new DateTimeImmutable('@' . $randomTimestamp);
    }

    function generateFrenchIBAN()
    {
        $countryCode = 'FR';
        $bankCode = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $branchCode = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
        $accountNumber = str_pad(rand(0, 99999999999), 11, '0', STR_PAD_LEFT);
        $nationalCheckDigits = str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT);

        // Generate the BBAN (Basic Bank Account Number)
        $bban = $bankCode . $branchCode . $accountNumber . $nationalCheckDigits;

        // Convert letters to numbers (A=10, B=11, ..., Z=35) for the IBAN checksum calculation
        $ibanNumeric = '';
        foreach (str_split($countryCode) as $char) {
            $ibanNumeric .= ord($char) - 55;
        }
        $ibanNumeric .= $bban . '00';

        // Calculate the checksum
        $checksum = 98 - bcmod($ibanNumeric, '97');
        $checksum = str_pad($checksum, 2, '0', STR_PAD_LEFT);

        // Construct the IBAN
        $iban = $countryCode . $checksum . $bban;

        return $iban;
    }

    public function getBic()
    {
        return $this->bics;
    }

    public function genereType()
    {
        $type = ['URBA', 'ERNMT'];

        return $type[array_rand($type)];
    }

    public function getFormeJuridiqueLibele()
    {
        return $this->formesJuridiques;
    }

    public function getLibelleTypeNotification()
    {
        return $this->libelleTypeNotification;
    }

    public function getIp()
    {
        return $this->adressesIp;
    }

    public function getSlogans()
    {
        return $this->slogans;
    }

    public function getContenuNotif()
    {
        return $this->messages;
    }

    public function getSujetNotif()
    {
        return $this->titreConversation;
    }

    public function getLibelleTypeNotificationSlug()
    {
        $slug = strtolower(str_replace($this->getLibelleTypeNotification(), '_', ' '));
        return $slug;
    }

    public function getSocietes()
    {
        return $this->societes;
    }

    public function generateRandomDate($startDate = '2025-06-11', $endDate = '2025-09-11')
    {
        // Convertir les dates en timestamps
        $startTimestamp = strtotime($startDate);
        $endTimestamp = strtotime($endDate);

        // Générer un timestamp aléatoire entre les deux dates
        $randomTimestamp = rand($startTimestamp, $endTimestamp);

        // Créer un objet DateTimeImmutable avec le timestamp aléatoire
        return new DateTimeImmutable('@' . $randomTimestamp);
    }
}
