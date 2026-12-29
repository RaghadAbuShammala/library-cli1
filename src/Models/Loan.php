<?php
declare(strict_types=1);
namespace App\Models;
use App\Enums\LoanStatus;
use DateTimeImmutable;

final class Loan {
    public readonly DateTimeImmutable $borrowedAt;
    private ?DateTimeImmutable $returnedAt = null;
    private LoanStatus $status;

    public function __construct(
        public readonly Book $book,
        public readonly Member $member,
        ?DateTimeImmutable $borrowedAt = null,
    ) {
        $this->borrowedAt = $borrowedAt ?? new DateTimeImmutable();
        $this->status = LoanStatus::Active;
        $this->book->borrow($this->member);
    }

    public function markReturned(?DateTimeImmutable $returnedAt = null): void {
        $this->returnedAt = $returnedAt ?? new DateTimeImmutable();
        $this->status = LoanStatus::Returned;
        $this->book->returnBook();
    }

    public function status(): LoanStatus { return $this->status; }
    public function returnedAt(): ?DateTimeImmutable { return $this->returnedAt; }
}
