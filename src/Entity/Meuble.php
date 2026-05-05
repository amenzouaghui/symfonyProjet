<?php
 
namespace App\Entity;
 
use App\Entity\LigneCommande;
use App\Repository\MeubleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
 
#[ORM\Entity(repositoryClass: MeubleRepository::class)]
class Meuble
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[ORM\Column(length: 150)]
    private ?string $nom = null;
 
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;
 
    #[ORM\Column(precision: 10, scale: 2)]
    private ?string $prix = null;
 
    #[ORM\Column]
    private ?int $stock = null;
 
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;
 
    #[ORM\Column]
    private ?bool $isActive = null;
 
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;
 
    #[ORM\ManyToOne(inversedBy: 'meubles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Categorie $categorie = null;
 
    /**
     * @var Collection<int, LigneCommande>
     */
    #[ORM\OneToMany(targetEntity: LigneCommande::class, mappedBy: 'meuble')]
    private Collection $lignesCommande;
 
    public function __construct()
    {
        $this->lignesCommande = new ArrayCollection();
    }
 
    public function getId(): ?int
    {
        return $this->id;
    }
 
    public function getNom(): ?string
    {
        return $this->nom;
    }
 
    public function setNom(string $nom): static
    {
        $this->nom = $nom;
 
        return $this;
    }
 
    public function getDescription(): ?string
    {
        return $this->description;
    }
 
    public function setDescription(?string $description): static
    {
        $this->description = $description;
 
        return $this;
    }
 
    public function getPrix(): ?string
    {
        return $this->prix;
    }
 
    public function setPrix(string $prix): static
    {
        $this->prix = $prix;
 
        return $this;
    }
 
    public function getStock(): ?int
    {
        return $this->stock;
    }
 
    public function setStock(int $stock): static
    {
        $this->stock = $stock;
 
        return $this;
    }
 
    public function getImage(): ?string
    {
        return $this->image;
    }
 
    public function setImage(?string $image): static
    {
        $this->image = $image;
 
        return $this;
    }
 
    public function isActive(): ?bool
    {
        return $this->isActive;
    }
 
    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;
 
        return $this;
    }
 
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }
 
    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
 
        return $this;
    }
 
    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }
 
    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;
 
        return $this;
    }
 
    /**
     * @return Collection<int, LigneCommande>
     */
    public function getLignesCommande(): Collection
    {
        return $this->lignesCommande;
    }
 
    public function addLignesCommande(LigneCommande $lignesCommande): static
    {
        if (!$this->lignesCommande->contains($lignesCommande)) {
            $this->lignesCommande->add($lignesCommande);
            $lignesCommande->setMeuble($this);
        }
 
        return $this;
    }
 
    public function removeLignesCommande(LigneCommande $lignesCommande): static
    {
        if ($this->lignesCommande->removeElement($lignesCommande)) {
            
            if ($lignesCommande->getMeuble() === $this) {
                $lignesCommande->setMeuble(null);
            }
        }
 
        return $this;
    }
}