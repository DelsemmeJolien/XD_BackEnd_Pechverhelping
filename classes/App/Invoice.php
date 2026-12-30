<?php

namespace App;

class Invoice
{
    private ?int $id = null;
    private string $invoiceNumber;
    private \DateTime $invoiceDate;
    private \DateTime $dueDate;
    private array $lines = [];

    // Een bestaand factuur-ID instellen.
    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setInvoiceNumber(string $invoiceNumber): self
    {
        $this->invoiceNumber = $invoiceNumber;
        return $this;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceDate(\DateTime $invoiceDate): self
    {
        $this->invoiceDate = $invoiceDate;
        return $this;
    }

    public function getInvoiceDate(): \DateTime
    {
        return $this->invoiceDate;
    }

    public function setDueDate(\DateTime $dueDate): self
    {
        $this->dueDate = $dueDate;
        return $this;
    }

    public function getDueDate(): \DateTime
    {
        return $this->dueDate;
    }

    // Voegt een factuurregel toe.
    public function addLine(InvoiceLine $line): void
    {
        $this->lines[] = $line;
    }

    // Telt alle bedragen exclusief btw op.
    public function getTotalExclVat(): float
    {
        $total = 0.0;

        foreach ($this->lines as $line) {
            $total += $line->getAmountExclVat();
        }

        return round($total, 2);
    }

    // Telt de bedragen en de btw op.
    public function getTotalInclVat(): float
    {
        $total = 0.0;

        foreach ($this->lines as $line) {
            $total += $line->getAmountExclVat();
            $total += $line->getVatAmount();
        }

        return round($total, 2);
    }

    // Controleert of er een betaling voor de factuur bestaat.
    public function isPaid(): bool
    {
        if ($this->id === null) {
            return false;
        }

        $conn = Db::getConnection();

        $stmt = $conn->prepare(
            'SELECT COUNT(*) FROM payments WHERE fk_invoice_id = :invoice_id'
        );

        $stmt->execute(['invoice_id' => $this->id]);

        return (int) $stmt->fetchColumn() > 0;
    }
}