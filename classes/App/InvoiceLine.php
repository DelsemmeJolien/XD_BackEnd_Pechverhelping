<?php

namespace App;

class InvoiceLine
{
    private ?int $id = null;
    private int $invoiceId;
    private ?int $membershipId = null;
    private ?int $callId = null;
    private string $description;
    private float $amountExclVat;
    private float $vatPct;

    // GETTERS

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInvoiceId(): int
    {
        return $this->invoiceId;
    }

    public function getMembershipId(): ?int
    {
        return $this->membershipId;
    }

    public function getCallId(): ?int
    {
        return $this->callId;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getAmountExclVat(): float
    {
        return $this->amountExclVat;
    }

    public function getVatPct(): float
    {
        return $this->vatPct;
    }

    // SETTERS

    public function setInvoiceId(int $invoiceId): self
    {
        $this->invoiceId = $invoiceId;
        return $this;
    }

    public function setMembershipId(?int $membershipId): self
    {
        $this->membershipId = $membershipId;
        return $this;
    }

    public function setCallId(?int $callId): self
    {
        $this->callId = $callId;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $description = trim($description);

        if ($description === '') {
            throw new \InvalidArgumentException('Vul een omschrijving in.');
        }

        if (mb_strlen($description) > 500) {
            throw new \InvalidArgumentException(
                'De omschrijving mag maximaal 500 tekens bevatten.'
            );
        }

        $this->description = $description;
        return $this;
    }

    public function setAmountExclVat(float $amountExclVat): self
    {
        $this->amountExclVat = $amountExclVat;
        return $this;
    }

    public function setVatPct(float $vatPct): self
    {
        if ($vatPct < 0 || $vatPct > 100) {
            throw new \InvalidArgumentException(
                'Het btw-percentage moet tussen 0 en 100 liggen.'
            );
        }

        $this->vatPct = $vatPct;
        return $this;
    }

    // Berekent het btw-bedrag van de factuurregel.
    public function getVatAmount(): float
    {
        return round($this->amountExclVat * $this->vatPct / 100, 2);
    }
}