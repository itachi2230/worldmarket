<?php

namespace App\Controller;

use App\Entity\EPanier;
use App\Entity\Produit;
use App\Entity\User;
use App\Entity\Facture;
use App\Repository\ProduitRepository;
use App\Repository\CategorieRepository;
use App\Repository\PubRepository;
use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    #[Route('/cat/{id}', name: 'app_home_cat')]
    public function index(Request $request, CategorieRepository $cats, ProduitRepository $produits, PubRepository $pubRepository)
    {
        $prs = null;
        if ($request->get('id') != null) {
            $prs = $produits->findBy(['categorie' => $request->get('id')]);
        } else {
            $prs = $produits->findAll();
        }

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController', 'cat' => $cats->findAll(), 'produits' => $prs, 'pubs' => $pubRepository->findBy(['type' => '0']), 'pub1' => $pubRepository->findBy(['type' => '1'], ['id' => 'DESC'], [1])[0], 'pub2' => $pubRepository->findBy(['type' => '2'], ['id' => 'DESC'], [1])[0],
        ]);
    }
    #[Route('/about', name: 'app_about')]
    public function about(CategorieRepository $cats): Response
    {
        return $this->render('home/about.html.twig', [
            'controller_name' => 'HomeController', 'bread' => 'A propos', 'cat' => $cats->findAll(),
        ]);
    }
    #[Route('/contact', name: 'app_contact')]
    public function contact(CategorieRepository $cats): Response
    {
        return $this->render('home/contact.html.twig', [
            'controller_name' => 'HomeController', 'bread' => 'Contact', 'cat' => $cats->findAll(),
        ]);
    }
    #[Route('/faq', name: 'app_faq')]
    public function faq(CategorieRepository $cats): Response
    {
        return $this->render('home/faq.html.twig', [
            'controller_name' => 'HomeController', 'bread' => 'FAQ', 'cat' => $cats->findAll(),
        ]);
    }
    #[Route('/politique', name: 'app_politique')]
    public function politique(CategorieRepository $cats,): Response
    {
        return $this->render('home/politique.html.twig', [
            'controller_name' => 'HomeController', 'bread' => 'Politique de confidentialité', 'cat' => $cats->findAll(),
        ]);
    }
    #[Route('/terme', name: 'app_terme')]
    public function terme(CategorieRepository $cats): Response
    {
        return $this->render('home/termes.html.twig', [
            'controller_name' => 'HomeController', 'bread' => 'Termes et conditions', 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/achat/{id}', name: 'app_achat')]
    public function achat(Produit $produit, CategorieRepository $cats): Response
    {
        return $this->render('home/achat.html.twig', [
            'controller_name' => 'HomeController', 'bread' => 'Détails', 'cat' => $cats->findAll(), 'produit' => $produit,
        ]);
    }
    #[Route('/panier/add/{id}', name: 'app_panier_add')]
    public function ajoutpanier(Produit $produit, SessionInterface $session, Request $request): Response
    {
        $panier = $session->get("panier", []);
        if (!empty($panier[$produit->getId()])) { //si le produit existe dans le panier
            $panier[($produit->getId())] += $request->get('quantite');
            if ($panier[($produit->getId())] == 0) { //si le nombre est 0
                unset($panier[$produit->getId()]);
            }
        } else { //si le produit nexiste pas dans le panier
            $panier[$produit->getId()] = $request->get('quantite');
        }
        $session->set("panier", $panier);
        return $this->redirect($_SERVER['HTTP_REFERER']);
    }

    #[Route('/facture', name: 'app_facture')]
    public function facture(CategorieRepository $cats, SessionInterface $session, ProduitRepository $produitRepository): Response
    {
        $panier = $session->get("panier", []);
        $dataPanier = new ArrayCollection();
        foreach ($panier as $id => $quantite) {
            $dataPanier->add([$produitRepository->find($id), $quantite]);
        }
        return $this->render('home/facture.html.twig', [
            'controller_name' => 'HomeController', 'bread' => 'facture', 'cat' => $cats->findAll(), 'panier' => $dataPanier,
        ]);
    }
    #[Route('/panierdel/{id}', name: 'app_panier_del')]
    public function panierdel(SessionInterface $session, Request $request): Response
    {
        $panier = $session->get("panier", []);
        $id = $request->get('id');
        if (!empty($panier[$id])) {
            unset($panier[$id]);
        } else {
            $panier = [];
        }
        $session->set("panier", $panier);
        return $this->redirect($_SERVER['HTTP_REFERER']);
    }
    #[Route('/panierclear', name: 'app_panier_clear')]
    public function panierclear(SessionInterface $session, Request $request): Response
    {
        $session->remove('panier');
        return $this->redirect($_SERVER['HTTP_REFERER']);
    }

    //ajout de la commande
    #[Route('/validationCommande', name: 'app_commande', methods: ['GET', 'POST'])]
    public function validationCommande(SessionInterface $session, EntityManagerInterface $em, Request $request, ProduitRepository $produitRepository, UserPasswordHasherInterface $hasher, UserRepository $userRepository): Response
    {
        $user = new User();
        if ($this->getUser() == null) {
            if ($userRepository->findBy(['userName' => $request->request->get('numero')]) != null) {
                $this->addFlash('notif', "Votre numero est dejà lié à un compte ; merci de vous connecter pour continuer.");
                return $this->redirectToroute('app_login');
            }
            $user->setCreatedAt(new DateTimeImmutable('now'))
                ->setAdresse($request->request->get('adresse'))
                ->setNom($request->request->get('nom'))
                ->setPrenom($request->request->get('prenom'))
                ->setUserName($request->request->get('numero'))
                ->setType('u')
                ->setPassword($hasher->hashPassword($user, $request->request->get('numero')));

            $userRepository->save($user, true);
            $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
            $this->container->get('security.token_storage')->setToken($token);
            $request->getSession()->set('_security_main', serialize($token));
        } else {

            $user = $this->getUser();
        }
        $panier = $session->get('panier', []);
        if ($panier != []) { //si le panier est vide on fait rien
            //on va remplir la commande avant de la sauvegarder
            $fac = new Facture();

            //on recup le panier dans la session pour ensuite le parcourir en remplir les EPanier 

            $fac->setCreatedAt(new DateTimeImmutable('now'));
            $fac->setUser($user);
            foreach ($panier as $id => $quantite) {
                $epanier = new EPanier();
                $produit = $produitRepository->find($id);
                $epanier->setProduit($produit)
                    ->setPrixU($produit->getPrix2())
                    ->setQuantite($quantite);
                $fac->addPanier($epanier); //on lajoute ensuite a la facture
            }
            //on met la facture dans la base
            $em->persist($fac);
            $em->flush();
            //on vide le panier
            $session->remove('panier');
            return $this->redirectToRoute("facture_valider");
        } else {
            return $this->redirect($_SERVER['HTTP_REFERER']);
        }
    }
    #[Route('/ok', name: 'facture_valider')]
    public function facval(CategorieRepository $cats): Response
    {
        return $this->render('home/ok.html.twig', ["text" => 'Votre commande a bien été pris en compte !', 'etat' => "positif", 'cat' => $cats->findAll(), 'bread' => '']);
    }
}
