<?php

namespace App\Controller\commercial;

use App\Dto\SearchEtudeDTO;
use App\Entity\Etude;
use App\Repository\AbonnementRepository;
use App\Repository\CreditRepository;
use App\Repository\EtudeRepository;
use App\Repository\SuiviCreditRepository;
use App\Repository\TypeCreditRepository;
use App\Repository\UserRepository;
use App\Service\Tools;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class SearchController extends AbstractController
{
    public function __construct(private Tools $tools, private EtudeRepository $etudeRepository, private UserRepository $userRepository, private CreditRepository $creditRepository, private AbonnementRepository $aboRepository, private TypeCreditRepository $tcr, private SuiviCreditRepository $scr)
    {
    }

    #[Route('/commercial/recherche-rapide/etude', name: 'app_commercial_recherche_rapide_etude', methods: ['POST'])]
    public function rechercheRapideEtude(Request $request)
    {
        $donnesDeRecherche = json_decode($request->getContent(), true);
        $criteres = [];

        if (!empty($donnesDeRecherche['crpcen'])) {
            $criteres['crpcen'] = $donnesDeRecherche['crpcen'];
        }
        if (!empty($donnesDeRecherche['idSociete'])) {
            $criteres['id'] = $donnesDeRecherche['idSociete'];
        }
        if (empty($criteres)) {
            return $this->json(['empty' => true]);
        }
        $etude = $this->etudeRepository->findOneBy($criteres);

        if ($etude) {
            $reponse = $this->getInfoForDto($etude);
            return $this->json($reponse, 200, [], ['groups' => 'commercial_fiche_client']);
        } else {
            return $this->json(['empty' => true]);
        }
    }

    #[Route('/commercial/recherche-rapide/notaire', name: 'app_commercial_recherche_rapide_notaire', methods: ['POST'])]
    public function rechercheRapideNotaire(Request $request)
    {
        $donnesDeRecherche = json_decode($request->getContent(), true);
        $tableauDesCriteres = $this->creationTableauCriteresDeRecherche($donnesDeRecherche);
        if (empty($tableauDesCriteres)) {
            return $this->json(['empty' => true]);
        }
        $notaire = $this->userRepository->findOneBy($tableauDesCriteres);

        if ($notaire) {
            $etude = $notaire->getEtude();
            $reponse = $this->getInfoForDto($etude);
            return $this->json($reponse, 200, [], ['groups' => 'commercial_fiche_client']);

        } else {
            return $this->json(['empty' => true]);
        }
    }

    #[Route('/commercial/recherche-etude-by-id/{id}', name: 'app_commercial_recherche_etude_by_id', methods: ['GET'])]
    public function rechercheEtudeById(Etude $etude)
    {
        $reponse = $this->getInfoForDto($etude);
        return $this->json($reponse, 200, [], ['groups' => 'commercial_fiche_client']);
    }

    public function getInfoForDto(Etude $etude)
    {
        $superAdmin = $this->tools->getSuperAdminOfEtude($etude);
        $abo = $this->aboRepository->findBy(['etude' => $etude->getId(), 'etat' => [0, 1]], ['id' => 'DESC'], 1)[0] ?? [];
        $credits = $this->creditRepository->findOneBy(['etude' => $etude->getId()]) ?? null;
        $dejaRealiseUnAchat = $this->checkSiAchatPackOuAboADejaEteRealise($etude);
        return new SearchEtudeDTO($etude, $superAdmin, $credits, $abo, $dejaRealiseUnAchat);
    }


    public function checkSiAchatPackOuAboADejaEteRealise($etude)
    {
        if (!($etude instanceof Etude)) {
            throw new NotFoundHttpException();
        }
        $typeAchatPack = $this->tcr->findOneBy(['libelle' => 'pack_credits'])->getId();
        $achatPack = $this->scr->findBy(['etude' => $etude->getId(), 'type_credit' => $typeAchatPack]);
        if (count($etude->getAbonnements()) > 0 || !empty($achatPack)) {
            return true;
        } else {
            return false;
        }

    }

    public function creationTableauCriteresDeRecherche($donnesDeRecherche)
    {
        $tableauDesCriteres = [];

        foreach ($donnesDeRecherche as $key => $donnees) {
            if ($donnees != null && trim($donnees) != '') {
                switch ($key) {
                    case 'idClient':
                        $tableauDesCriteres['id'] = $donnees;
                        break;
                    case 'nom':
                        $tableauDesCriteres['nom'] = $donnees;
                        break;
                    case 'mail':
                        $tableauDesCriteres['email'] = $donnees;
                        break;
                }
            }
        }
        return $tableauDesCriteres;
    }

    #[Route('/commercial/recherche-avancee', name: 'app_recherche_avancee', methods: ['POST'])]
    public function rechercheAvancee(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $result = [];

        if (!$data) {
            return $this->json(['success' => false, 'message' => 'Données invalides'], 400);
        }

        // Valider et préparer les données
        if ($data['etudeOrUser'] === "utilisateur") {
            $queryParams = $this->prepareRechercheParamsUser($data);
            if (!array_filter($queryParams)) {
                return $this->json(['no_filter' => true], 200);
            }
            $resultat = $this->userRepository->rechercheAvancee(...$queryParams);
            $type = 'utilisateur';
        } else {
            $queryParams = $this->prepareRechercheParams($data);
            if (!array_filter($queryParams)) {
                return $this->json(['no_filter' => true], 200);
            }
            $resultat = $this->etudeRepository->rechercheAvancee(...$queryParams);
            $type = 'etude';
        }
        if ($resultat) {
            foreach ($resultat as $res) {
                if ($data['etudeOrUser'] === "utilisateur") {
                    $result[] = [
                        'nom' => $res->getNom(),
                        'prenom' => $res->getPrenom(),
                        'email' => $res->getEmail(),
                        'roles' => $res->getRoles(),
                        'societe' => $res->getEtude()->getSociete(),
                        'crpcen' => $res->getEtude()->getCrpcen(),
                        'id' => $res->getId(),
                    ];
                } else {
                    $responsable = $this->tools->getSuperAdminOfEtudeById($res['id']);
                    $result[] = [
                        'id' => $res['id'],
                        'etude' => $res['societe'],
                        'crpcen' => $res['crpcen'],
                        'localisation' => substr($res['cp'], 0, 2) . ' - ' . $res['ville'],
                        'dirigeant' => $responsable->getNom() . " " . $responsable->getNom(),
                        'hasRecentPack' => $res['cntPack'] ?? null,
                        'isAbonne' => $res['cntAbo'] ?? null,
                        'inEssai' => $res['periode_gratuite_erp'] || $res['periode_gratuite_urba'],
                    ];
                }
            }
        }

        return !empty($result)
            ? $this->json(['resultats' => $result, 'type' => $type], 200)
            : $this->json(['empty' => true], 200);
    }

    private function prepareRechercheParamsUser(array $data): array
    {
        $nomUtilisateur = $data['nom_utilisateur'] ?? null;
        $prenomUtilisateur = $data['prenom_utilisateur'] ?? null;
        $adresseEmailUtilisateur = $data['adresse_email_utilisateur'] ?? null;

        return [
            $nomUtilisateur,
            $prenomUtilisateur,
            $adresseEmailUtilisateur,
        ];
    }

    private function prepareRechercheParams(array $data): array
    {
        // Extraction des données avec valeurs par défaut
        $departement = $data['departement'] ?? null;
        $typeClient = $data['type_client'] ?? [];
        $crpcen = $data['crpcen'] ?? null;
        $entreprise = $data['entreprise'] ?? null;
        $nomDirigeant = $data['nom_dirigeant'] ?? null;

        // Préparer les paramètres basés sur typeClient
        $isAbonne = in_array("Abonné", $typeClient);
        $aPrisUnPack = in_array("Pack", $typeClient);
        $nonClient = in_array("Non client", $typeClient);

        // Retourner un tableau structuré pour le repository
        return [
            $departement,
            $isAbonne,
            $aPrisUnPack,
            $nonClient,
            $crpcen,
            $entreprise,
            $nomDirigeant,
        ];
    }


}
