<?php

namespace App\Entity;

use App\Repository\VideoGameRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VideoGameRepository::class)]
class VideoGame
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(message: 'Введите название игры')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Название не должно превышать 255 символов'
    )]
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[Assert\NotBlank(message: 'Введите год выпуска')]
    #[Assert\Range(
        min: 1950,
        max: 2100,
        notInRangeMessage: 'Год должен быть от {{ min }} до {{ max }}'
    )]
    #[ORM\Column]
    private ?int $releaseYear = null;

    #[Assert\NotBlank(message: 'Введите описание игры')]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[Assert\NotBlank(message: 'Введите цену')]
    #[Assert\PositiveOrZero(message: 'Цена не может быть отрицательной')]
    #[ORM\Column]
    private ?float $price = null;

    #[Assert\NotBlank(message: 'Введите возрастной рейтинг')]
    #[Assert\Choice(
        choices: [0, 6, 12, 16, 18],
        message: 'Выберите рейтинг: 0, 6, 12, 16 или 18'
    )]
    #[ORM\Column]
    private ?int $ageLimit = null;

    #[ORM\Column(length: 255)]
    private ?string $image = null;

    #[ORM\ManyToOne(inversedBy: 'videoGames')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Genre $genre = null;

    #[ORM\ManyToOne(inversedBy: 'videoGames')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Developer $developer = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getReleaseYear(): ?int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(int $releaseYear): static
    {
        $this->releaseYear = $releaseYear;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function getAgeLimit(): ?int
    {
        return $this->ageLimit;
    }

    public function setAgeLimit(int $ageLimit): static
    {
        $this->ageLimit = $ageLimit;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getGenre(): ?Genre
    {
        return $this->genre;
    }

    public function setGenre(?Genre $genre): static
    {
        $this->genre = $genre;
        return $this;
    }

    public function getDeveloper(): ?Developer
    {
        return $this->developer;
    }

    public function setDeveloper(?Developer $developer): static
    {
        $this->developer = $developer;
        return $this;
    }
}
