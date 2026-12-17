<?php

namespace App\Domain\Property;

use App\Exceptions\InvalidPropertyOperationException;

class PropertyListing
{
    private string $title;
    private float $price;
    protected string $status;

    public const VALID_STATUSES = ['tersedia', 'terjual', 'disewa'];

    public function __construct(string $title, float $price, string $status = 'tersedia')
    {
        $this->setTitle($title);
        $this->setPrice($price);
        $this->setStatus($status);
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        if (trim($title) === '') {
            throw new InvalidPropertyOperationException('Judul properti wajib diisi.');
        }

        $this->title = trim($title);
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): void
    {
        if ($price <= 0) {
            throw new InvalidPropertyOperationException('Harga harus lebih dari nol.');
        }

        $this->price = $price;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        if (!in_array($status, self::VALID_STATUSES, true)) {
            throw new InvalidPropertyOperationException('Status properti tidak valid.');
        }

        $this->status = $status;
    }

    public function markAsSold(): void
    {
        if ($this->status !== 'tersedia') {
            throw new InvalidPropertyOperationException('Properti tidak tersedia untuk dijual atau diselesaikan transaksinya.');
        }

        $this->status = 'terjual';
    }

    public function markAsRented(): void
    {
        if ($this->status !== 'tersedia') {
            throw new InvalidPropertyOperationException('Properti tidak tersedia untuk disewa.');
        }

        $this->status = 'disewa';
    }
}
