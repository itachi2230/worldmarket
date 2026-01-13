<?php

namespace App\Controller;

use App\Entity\Image;
use App\Entity\Produit;
use App\Form\ProduitType;
use App\Repository\CategorieRepository;
use App\Repository\ImageRepository;
use App\Repository\ProduitRepository;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/adminsproduit')]
class ProduitController extends AbstractController
{
    #[Route('/', name: 'app_produit_index', methods: ['GET'])]
    public function index(ProduitRepository $produitRepository, CategorieRepository $cats): Response
    {
        return $this->render('produit/index.html.twig', [
            'produits' => $produitRepository->findAll(), 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_produit_new', methods: ['GET', 'POST'])]
    public function new(Request $request, ProduitRepository $produitRepository, CategorieRepository $cats): Response
    {
        $produit = new Produit();
        $produit->setCreatedAt(new DateTimeImmutable('now'));
        $form = $this->createForm(ProduitType::class, $produit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $images = $form->get('images')->getData();
            foreach ($images as $image) {
                $fichier = md5(uniqid()) . '.' . $image->guessExtension();
                $image->move($this->getParameter('images_dir'), $fichier);
                $produit->addImage((new Image())->setNom($fichier));
            }
            $produitRepository->save($produit, true);

            return $this->redirectToRoute('app_produit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('produit/new.html.twig', [
            'produit' => $produit,
            'form' => $form, 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'app_produit_show', methods: ['GET'])]
    public function show(Produit $produit, CategorieRepository $cats): Response
    {
        return $this->render('produit/show.html.twig', [
            'produit' => $produit, 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_produit_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Produit $produit, ProduitRepository $produitRepository, CategorieRepository $cats): Response
    {
        $form = $this->createForm(ProduitType::class, $produit);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $images = $form->get('images')->getData();
            foreach ($images as $image) {
                $fichier = md5(uniqid()) . '.' . $image->guessExtension();
                $image->move($this->getParameter('images_dir'), $fichier);
                $produit->addImage((new Image())->setNom($fichier));
            }
            $produitRepository->save($produit, true);

            return $this->redirectToRoute('app_produit_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('produit/edit.html.twig', [
            'produit' => $produit,
            'form' => $form, 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'app_produit_delete', methods: ['POST'])]
    public function delete(Request $request, Produit $produit, ProduitRepository $produitRepository): Response
    {
        if ($this->isCsrfTokenValid('delete' . $produit->getId(), $request->request->get('_token'))) {
            foreach ($produit->getImages() as $image) {
                $nom = $this->getParameter('images_dir') . '/' . $image->getNom();
                if (file_exists($nom)) {
                    unlink($nom);
                }
                $produit->removeImage($image);
            }
            $produitRepository->remove($produit, true);
        }

        return $this->redirectToRoute('app_produit_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/image/{id}', name: 'app_image_delete')]
    public function deleteImage(Request $request, Image $image, ImageRepository $imageRepository): Response
    {
        $nom = $this->getParameter('images_dir') . '/' . $image->getNom();
        if (file_exists($nom)) {
            unlink($nom);
        }
        $imageRepository->remove($image, true);


        return $this->redirect($_SERVER['HTTP_REFERER']);
    }
}
