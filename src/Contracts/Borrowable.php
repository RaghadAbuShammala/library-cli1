<?php
declare(strict_types=1);
namespace App\Contracts;
use App\Models\Member;

interface Borrowable {
    public function borrow(Member $member): void;
    public function returnBook(): void;
    public function isAvailable(): bool;
}
