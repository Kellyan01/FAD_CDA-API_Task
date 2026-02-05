<?php

namespace App\Entity;

use App\Repository\TaskRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

//Importer les Attribut de Group
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[GROUPS('task:readAll')]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[GROUPS('task:readAll')]
    private ?string $name_task = null;

    #[ORM\Column(type: Types::TEXT)]
    #[GROUPS('task:readAll')]
    private ?string $content_task = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[GROUPS('task:readAll')]
    private ?\DateTimeImmutable $date_task = null;

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
    #[GROUPS('task:readAll')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[GROUPS('task:readAll')]
    private ?Cat $cat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameTask(): ?string
    {
        return $this->name_task;
    }

    public function setNameTask(string $name_task): static
    {
        $this->name_task = $name_task;

        return $this;
    }

    public function getContentTask(): ?string
    {
        return $this->content_task;
    }

    public function setContentTask(string $content_task): static
    {
        $this->content_task = $content_task;

        return $this;
    }

    public function getDateTask(): ?\DateTimeImmutable
    {
        return $this->date_task;
    }

    public function setDateTask(\DateTimeImmutable $date_task): static
    {
        $this->date_task = $date_task;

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

    public function getCat(): ?Cat
    {
        return $this->cat;
    }

    public function setCat(?Cat $cat): static
    {
        $this->cat = $cat;

        return $this;
    }
}
