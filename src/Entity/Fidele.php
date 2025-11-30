<?php

namespace App\Entity;

use App\Repository\FideleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FideleRepository::class)]
class Fidele
{
    
    // #[ORM\GeneratedValue]
    // #[ORM\Column]
    // private ?int $id = null;
    #[ORM\Id]
    #[ORM\Column(length: 25)]
    private ?string $matricule = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    private ?string $prenom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $datenaissance = null;

    #[ORM\Column(length: 50)]
    private ?string $sexe = null;

    #[ORM\Column(length: 50)]
    private ?string $statutmatrimonial = null;

    #[ORM\Column(length: 100)]
    private ?string $email = null;

    #[ORM\Column(length: 100)]
    private ?string $profession = null;

    #[ORM\Column(length: 100)]
    private ?string $fonction = null;

    #[ORM\Column]
    private ?\DateTime $dateinscription = null;

    #[ORM\Column(length: 100)]
    private ?string $groupe = null;

    #[ORM\Column]
    private ?\DateTime $baptemeeau = null;

    #[ORM\Column]
    private ?\DateTime $baptemesaintesprit = null;

    #[ORM\Column(length: 100)]
    private ?string $origine = null;

    #[ORM\Column(length: 100)]
    private ?string $premiereconfirmation = null;

    #[ORM\Column(length: 15)]
    private ?string $telephone = null;

    #[ORM\Column(length: 100)]
    private ?string $adresse = null;

    #[ORM\Column(length: 255)]
    private ?string $remarque = null;

    #[ORM\Column(length: 255)]
    private ?string $photo = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nationalite = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $quartier = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $commune = null;

    // public function getId(): ?int
    // {
    //     return $this->id;
    // }

    public function getMatricule(): ?string
    {
        return $this->matricule;
    }

    public function setMatricule(string $matricule): static
    {
        $this->matricule = $matricule;

        return $this;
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getDatenaissance(): ?\DateTime
    {
        return $this->datenaissance;
    }

    public function setDatenaissance(\DateTime $datenaissance): static
    {
        $this->datenaissance = $datenaissance;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getStatutmatrimonial(): ?string
    {
        return $this->statutmatrimonial;
    }

    public function setStatutmatrimonial(string $statutmatrimonial): static
    {
        $this->statutmatrimonial = $statutmatrimonial;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getProfession(): ?string
    {
        return $this->profession;
    }

    public function setProfession(string $profession): static
    {
        $this->profession = $profession;

        return $this;
    }

    public function getFonction(): ?string
    {
        return $this->fonction;
    }

    public function setFonction(string $fonction): static
    {
        $this->fonction = $fonction;

        return $this;
    }

    public function getDateinscription(): ?\DateTime
    {
        return $this->dateinscription;
    }

    public function setDateinscription(\DateTime $dateinscription): static
    {
        $this->dateinscription = $dateinscription;

        return $this;
    }

    public function getGroupe(): ?string
    {
        return $this->groupe;
    }

    public function setGroupe(string $groupe): static
    {
        $this->groupe = $groupe;

        return $this;
    }

    public function getBaptemeeau(): ?\DateTime
    {
        return $this->baptemeeau;
    }

    public function setBaptemeeau(\DateTime $baptemeeau): static
    {
        $this->baptemeeau = $baptemeeau;

        return $this;
    }

    public function getBaptemesaintesprit(): ?\DateTime
    {
        return $this->baptemesaintesprit;
    }

    public function setBaptemesaintesprit(\DateTime $baptemesaintesprit): static
    {
        $this->baptemesaintesprit = $baptemesaintesprit;

        return $this;
    }

    public function getOrigine(): ?string
    {
        return $this->origine;
    }

    public function setOrigine(string $origine): static
    {
        $this->origine = $origine;

        return $this;
    }

    public function getPremiereconfirmation(): ?string
    {
        return $this->premiereconfirmation;
    }

    public function setPremiereconfirmation(string $premiereconfirmation): static
    {
        $this->premiereconfirmation = $premiereconfirmation;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getRemarque(): ?string
    {
        return $this->remarque;
    }

    public function setRemarque(string $remarque): static
    {
        $this->remarque = $remarque;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(string $photo): static
    {
        $this->photo = $photo;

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
      public function getNationalite(): ?string
    {
        return $this->nationalite;
    }

    public function setNationalite(string $nationalite): static
    {
        $this->nationalite = $nationalite;

        return $this;
    }
        public function getQuartier(): ?string
    {
        return $this->quartier;
    }

    public function setQuartier(string $quartier): static
    {
        $this->quartier = $quartier;

        return $this;
    }
        public function getCommune(): ?string
    {
        return $this->commune;
    }
    public function setCommune(string $commune): static
    {
        $this->commune = $commune;

        return $this;
    }
}
