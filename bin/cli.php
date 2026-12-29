<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Exceptions\BookAlreadyOutException;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

$book = new Book(1, 'Clean Code', 'Robert C. Martin');
$alice = new Member(1, 'Alice');
$bob = new Member(2, 'Bob');

$loan1 = new Loan($book, $alice);
echo "Loan 1 status: {$loan1->status()->value}\n";

try {
    new Loan($book, $bob);
} catch (BookAlreadyOutException $e) {
    echo "Caught error: {$e->getMessage()}\n";
}

$loan1->markReturned();
echo "Loan 1 status after return: {$loan1->status()->value}\n";

$loan2 = new Loan($book, $bob);
echo "Loan 2 status: {$loan2->status()->value} (borrower: {$book->borrower()?->name})\n";
