<?php

namespace App\Controller;

use App\Entity\Facture;
use App\Entity\User;
use App\Form\User1Type;
use App\Form\UserType;
use App\Repository\CategorieRepository;
use App\Repository\FactureRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class SecurityController extends AbstractController
{
    #[Route('/security', name: 'app_security')]
    public function index(CategorieRepository $categorieRepository): Response
    {
        return $this->render('security/index.html.twig', [
            'controller_name' => 'SecurityController', 'cat' => $categorieRepository->findAll(), 'bread' => '',
        ]);
    }
    #[Route('/admin', name: 'app_admin')]
    public function admin(CategorieRepository $categorieRepository, UserRepository $userRepository, FactureRepository $factureRepository): Response
    {
        $nombreUser = Count($userRepository->findAll());
        $nombreCom = Count($factureRepository->findBy(['etat' => null]));
        return $this->render('security/admin.html.twig', [
            'controller_name' => 'SecurityController', 'cat' => $categorieRepository->findAll(), 'bread' => 'admin', 'nombreUser' => $nombreUser, 'nombreCom' => $nombreCom,
        ]);
    }
    #[Route('/login', name: 'app_login')]
    public function login(CategorieRepository $categorieRepository): Response
    {
        return $this->render('security/login.html.twig', [
            'controller_name' => 'SecurityController', 'cat' => $categorieRepository->findAll(), 'bread' => 'admin',
        ]);
    }
    #[Route('/signin', name: 'app_signin')]
    public function signin(Request $request, UserRepository $userRepository, UserPasswordHasherInterface $encoder, CategorieRepository $categorieRepository): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setCreatedAt(new DateTimeImmutable('now'))
                ->settype("u");

            $user->setPassword($encoder->hashPassword($user, $user->getPassword()));
            $userRepository->save($user, true);

            return $this->redirectToRoute('app_login', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('security/signin.html.twig', [
            'user' => $user,
            'form' => $form, 'cat' => $categorieRepository->findAll(),
        ]);
    }

    #[Route('/logout', name: 'logout')]
    public function logout()
    {
    }

    #[Route('/userProfile', name: 'app_profile')]
    public function profile(CategorieRepository $categorieRepository, Request $request, FactureRepository $factureRepository, UserRepository $userRepository, UserPasswordHasherInterface $encoder): Response
    {
        $user = $userRepository->find($this->getUser());
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($encoder->hashPassword($user, $user->getPassword()));
            $userRepository->save($user, true);

            return $this->redirectToRoute('app_home', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('security/profile.html.twig', [
            'user' => $user,
            'form' => $form, 'cat' => $categorieRepository->findAll(), 'bread' => 'profile', 'commandes' => $factureRepository->findBy(['user' => $this->getUser()], ['id' => 'DESC']),
        ]);
    }

    #[Route('/admingesclients', name: 'admin_client', methods: ['POST', 'GET'])]
    public function adminclient(CategorieRepository $categorieRepository, Request $request, UserRepository $userRepository)
    {
        $clients = $userRepository->findAll();
        if ($request->request->get('selection') == 'numero') {

            $clients = ($userRepository->findBy(['userName' => $request->request->get('numero')]));
        } else if ($request->request->get('selection') == 'nom') {

            $clients = ($userRepository->findBy(['nom' => $request->request->get('numero')]));
        } else if ($request->request->get('selection') == 'prenom') {

            $clients = ($userRepository->findBy(['prenom' => $request->request->get('numero')]));
        } else {
        }
        return $this->render('security/gestionUsers.html.twig', [
            'controller_name' => 'SecurityController', 'cat' => $categorieRepository->findAll(), 'bread' => 'Utilisateurs', 'clients' => $clients,
        ]);
    }
    #[Route('/admingescommande', name: 'admin_facture', methods: ['POST', 'GET'])]
    #[Route('/admingescommande/{selection}', name: 'admin_facture2', methods: ['POST', 'GET'])]
    public function admincommande(CategorieRepository $categorieRepository, Request $request, FactureRepository $factureRepository, UserRepository $userRepository)
    {

        $factures = $factureRepository->findBy([], ['id' => 'DESC']);
        if ($request->get('selection') == 'nt') { //je verifie si le filtre nest pas pour les non traites ou pour un user
            $factures = ($factureRepository->findBy(['etat' => null]));
        } else if ($request->get('selection') == 'user') {
            $factures = ($factureRepository->findBy(['user' => $request->get('ui')]));
        } else {
            if ($request->request->get('selection') == 'numero') {

                $factures = ($factureRepository->findBy(['id' => $request->request->get('numero')]));
            } else if ($request->request->get('selection') == 'username') {
                $user = $userRepository->findOneBy(['userName' => $request->request->get('numero')]);

                $factures = ($factureRepository->findBy(['user' => $user]));
            } else if ($request->request->get('selection') == 'date') {
                $factures = ($factureRepository->findBy(['createdAt' =>  new DateTimeImmutable($request->request->get('numero'))]));
            }

            // } else if ($request->request->get('selection') == 'nom') {
            //     $user = $userRepository->findOneBy(['nom' => $request->request->get('numero')]);
            //     $factures = ($factureRepository->findBy(['nom' => $request->request->get('numero')]));
            // } else if ($request->request->get('selection') == 'prenom') {

            //     $factures = ($factureRepository->findBy(['prenom' => $request->request->get('numero')]));
            // } 
            else {
            }
        }
        return $this->render('security/gestionFactures.html.twig', [
            'controller_name' => 'SecurityController', 'cat' => $categorieRepository->findAll(), 'bread' => 'Utilisateurs', 'factures' => $factures,
        ]);
    }
    #[Route('/admintraitementFac/{id}', name: 'traitementFac')]
    public function traitementFac(CategorieRepository $categorieRepository, Facture $facture, FactureRepository $factureRepository, Request $request): Response
    {
        if ($request->get('process') != null) {
            if ($request->get('process') == "1") {
                $facture->setEtat("Terminé");
                $factureRepository->save($facture, true);
            } else if ($request->get('process') == '-1') {
                $facture->setEtat('Annulé');
                $factureRepository->save($facture, true);
            } else {
            }
        }

        return $this->redirect($_SERVER['HTTP_REFERER']);
    }
}
