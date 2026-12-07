<?php

declare(strict_types=1);

class Produk
{
    public string $nama;
    public int $harga;
    public int $stok;

    public function __construct(string $nama, int $harga, int $stok)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return "{$this->nama} | Harga: Rp" . number_format($this->harga, 0, ',', '.')
            . " | Stok: {$this->stok} | Total Nilai: Rp" . number_format($this->totalNilai(), 0, ',', '.');
    }
}
