<?php
 
namespace App\Entity;
use App\Entity\User;
 
use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
 
#[ORM\Entity(repositoryClass: CommandeRepository::class)]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[ORM\Column(length: 50)]
    private ?string $numero = null;
 
    #[ORM\Column(length: 20)]
    private ?string $statut = null;
 
    #[ORM\Column(precision: 10, scale: 2)]
    private ?string $total = null;
 
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresseLivraison = null;
 
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $stripePaymentId = null;
 
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $payeAt = null;
 
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;
 
    #[ORM\ManyToOne(inversedBy: 'commandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;
 
    /**
     * @var Collection<int, LigneCommande>
     */
    #[ORM\OneToMany(targetEntity: LigneCommande::class, mappedBy: 'commande')]
    private Collection $lignesCommande;
 
    public function __construct()
    {
        $this->lignesCommande = new ArrayCollection();
    }
 
    public function getId(): ?int
    {
        return $this->id;
    }
 
    public function getNumero(): ?string
    {
        return $this->numero;
    }
 
    public function setNumero(string $numero): static
    {
        $this->numero = $numero;
 
        return $this;
    }
 
    public function getStatut(): ?string
    {
        return $this->statut;
    }
 
    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
 
        return $this;
    }
 
    public function getTotal(): ?string
    {
        return $this->total;
    }
 
    public function setTotal(string $total): static
    {
        $this->total = $total;
 
        return $this;
    }
 
    public function getAdresseLivraison(): ?string
    {
        return $this->adresseLivraison;
    }
 
    public function setAdresseLivraison(?string $adresseLivraison): static
    {
        $this->adresseLivraison = $adresseLivraison;
 
        return $this;
    }
 
    public function getStripePaymentId(): ?string
    {
        return $this->stripePaymentId;
    }
 
    public function setStripePaymentId(?string $stripePaymentId): static
    {
        $this->stripePaymentId = $stripePaymentId;
 
        return $this;
    }
 
    public function getPayeAt(): ?\DateTimeImmutable
    {
        return $this->payeAt;
    }
 
    public function setPayeAt(?\DateTimeImmutable $payeAt): static
    {
        $this->payeAt = $payeAt;
 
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
 
    public function getUser(): ?User
    {
        return $this->user;
    }
 
    public function setUser(?User $user): static
    {
        $this->user = $user;
 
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
            $lignesCommande->setCommande($this);
        }
 
        return $this;
    }
 
    public function removeLignesCommande(LigneCommande $lignesCommande): static
    {
        if ($this->lignesCommande->removeElement($lignesCommande)) {
            // set the owning side to null (unless already changed)
            if ($lignesCommande->getCommande() === $this) {
                $lignesCommande->setCommande(null);
            }
        }
 
        return $this;
    }
}