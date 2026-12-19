<?php

declare(strict_types=1);

interface Diskon
{
    public function hitung(float $total): float;
}

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9; // Diskon 10%
    }
}

class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0.0, $total - 5000); // Potongan Rp5.000
    }
}

class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total; // Tanpa potongan
    }
}
class Kasir
{
    public function bayar(float $total, Diskon $d): float
    {
        return $d->hitung($total);
    }
}
class CheckoutService
{
    public function __construct(
        private Kasir $kasir,
        private Diskon $diskonDefault
    ) {}

    public function prosesTransaksi(float $total, ?Diskon $diskon = null): float
    {
        $diskonDipakai = $diskon ?? $this->diskonDefault;
        return $this->kasir->bayar($total, $diskonDipakai);
    }
}
    $kasir = new Kasir();
    echo "Pelajar (100000): " . $kasir->bayar(100000, new DiskonPelajar()) . PHP_EOL;
    echo "Member  (100000): " . $kasir->bayar(100000, new DiskonMember()) . PHP_EOL;
    echo "Normal  (100000): " . $kasir->bayar(100000, new TanpaDiskon()) . PHP_EOL;

    $checkout = new CheckoutService($kasir, new TanpaDiskon());
    echo "Checkout default (100000): " . $checkout->prosesTransaksi(100000) . PHP_EOL;
    echo "Checkout pelajar (100000): " . $checkout->prosesTransaksi(100000, new DiskonPelajar()) . PHP_EOL;