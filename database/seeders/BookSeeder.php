<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Fiction', 'slug' => 'fiction'],
            ['name' => 'Science', 'slug' => 'science'],
            ['name' => 'History', 'slug' => 'history'],
            ['name' => 'Biography', 'slug' => 'biography'],
            ['name' => 'Technology', 'slug' => 'technology'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create authors
        $authors = [
            ['name' => 'J.K. Rowling', 'bio' => 'British author, best known for the Harry Potter series.'],
            ['name' => 'Stephen King', 'bio' => 'American author of horror, supernatural fiction, suspense, crime, science-fiction, and fantasy novels.'],
            ['name' => 'George Orwell', 'bio' => 'English novelist, essayist, journalist and critic.'],
            ['name' => 'Agatha Christie', 'bio' => 'English writer known for detective novels.'],
            ['name' => 'Isaac Asimov', 'bio' => 'American writer and professor of biochemistry.'],
            ['name' => 'Yuval Noah Harari', 'bio' => 'Israeli historian and professor.'],
        ];

        foreach ($authors as $auth) {
            Author::create($auth);
        }

        // Create books
        $books = [
            [
                'category_id' => 1,
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'author' => 'J.K. Rowling',
                'isbn' => '9780747532699',
                'publication_year' => 1997,
                'total_copies' => 10,
                'available_copies' => 8,
            ],
            [
                'category_id' => 1,
                'title' => 'The Shining',
                'author' => 'Stephen King',
                'isbn' => '9780307743657',
                'publication_year' => 1977,
                'total_copies' => 5,
                'available_copies' => 5,
            ],
            [
                'category_id' => 3,
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'publication_year' => 1949,
                'total_copies' => 7,
                'available_copies' => 7,
            ],
            [
                'category_id' => 1,
                'title' => 'Murder on the Orient Express',
                'author' => 'Agatha Christie',
                'isbn' => '9780062693662',
                'publication_year' => 1934,
                'total_copies' => 6,
                'available_copies' => 6,
            ],
            [
                'category_id' => 2,
                'title' => 'Foundation',
                'author' => 'Isaac Asimov',
                'isbn' => '9780553293357',
                'publication_year' => 1951,
                'total_copies' => 4,
                'available_copies' => 4,
            ],
            [
                'category_id' => 3,
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'publication_year' => 2011,
                'total_copies' => 8,
                'available_copies' => 8,
            ],
            [
                'category_id' => 1,
                'title' => 'Harry Potter and the Chamber of Secrets',
                'author' => 'J.K. Rowling',
                'isbn' => '9780439064873',
                'publication_year' => 1998,
                'total_copies' => 9,
                'available_copies' => 9,
            ],
            [
                'category_id' => 5,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'publication_year' => 2008,
                'total_copies' => 3,
                'available_copies' => 2,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Add Robert C. Martin as author first
        $robert = Author::create([
            'name' => 'Robert C. Martin',
            'bio' => 'American software engineer and author, known as "Uncle Bob".',
        ]);

        // Attach authors to books (many-to-many)
        Book::find(1)->authors()->attach(1); // Harry Potter 1 - J.K. Rowling
        Book::find(2)->authors()->attach(2); // The Shining - Stephen King
        Book::find(3)->authors()->attach(3); // 1984 - George Orwell
        Book::find(4)->authors()->attach(4); // Murder on Orient Express - Agatha Christie
        Book::find(5)->authors()->attach(5); // Foundation - Isaac Asimov
        Book::find(6)->authors()->attach(6); // Sapiens - Yuval Noah Harari
        Book::find(7)->authors()->attach(1); // Harry Potter 2 - J.K. Rowling
        Book::find(8)->authors()->attach($robert->id); // Clean Code - Robert C. Martin
    }
}
