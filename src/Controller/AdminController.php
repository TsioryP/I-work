<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User;
use App\Entity\Company;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Http\Attribute\Role;
use Symfony\Component\Security\Http\Attribute\IsGranted as SecurityIsGranted;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin')]
    public function index(EntityManagerInterface $em): Response
    { $users = $em->getRepository(User::class)->findAll();
        $companies = $em->getRepository(Company::class)->findAll();

        return $this->render('admin/index.html.twig', [
            'users' => $users,
            'companies' => $companies
        ]);
    }
}
