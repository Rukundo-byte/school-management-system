<?php

namespace Database\Seeders;

use App\Models\LibraryBook;
use Illuminate\Database\Seeder;

class LibraryBookSeeder extends Seeder
{
    public function run(): void
    {
        LibraryBook::insert([
            ['id' => 1, 'title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'isbn' => '978-0-06-112008-4', 'publisher' => 'HarperCollins', 'year' => 1960, 'category' => 'Fiction', 'copies' => 5, 'available_copies' => 3, 'shelf' => 'FIC-001', 'status' => 'available', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 2, 'title' => 'Introduction to Calculus', 'author' => 'Richard Courant', 'isbn' => '978-0-471-43446-4', 'publisher' => 'Wiley', 'year' => 2005, 'category' => 'Mathematics', 'copies' => 3, 'available_copies' => 1, 'shelf' => 'MATH-005', 'status' => 'available', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 3, 'title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'isbn' => '978-0-7432-7356-5', 'publisher' => 'Scribner', 'year' => 1925, 'category' => 'Fiction', 'copies' => 4, 'available_copies' => 4, 'shelf' => 'FIC-002', 'status' => 'available', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 4, 'title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'isbn' => '978-0-553-38016-3', 'publisher' => 'Bantam', 'year' => 1988, 'category' => 'Science', 'copies' => 2, 'available_copies' => 0, 'shelf' => 'SCI-010', 'status' => 'borrowed', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
        ]);
    }
}
