<?php

namespace App\Controller;

use App\Entity\Image;
use App\Entity\Pub;
use App\Form\PubType;
use App\Repository\CategorieRepository;
use App\Repository\ImageRepository;
use App\Repository\PubRepository;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('')]
class PubController extends AbstractController
{
    #[Route('/adminspubs', name: 'app_pub_index', methods: ['GET'])]
    public function index(PubRepository $pubRepository, CategorieRepository $cats): Response
    {
        return $this->render('pub/index.html.twig', [
            'pubs' => $pubRepository->findAll(), 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/adminspub/new', name: 'app_pub_new', methods: ['GET', 'POST'])]
    public function new(Request $request, PubRepository $pubRepository, CategorieRepository $cats): Response
    {
        $pub = new Pub();
        $form = $this->createForm(PubType::class, $pub);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->get('actif') == true) {
                $pub->setActif(1);
            }
            $pub->setCreatedAt(new DateTimeImmutable('now'));
            $image = $form->get('image')->getData();
            if ($image != null) {
                $fichier = md5(uniqid()) . '.' . $image->guessExtension();
                $image->move($this->getParameter('images_dir'), $fichier);
                $pub->setImage((new Image())->setNom($fichier));
            }
            $pubRepository->save($pub, true);

            return $this->redirectToRoute('app_pub_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('pub/new.html.twig', [
            'pub' => $pub,
            'form' => $form, 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/adminspub/{id}', name: 'app_pub_show', methods: ['GET'])]
    public function show(Pub $pub, CategorieRepository $cats): Response
    {
        return $this->render('pub/show.html.twig', [
            'pub' => $pub, 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/adminspub/{id}/edit', name: 'app_pub_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Pub $pub, PubRepository $pubRepository, CategorieRepository $cats): Response
    {
        $form = $this->createForm(PubType::class, $pub);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->get('actif')->getData() == true) {
                $pub->setActif(1);
            } else ($pub->setActif(0));
            $image = $form->get('image')->getData();
            if ($image != null) {
                $fichier = md5(uniqid()) . '.' . $image->guessExtension();
                $image->move($this->getParameter('images_dir'), $fichier);
                $pub->setImage((new Image())->setNom($fichier));
            }
            $pubRepository->save($pub, true);

            return $this->redirectToRoute('app_pub_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('pub/edit.html.twig', [
            'pub' => $pub,
            'form' => $form, 'cat' => $cats->findAll(),
        ]);
    }

    #[Route('/adminspubd/{id}', name: 'app_pub_delete', methods: ['POST'])]
    public function delete(Request $request, Pub $pub, PubRepository $pubRepository, CategorieRepository $cats, ImageRepository $imageRepository): Response
    {
        if ($this->isCsrfTokenValid('delete' . $pub->getId(), $request->request->get('_token'))) {
            //$imageRepository->remove($pub->getImage(), true);
            if ($pub->getImage() != null) {
                $nom = $this->getParameter('images_dir') . '/' . $pub->getImage()->getNom();
                if (file_exists($nom)) {
                    unlink($nom);
                }
            }
            $pubRepository->remove($pub, true);
        }

        return $this->redirectToRoute('app_pub_index', [], Response::HTTP_SEE_OTHER);
    }
}
