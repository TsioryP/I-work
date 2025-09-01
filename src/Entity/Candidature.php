<?php
namespace App\Entity;

use App\Entity\Student;
use App\Entity\Offer;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Candidature
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Student::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    #[ORM\ManyToOne(targetEntity: Offer::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Offer $offer = null;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $appliedAt;

    public function __construct()
    {
        $this->appliedAt = new \DateTime();
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getStudent(): ?Student
    {
        return $this->student;
    }
    public function setStudent(?Student $student): self
    {
        $this->student = $student;
        return $this;
    }
    public function getOffer(): ?Offer
    {
        return $this->offer;
    }
    public function setOffer(?Offer $offer): self
    {
        $this->offer = $offer;
        return $this;
    }

    // Getters / setters ...
}
