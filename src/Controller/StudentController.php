<?php

// src/Controller/StudentController.php
namespace App\Controller;

use App\Entity\Student;
use App\Entity\User;
use App\Form\StudentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\SluggerInterface;

class StudentController extends AbstractController
{
    #[Route('/student/register', name: 'student_register')]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher
        , SluggerInterface $slugger
    ): Response {
        $student = new Student();
        $form = $this->createForm(StudentType::class, $student);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

              $photoFile = $form->get('image')->getData();

                 if ($photoFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();

                // Sauvegarder le fichier dans public/uploads
                $photoFile->move(
                    $this->getParameter('photos_directory'),
                    $newFilename
                );

                $student->setImage($newFilename);
            }

            // Créer le User
            $user = new User();
            $user->setUsername($form->get('username')->getData());
            $hashedPassword = $passwordHasher->hashPassword($user, $form->get('password')->getData());
            $user->setPassword($hashedPassword);
            $user->setRoles(['ROLE_STUDENT']);

            // Associer User à Student
            $student->setUser($user);
            $user->setStudent($student);

            $em->persist($user);
            $em->persist($student);
            $em->flush();

            return $this->redirectToRoute('app_login');
        }

        return $this->render('student/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    // Profil de l'étudiant connecté
    #[Route('/profile', name: 'student_profile')]
    public function profile(): Response
    {
        // Récupérer l'étudiant connecté
        /** @var Student $student */
       
    $user = $this->getUser();

    if (!$user) {
        throw $this->createAccessDeniedException('Vous devez être connecté.');
    }

    $student = $user->getStudent(); // ✅ récupérer l’étudiant associé

    return $this->render('student/profile.html.twig', [
        'student' => $student,
        ]);
    }
    
}
