<?php
namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Offer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class CandidatureController extends AbstractController
{
    #[Route('/offer/{id}/apply', name: 'app_offer_apply')]
    #[IsGranted('ROLE_STUDENT')]
    public function apply(Offer $offer, EntityManagerInterface $em): Response
    {
        $student = $this->getUser()->getStudent(); // ton User doit être lié à Student

        // Vérifie si déjà postulé
        $existing = $em->getRepository(Candidature::class)->findOneBy([
            'student' => $student,
            'offer' => $offer
        ]);

        if ($existing) {
            $this->addFlash('warning', 'Vous avez déjà postulé à cette offre.');
            return $this->redirectToRoute('app_offer_show', ['id' => $offer->getId()]);
        }

        $application = new Candidature();
        $application->setStudent($student);
        $application->setOffer($offer);

        $em->persist($application);
        $em->flush();

        $this->addFlash('success', 'Votre candidature a été envoyée avec succès !');

        return $this->redirectToRoute('app_offer_show', ['id' => $offer->getId()]);
    }
}
