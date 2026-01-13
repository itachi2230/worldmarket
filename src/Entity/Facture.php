<?php

namespace App\Entity;

use App\Repository\FactureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FactureRepository::class)]
class Facture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $etat = null;


    #[ORM\OneToMany(mappedBy: 'facture', targetEntity: EPanier::class, cascade: ['persist'])]
    private Collection $panier;

    #[ORM\ManyToOne(inversedBy: 'factures')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public function __construct()
    {
        $this->panier = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }



    public function getEtat(): ?string
    {
        return $this->etat != null ? $this->etat : "En cour de traitement";
    }

    public function setEtat(?string $etat): self
    {
        $this->etat = $etat;

        return $this;
    }

    /**
     * @return Collection<int, EPanier>
     */
    public function getPanier(): Collection
    {
        return $this->panier;
    }

    public function addPanier(EPanier $panier): self
    {
        if (!$this->panier->contains($panier)) {
            $this->panier->add($panier);
            $panier->setFacture($this);
        }

        return $this;
    }

    public function removePanier(EPanier $panier): self
    {
        if ($this->panier->removeElement($panier)) {
            // set the owning side to null (unless already changed)
            if ($panier->getFacture() === $this) {
                $panier->setFacture(null);
            }
        }

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }
    public function getMontant()
    {
        $total = 0;
        foreach ($this->panier as $epanier) {
            $total += $epanier->getMontant();
        }
        return $total;
    }
    public function getProduits()
    {
        $prods = "";
        foreach ($this->panier as $epanier) {
            $prods .= $epanier->getProduit()->getNom() . " = "  . $epanier->getQuantite() . " <br>";
        }
        return $prods;
    }
}