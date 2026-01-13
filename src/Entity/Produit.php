<?php

namespace App\Entity;

use App\Repository\ProduitRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProduitRepository::class)]
class Produit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?float $prix = null;

    #[ORM\Column(nullable: true)]
    private ?float $prixARreduction = null;

    #[ORM\ManyToOne(inversedBy: 'produits')]
    private ?Categorie $categorie = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $dispo = null;

    #[ORM\Column(nullable: true)]
    private ?int $pub = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $textPub = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: Image::class, cascade: ['persist'])]
    private Collection $images;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: EPanier::class)]
    private Collection $ePaniers;


    public function __construct()
    {
        $this->images = new ArrayCollection();
        $this->ePaniers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }
    public function getPrix2(): ?float
    {
        if ($this->prixARreduction == null) {
            return $this->prix;
        } else {
            return $this->prix - ($this->prix * $this->prixARreduction / 100);
        }
    }

    public function setPrix(float $prix): self
    {
        $this->prix = $prix;

        return $this;
    }

    public function getPrixARreduction(): ?float
    {
        return $this->prixARreduction;
    }

    public function setPrixARreduction(?float $prixARreduction): self
    {
        $this->prixARreduction = $prixARreduction;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): self
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getDispo(): ?string
    {
        return $this->dispo;
    }

    public function setDispo(?string $dispo): self
    {
        $this->dispo = $dispo;

        return $this;
    }

    public function getPub(): ?int
    {
        return $this->pub;
    }

    public function setPub(?int $pub): self
    {
        $this->pub = $pub;

        return $this;
    }

    public function getTextPub(): ?string
    {
        return $this->textPub;
    }

    public function setTextPub(?string $textPub): self
    {
        $this->textPub = $textPub;

        return $this;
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

    /**
     * @return Collection<int, Image>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(Image $image): self
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setProduit($this);
        }

        return $this;
    }

    public function removeImage(Image $image): self
    {
        if ($this->images->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getProduit() === $this) {
                $image->setProduit(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, EPanier>
     */
    public function getEPaniers(): Collection
    {
        return $this->ePaniers;
    }

    public function addEPanier(EPanier $ePanier): self
    {
        if (!$this->ePaniers->contains($ePanier)) {
            $this->ePaniers->add($ePanier);
            $ePanier->setProduit($this);
        }

        return $this;
    }

    public function removeEPanier(EPanier $ePanier): self
    {
        if ($this->ePaniers->removeElement($ePanier)) {
            // set the owning side to null (unless already changed)
            if ($ePanier->getProduit() === $this) {
                $ePanier->setProduit(null);
            }
        }

        return $this;
    }
}
