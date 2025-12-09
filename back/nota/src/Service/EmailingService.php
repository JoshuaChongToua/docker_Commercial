<?php
//MAILTRAP login : mailtrap.extent885@passinbox.com password : media-immo2024
//MAILTRAP MAILER_DSN=smtp://f3a75a893854fe:6dc26b489e9444@sandbox.smtp.mailtrap.io:2525
namespace App\Service;

use App\Entity\Erp;
use App\Entity\Facture;
use App\Entity\Mail;
use App\Entity\Urbanisme;
use App\Entity\User;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use IntlDateFormatter;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Twig\Environment;


class EmailingService
{

    public function __construct(
        private readonly MailerInterface        $mailer,
        private readonly EntityManagerInterface $entityManager,
        private readonly Environment            $twig,
        private readonly NotificationsService   $notificationsService,
        private readonly Tools                  $tools,
        private readonly LoggerInterface        $logger
    )
    {
    }


    /**
     * Envoie un e-mail à l'utilisateur lorsque sa demande (Urbanisme ou ERP) a été traitée.
     *
     * @param Urbanisme|Erp $dataDemande La demande qui a été traitée.
     *
     * @return Response Réponse contenant le statut de l'envoi de l'e-mail ou un message d'erreur.
     *
     * @throws TransportExceptionInterface En cas d'échec de l'envoi de l'e-mail.
     */
    public function sendMailDemandeTraitee(Urbanisme|Erp $dataDemande): Response
    {
        $user = $dataDemande->getUser();
        $typeDemande = get_class($dataDemande) == 'App\Entity\Urbanisme' ? 'Urbanisme' : 'ERP';
        $notifSlug = $typeDemande == 'Urbanisme' ? 'demande_urbanisme_mail' : 'demande_erp_mail';

        if (!$this->notificationsService->userRefusedNotifications($user, $notifSlug)) {
            return new Response("L'utilisateur a refusé ce type de notification");
        }
        try {
            $context = [
                'title' => 'Votre commande est prête',
                'sujet' => "Votre demande d'" . $typeDemande . " concernant le bien suivant a été traitée : ",
                'user' => $user,
                'demande' => [
                    'adresse' => $dataDemande->getAdresse(),
                    'cp' => $dataDemande->getCp(),
                    'ville' => $dataDemande->getVille(),
                ],
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],
            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($user->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Votre commande est prête')
                ->textTemplate('/email/demandeTraitee.txt.twig')
                ->htmlTemplate('/email/demandeTraitee.html.twig')
                ->context($context);


            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/demandeTraitee.txt.twig', $context);
            $this->addNewMail('Votre commande est prête', $contenu);
            return new Response('Email sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }
    }

    /**
     * Envoie un e-mail pour la réinitialisation du mot de passe d'un utilisateur.
     *
     * @param User $user L'utilisateur qui a demandé la réinitialisation.
     * @param string $activateAccount Type d'action effectuée (par défaut, "reset").
     *
     * @return Response Retourne une réponse confirmant l'envoi de l'email ou une erreur en cas d'échec.
     *
     * @throws MailerException En cas de problème lors de l'envoi de l'email.
     */
    public function sendMailResetPassword(User $user, $activateAccount = 'reset'): Response
    {
        if ($_ENV['APP_ENV'] == 'dev') {
            $lienResetPassword = $_ENV['FRONT_URL'] . '?target=reset-password&token=' . $user->getTokenResetPassword() . '&context=' . $activateAccount;
        } else {
            $lienResetPassword = $_ENV['FRONT_URL_PROD'] . '?target=reset-password&token=' . $user->getTokenResetPassword() . '&context=' . $activateAccount;
        }

        try {
            $context = [
                'title' => 'Réinitialisation du mot de passe',
                'sujet' => 'Votre demande de réinitialisation de mot de passe a bien été prise en compte.',
                'user' => $user,
                'lien' => $lienResetPassword,
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],

            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($user->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Réinitialisation de mot de passe')
                ->textTemplate('/email/resetPassword.txt.twig')
                ->htmlTemplate('/email/resetPassword.html.twig')
                ->context($context);


            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/resetPassword.txt.twig', $context);
            $this->addNewMail('Réinitialisation du mot de passe', $contenu);
            return new Response('Email sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }
    }

    /**
     * Envoie un e-mail d'activation de compte à l'utilisateur.
     *
     * Cette méthode génère et envoie un e-mail d'activation de compte à un utilisateur
     * en utilisant les informations fournies. Le lien d'activation, ainsi que
     * les informations de l'entreprise, sont intégrés dans le contexte du message.
     *
     * @param User $user L'utilisateur devant recevoir l'e-mail d'activation.
     *
     * @return Response Une réponse HTTP indiquant le statut de l'envoi de l'e-mail.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function sendMailActivateAccount(User $user): Response
    {

        $link = $_ENV['FRONT_URL_PROD'] . '?target=activate-account&token=' . $user->getTokenActiveAccount();

        try {
            $context = [
                'sujet' => 'Votre compte a bien été créé.',
                'user' => $user,
                'lien' => $link,
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],
            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($user->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Activation de compte')
                ->textTemplate('/email/activateAccount.txt.twig')
                ->htmlTemplate('/email/activateAccount.html.twig')
                ->context($context);
            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/activateAccount.txt.twig', $context);
            $this->addNewMail('Activation de compte', $contenu);
            return new Response('Email sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }
    }


    /**
     * Envoie un email contenant une facture au super administrateur ou à un utilisateur par défaut s'il est non disponible.
     *
     * Cette méthode génère un email basé sur des templates texte et HTML, incluant les informations spécifiques
     * relatives à la facture, à l'abonnement, et à l'entreprise. Elle s'appuie sur les services de courrier pour
     * envoyer l'email, tout en ajoutant un nouveau mail localement pour suivi.
     *
     * En cas de succès, un JsonResponse est retourné avec un message de confirmation.
     * En cas d'erreur, une Response contenant le message d'erreur est retournée.
     *
     * @param Facture $facture Instance de la facture à inclure dans l'email.
     *
     * @return Response Réponse contenant soit une confirmation de succès soit une erreur.
     */
    public function sendMailFacture(Facture $facture): Response
    {

        //        $pdf = $this->awsService->downloadFactureFromAWS($facture->getEtude()->getId(), $facture->getId(), true);

        $superAdmin = $this->tools->getSuperAdminOfEtude($facture->getEtude());

        try {

            $context = [
                'title' => 'Votre facture est disponible ',
                'sujet' => 'Veuillez trouver ci-joint : ',
                'user' => $superAdmin ?? 'toto',
                'facture' => [
                    "numero" => $facture->getNumero(),
                ],
                'abonnement' => [
                    "id" => $facture->getAbonnement()?->getId() ?? null,
                ],
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],

            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($superAdmin->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Votre facture est disponible ')
                ->textTemplate('/email/mailFacture.txt.twig')
                ->htmlTemplate('/email/MailFacture.html.twig')
                //                ->attachFromPath($pdf)
                ->context($context);

            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/mailFacture.txt.twig', $context);
            $this->addNewMail('Votre facture est disponible ', $contenu, 'emplacement pdf');

            return new JsonResponse([
                'success' => true,
                'message' => 'E-mail envoyé avec succès',
                //                'filePath' => $pdf,
            ]);
        } catch (\Exception $e) {
            return new Response($e->getMessage());
        }
    }

    /**
     * Envoie un e-mail lorsqu'un utilisateur reçoit un nouveau message sur Nota Risques Urba.
     *
     * Cette méthode vérifie si l'utilisateur a refusé de recevoir des notifications pour le type
     * "administration_mail". Si c'est le cas, elle retourne une réponse indiquant le refus.
     * Sinon, elle construit et envoie un e-mail avec les détails du message.
     *
     * @param User $user Instance de l'utilisateur qui recevra l'e-mail.
     * @return Response Réponse indiquant le statut de l'envoi de l'e-mail.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function sendMailNouveauMessage(User $user): Response
    {
        if ($this->notificationsService->userRefusedNotifications($user, 'administration_mail')) {
            return new Response("L'utilisateur" . $user->getId() . "a refusé ce type de notification");
        }
        try {
            $context = [
                'sujet' => 'Vous avez reçu un nouveau message sur Nota Risques Urba.',
                'user' => $user,
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],
            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($user->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Vous avez reçu un nouveau message')
                ->textTemplate('/email/mailNouveauMessage.txt.twig')
                ->htmlTemplate('/email/mailNouveauMessage.html.twig')
                ->context($context);
            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/mailNouveauMessage.txt.twig', $context);
            $this->addNewMail('Vous avez reçu un nouveau message', $contenu);
            return new Response('Email sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }
    }

    //   TGC TO DO : METTRE EN PLACE LE DECLENCHEUR //
    // A VOIR CAR CE N'EST PAS NRU QUI ENVOIE LES MAILS//
    /**
     * Envoie un email notifiant une mise à jour relative à une demande ERP à un utilisateur.
     *
     * Cette méthode vérifie tout d'abord si l'utilisateur a refusé ce type de notifications. Si oui, une réponse
     * est retournée sans envoyer d'email. Sinon, l'email est généré à l'aide de templates texte et HTML, en
     * utilisant les informations spécifiques à l'utilisateur, à la demande ERP et à l'entreprise. Une copie
     * de l'email est également ajoutée localement pour le suivi.
     *
     * En cas de succès, un objet Response est retourné avec un message de confirmation.
     * En cas d'échec, une Response incluant le message d'erreur est fournie.
     *
     * @param User $user Instance de l'utilisateur recevant l'email.
     * @param Erp $demandeERP Instance de la demande ERP à notifier.
     *
     * @return Response Réponse contenant soit une confirmation de succès soit une erreur.
     */
    public function sendMailMajERP(User $user, Erp $demandeERP): Response
    {
        if ($this->notificationsService->userRefusedNotifications($user, 'mise_a_jour_erp_mail')) {
            return new Response("L'utilisateur a refusé ce type de notification");
        }
        try {
            $context = [
                'sujet' => 'votre demande d’ERP n°' . $demandeERP->getReferenceDossier() . ' concernant le bien suivant dispose d’une mise à jour :',
                'user' => $user,
                'demande' => [

                    'adresse' => $demandeERP->getAdresse(),
                    'cp' => $demandeERP->getCp(),
                    'ville' => $demandeERP->getVille(),
                ],
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],
            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($user->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr :Mise à jour de votre demande')
                ->textTemplate('/email/mailMajERP.txt.twig')
                ->htmlTemplate('/email/mailMajERP.html.twig')
                ->context($context);
            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/mailMajERP.txt.twig', $context);
            $this->addNewMail('Mise à jour de votre demande', $contenu);
            return new Response('Email sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }
    }

    //   TGC TO DO : METTRE EN PLACE LE DECLENCHEUR //

    /**
     * Envoie un email contenant des informations diverses à un utilisateur.
     *
     * Cette méthode vérifie si l'utilisateur a refusé les notifications pour ce type d'information avant de
     * procéder à l'envoi. Si l'envoi est autorisé, un email est généré avec des templates texte et HTML,
     * incluant des informations importantes susceptibles d'impacter l'utilisation des services. L'email
     * est envoyé via un service de messagerie et un suivi est effectué localement.
     *
     * En cas de succès, une réponse avec un message de confirmation est retournée. En cas d'erreur,
     * une réponse contenant le message d'erreur est renvoyée.
     *
     * @param User $user Utilisateur recevant l'email.
     *
     * @return Response Réponse contenant soit une confirmation de succès soit une erreur.
     */
    public function sendMailInformationsDiverses(User $user): Response
    {
        if ($this->notificationsService->userRefusedNotifications($user, 'information_mail')) {
            return new Response("L'utilisateur a refusé ce type de notification");
        }
        try {
            $context = [
                'sujet' => "Nous vous informons qu'une nouvelle information importante susceptible d'impacter l'utilisation de nos services est disponible.",
                'user' => $user,
                'information' => [
                    'message' => "Nous vous informons qu'une nouvelle information importante susceptible d'impacter l'utilisation de nos services est disponible. Nous vous recommandons de prendre connaissance de cette mise à jour afin de garantir une utilisation optimale de nos solutions."
                ],
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],
            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($user->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Information importante')
                ->textTemplate('/email/mailInfosDiverses.txt.twig')
                ->htmlTemplate('/email/mailInfosDiverses.html.twig')
                ->context($context);
            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/mailInfosDiverses.txt.twig', $context);
            $this->addNewMail('Information importante', $contenu);
            return new Response('Email sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }
    }


    /**
     * Ajoute un nouvel email dans la base de données.
     *
     * Cette méthode permet de créer et d'enregistrer un nouveau mail avec ses détails, notamment l'objet, le contenu,
     * et une pièce jointe optionnelle, dans la base de données SQLite à l'aide de l'EntityManager.
     *
     * En cas de succès, une réponse positive est retournée. En cas d'erreur, l'exception capturée est renvoyée
     * sous forme de réponse avec son message.
     *
     * @param string $object Objet du mail à enregistrer.
     * @param string $contenu Contenu du mail.
     * @param string|null $piece_jointe Chemin de la pièce jointe, facultatif.
     *
     * @return Response Réponse contenant la confirmation de succès ou le message d'erreur.
     */
    public function addNewMail(string $object, string $contenu, string|null $piece_jointe = null): Response
    {
        try {
            $newMail = new Mail();
            $newMail->setObjet($object);
            $newMail->setContenu($contenu);
            if ($piece_jointe != null) {
                $newMail->setPieceJointe($piece_jointe);
            }
            $this->entityManager->persist($newMail);
            $this->entityManager->flush();
            return new Response(true);
        } catch (\Exception $e) {
            return new Response($e->getMessage());
        }
    }

    /**
     * Envoie un email signalant à l'utilisateur que son étude dispose de moins de 5 crédits.
     *
     *
     *
     * @param User  super Admin ayant la main sur l achat de credits.
     *
     * @return Response Une réponse HTTP indiquant le statut de l'envoi de l'e-mail.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function sendMailFinDeCredits(User $user): Response
    {

        if ($this->notificationsService->userRefusedNotifications($user, 'information_mail')) {
            return new Response("L'utilisateur a refusé ce type de notification");
        }
        //        $link = $this->parameterBag->get('url_front') . '/activate-account/' . $user->getTokenActiveAccount();
        // $link = "ceci est un link";
        try {
            $context = [
                'sujet' => 'Votre étude : ' . $user->getEtude()->getSociete() . ' dispose de moins de 5 credits. Vous ne pourrez bientôt plus faire de commande.',
                'user' => $user,
                // 'lien' => $link,
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],
            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($user->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Fin de crédits')
                ->textTemplate('/email/finDeCredits.txt.twig')
                ->htmlTemplate('/email/finDeCredits.html.twig')
                ->context($context);
            $this->mailer->send($email);
            $contenu = $this->twig->render('/email/finDeCredits.txt.twig', $context);
            $this->addNewMail('notification de Fin de crédits', $contenu);
            return new Response('Email sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }
    }

    /**
     * Envoie un e-mail à l'utilisateur lorsque le rendez-vous est pris.
     *
     * @return Response Réponse contenant le statut de l'envoi de l'e-mail ou un message d'erreur.
     *
     * @throws TransportExceptionInterface En cas d'échec de l'envoi de l'e-mail.
     */
    public function sendMailPriseRendezVous($users, $rendezVous): Response
    {
        $heure = explode('T', $rendezVous['dates']['debut'])[1];
        $heure = str_replace(':', 'h', $heure);
        $formatter = new IntlDateFormatter(
            'fr_FR',                        // Locale française
            IntlDateFormatter::FULL,         // Style complet (pour le jour)
            IntlDateFormatter::NONE,         // Pas d'heure
            null,                           // Fuseau horaire par défaut
            null,                           // Calendar type (par défaut)
            'EEEE d MMMM'                   // Format: "lundi 15 juin"
        );
        $dateObj = new DateTime($rendezVous['dates']['debut']);
        $dateFormatted = $formatter->format($dateObj);

        try {
            foreach ($users as $user) {
                $emailTo = is_object($user) ? $user->getEmail() : $user;
                $context = [
                    'title' => 'Confirmation de votre rendez-vous avec Nota Risques Urba',
                    'rendezVous' => [
                        'sujet' => $rendezVous['sujet'],
                        'date' => $dateFormatted,
                        'heure' => $heure,
                    ],
                    'entreprise' => [
                        "nom" => 'MEDIA IMMO',
                        "adresse" => '124 rue Louis Baudoin',
                        "cp" => '91100',
                        "ville" => "Corbeil Essonnes",
                        "pays" => "France"
                    ],

                ];
                $email = (new TemplatedEmail())
                    ->from('nota-risques@media-immo.fr')
                    ->to($emailTo)
                    ->cc('assistance@media-immo.fr')
                    ->subject('NOTA-RISQUES-URBA.fr : Votre rendez-vous est confirmé')
                    ->textTemplate('/email/priseRendezVous.txt.twig')
                    ->htmlTemplate('/email/priseRendezVous.html.twig')
                    ->context($context);

                $this->mailer->send($email);
                $contenu = $this->twig->render('/email/priseRendezVous.txt.twig', $context);
                $this->addNewMail('Votre rendez-vous est confirmé', $contenu);
            }
            return new Response('Emails sent successfully');
        } catch (TransportExceptionInterface $e) {
            return new Response($e->getMessage());
        }

    }

    public function sendMailRecapFacturesImpayees($pdfPath, $destinataire, $etude)
    {
        //TODO changer le numero et mettre le bon destinataire
        try {
            $context = [
                'title' => 'Votre Récapitulatif des factures impayées est disponible ',
                'sujet' => 'Veuillez trouver ci-joint : ',
                'user' => $etude,
                'recapitulatif' => [
                    "id" => 'NUMERO A REMPLACER',
                ],
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],

            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($destinataire)
                ->subject('NOTA-RISQUES-URBA.fr : Votre récapitulatif est disponible ')
                ->textTemplate('/email/mailRecapitulatifImpaye.txt.twig')
                ->htmlTemplate('/email/mailRecapitulatifImpaye.html.twig')
                ->attachFromPath($pdfPath)
                ->context($context);

            $this->mailer->send($email);
            return true;
        } catch (TransportExceptionInterface $e) {
            $this->logger->error($e->getMessage());
            return false;
        }

    }

    public function sendMailProblemeErp($erp, $msg = null)
    {
        try {
            $context = [
                'title' => 'Nous rencontrons un problème avec votre commande',
                'erp' => $erp,
                'motif' => $msg,
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],

            ];
            $email = (new TemplatedEmail())
                ->from('nota-risques@media-immo.fr')
                ->to($erp->getUser()->getEmail())
                ->subject('NOTA-RISQUES-URBA.fr : Votre commande rencontre un problème')
                ->textTemplate('/email/mailProblemeErp.txt.twig')
                ->htmlTemplate('/email/mailProblemeErp.html.twig')
                ->context($context);

            $this->mailer->send($email);
            return true;
        } catch (TransportExceptionInterface $e) {
            $this->logger->error($e->getMessage());
            return false;
        }

    }

}
