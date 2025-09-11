<?php

namespace App\Controller;

use App\Entity\Company;
use App\Entity\User;
use App\Form\CompanyType;
use App\Repository\CompanyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class CompanyController extends AbstractController
{
    #[Route('/company/register', name: 'company_register')]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $company = new Company();
        $form = $this->createForm(CompanyType::class, $company);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Créer User
            $user = new User();
            $user->setUsername($form->get('username')->getData());
            $hashedPassword = $passwordHasher->hashPassword($user, $form->get('password')->getData());
            $user->setPassword($hashedPassword);
            $user->setRoles(['ROLE_COMPANY']);

            // Lier User <-> Company
            $company->setUser($user);
            $user->setCompany($company);

            $em->persist($user);
            $em->persist($company);
            $em->flush();

            $this->addFlash('success', 'Entreprise enregistrée avec succès !');

            return $this->redirectToRoute('app_login'); // vers login
        }

        return $this->render('company/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    //liste des entreprises
     #[Route('/company/list', name: 'list_companies')]
    public function index(CompanyRepository $companyRepository): Response
    {
        $companies = $companyRepository->findAll();

        return $this->render('company/list.html.twig', [
            'companies' => $companies,
        ]);
    }
}
