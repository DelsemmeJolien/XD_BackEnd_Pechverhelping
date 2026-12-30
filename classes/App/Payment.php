<?php

namespace App;

class Payment
{
    private ?int $id = null;
    private int $invoiceId;
    private int $paymentMethodId;
    private \DateTime $paidAt;

    // GETTERS

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInvoiceId(): int
    {
        return $this->invoiceId;
    }

    public function getPaymentMethodId(): int
    {
        return $this->paymentMethodId;
    }

    public function getPaidAt(): \DateTime
    {
        return $this->paidAt;
    }

    // SETTERS

    public function setInvoiceId(int $invoiceId): self
    {
        $this->invoiceId = $invoiceId;
        return $this;
    }

    public function setPaymentMethodId(int $paymentMethodId): self
    {
        $this->paymentMethodId = $paymentMethodId;
        return $this;
    }

    public function setPaidAt(\DateTime $paidAt): self
    {
        $this->paidAt = $paidAt;
        return $this;
    }
}