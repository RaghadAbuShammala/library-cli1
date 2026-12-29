<?php
declare(strict_types=1);
namespace App\Models;
use App\Contracts\Borrowable;
use App\Exceptions\BookAlreadyOutException;

final class Book implements Borrowable {
    private ?Member $borrower = null;

    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $author,
    ) {}

    public function borrow(Member $member): void {
        if ($this->borrower !== null) {
            throw new BookAlreadyOutException("Book '{$this->title}' is already borrowed by {$this->borrower->name}.");
        }
        $this->borrower = $member;
    }

    public function returnBook(): void { $this->borrower = null; }
    public function isAvailable(): bool { return $this->borrower === null; }
    public function borrower(): ?Member { return $this->borrower; }
}
