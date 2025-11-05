<?php

namespace App\Entity;

use App\Repository\TransactionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TransactionRepository::class)]
class Transaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $customer_name = null;

    #[ORM\Column(length: 255)]
    private ?string $property_name = null;

    #[ORM\Column]
    private ?float $downpayment = null;

    #[ORM\Column]
    private ?float $monthly = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomerName(): ?string
    {
        return $this->customer_name;
    }

    public function setCustomerName(string $customer_name): static
    {
        $this->customer_name = $customer_name;

        return $this;
    }

    public function getPropertyName(): ?string
    {
        return $this->property_name;
    }

    public function setPropertyName(string $property_name): static
    {
        $this->property_name = $property_name;

        return $this;
    }

    public function getDownpayment(): ?float
    {
        return $this->downpayment;
    }

    public function setDownpayment(float $downpayment): static
    {
        $this->downpayment = $downpayment;

        return $this;
    }

    public function getMonthly(): ?float
    {
        return $this->monthly;
    }

    public function setMonthly(float $monthly): static
    {
        $this->monthly = $monthly;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }
}
