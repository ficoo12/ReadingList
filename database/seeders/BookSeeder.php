<?php

namespace Database\Seeders;

use App\Enums\BookStatus;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriesByName = collect([
            'Fiction',
            'Fantasy',
            'Young Adult',
            'Web Development',
            'JavaScript',
            'HTML & CSS',
            'PHP',
            'UX Design',
            'Software Engineering',
        ])->mapWithKeys(fn (string $name): array => [$name => Category::firstOrCreate(['name' => $name])]);

        $books = [
            [
                'title' => "Harry Potter and the Sorcerer's Stone",
                'author' => 'J.K. Rowling',
                'status' => BookStatus::Read->value,
                'rating' => 5,
                'notes' => implode("\n", [
                    '- Harry learns on his 11th birthday that he is a wizard and leaves the Dursleys for Hogwarts.',
                    '- He is sorted into Gryffindor and becomes friends with Ron and Hermione.',
                    '- The Mirror of Erised shows the deepest desire of whoever looks into it.',
                    '- Quirrell, sharing his body with Voldemort, tries to steal the Stone; it is destroyed afterwards.',
                ]),
                'isbn' => '9780590353427',
                'categories' => ['Fiction', 'Fantasy', 'Young Adult'],
            ],
            [
                'title' => 'Harry Potter and the Chamber of Secrets',
                'author' => 'J.K. Rowling',
                'status' => BookStatus::Read->value,
                'rating' => 4,
                'notes' => implode("\n", [
                    '- The Chamber of Secrets is opened and students are being petrified.',
                    "- Tom Riddle's diary possesses Ginny and is the one opening the Chamber.",
                    '- The monster is a basilisk; Harry kills it with the sword of Gryffindor and destroys the diary.',
                    '- Harry turns out to be a Parselmouth, and he tricks Lucius Malfoy into freeing Dobby.',
                ]),
                'isbn' => '9780439064873',
                'categories' => ['Fiction', 'Fantasy', 'Young Adult'],
            ],
            [
                'title' => 'Harry Potter and the Prisoner of Azkaban',
                'author' => 'J.K. Rowling',
                'status' => BookStatus::Read->value,
                'rating' => 5,
                'notes' => implode("\n", [
                    "- Sirius Black escapes Azkaban and is believed to be after Harry, but he is Harry's godfather and innocent.",
                    "- Peter Pettigrew, hiding as Ron's rat Scabbers, is the one who betrayed Harry's parents.",
                    '- Lupin is a werewolf and teaches Harry the Patronus Charm against dementors.',
                    "- Hermione's Time-Turner lets them go back and save both Buckbeak and Sirius.",
                ]),
                'isbn' => '9780439136365',
                'categories' => ['Fiction', 'Fantasy', 'Young Adult'],
            ],
            [
                'title' => 'Harry Potter and the Goblet of Fire',
                'author' => 'J.K. Rowling',
                'status' => BookStatus::Reading->value,
                'rating' => null,
                'notes' => implode("\n", [
                    '- After the Quidditch World Cup final, the Dark Mark appears in the sky for the first time in years.',
                    '- Hogwarts hosts the Triwizard Tournament with Beauxbatons and Durmstrang.',
                    '- The Goblet of Fire picks Harry as a fourth champion even though he is underage and did not enter.',
                ]),
                'isbn' => '9780439139601',
                'categories' => ['Fiction', 'Fantasy', 'Young Adult'],
            ],
            [
                'title' => 'Harry Potter and the Order of the Phoenix',
                'author' => 'J.K. Rowling',
                'status' => BookStatus::WantToRead->value,
                'rating' => null,
                'notes' => null,
                'isbn' => '9780439358071',
                'categories' => ['Fiction', 'Fantasy', 'Young Adult'],
            ],
            [
                'title' => 'Harry Potter and the Half-Blood Prince',
                'author' => 'J.K. Rowling',
                'status' => BookStatus::WantToRead->value,
                'rating' => null,
                'notes' => null,
                'isbn' => '9780439785969',
                'categories' => ['Fiction', 'Fantasy', 'Young Adult'],
            ],
            [
                'title' => 'Harry Potter and the Deathly Hallows',
                'author' => 'J.K. Rowling',
                'status' => BookStatus::WantToRead->value,
                'rating' => null,
                'notes' => null,
                'isbn' => '9780545139700',
                'categories' => ['Fiction', 'Fantasy', 'Young Adult'],
            ],
            [
                'title' => 'HTML and CSS: Design and Build Websites',
                'author' => 'Jon Duckett',
                'status' => BookStatus::Read->value,
                'rating' => 5,
                'notes' => implode("\n", [
                    '- HTML describes the structure of a page (headings, paragraphs, lists, links, images); CSS describes how it looks.',
                    '- Every element is a box: content, padding, border and margin.',
                    '- When CSS rules conflict, the more specific selector wins; with equal specificity, the later rule wins.',
                    '- Form inputs need a name attribute to be sent to the server and a label for accessibility.',
                ]),
                'isbn' => '9781118008188',
                'categories' => ['Web Development', 'HTML & CSS'],
            ],
            [
                'title' => 'JavaScript and jQuery: Interactive Front-End Web Development',
                'author' => 'Jon Duckett',
                'status' => BookStatus::Read->value,
                'rating' => 4,
                'notes' => implode("\n", [
                    '- JavaScript reads and changes the page through the DOM tree (querySelector, getElementById).',
                    '- addEventListener reacts to user actions; event delegation handles many elements with one listener on their parent.',
                    '- jQuery wraps elements with $(selector) and lets you chain methods; most of it is now possible in plain JavaScript.',
                    '- Ajax loads data (usually JSON) from the server without reloading the page.',
                ]),
                'isbn' => '9781118531648',
                'categories' => ['Web Development', 'JavaScript'],
            ],
            [
                'title' => 'Eloquent JavaScript',
                'author' => 'Marijn Haverbeke',
                'status' => BookStatus::Reading->value,
                'rating' => null,
                'notes' => implode("\n", [
                    '- let and const create bindings; a const binding cannot be reassigned, but an object inside it can still change.',
                    '- A closure is a function that remembers the variables from the scope where it was created.',
                    '- Objects are compared by identity, not content: two objects with the same properties are not ===.',
                ]),
                'isbn' => '9781593279509',
                'categories' => ['Web Development', 'JavaScript'],
            ],
            [
                'title' => 'JavaScript: The Good Parts',
                'author' => 'Douglas Crockford',
                'status' => BookStatus::WantToRead->value,
                'rating' => null,
                'notes' => null,
                'isbn' => '9780596517748',
                'categories' => ['Web Development', 'JavaScript'],
            ],
            [
                'title' => 'Laravel: Up & Running',
                'author' => 'Matt Stauffer',
                'status' => BookStatus::Reading->value,
                'rating' => null,
                'notes' => implode("\n", [
                    '- Name routes with ->name() and link to them with route(), so URLs can change without breaking links.',
                    '- Route groups share middleware and prefixes between routes.',
                    '- In Blade, {{ }} escapes output against XSS; {!! !!} does not, so only use it for trusted HTML.',
                ]),
                'isbn' => '9781492041214',
                'categories' => ['Web Development', 'PHP'],
            ],
            [
                'title' => "Don't Make Me Think, Revisited",
                'author' => 'Steve Krug',
                'status' => BookStatus::WantToRead->value,
                'rating' => null,
                'notes' => null,
                'isbn' => '9780321965516',
                'categories' => ['Web Development', 'UX Design'],
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'status' => BookStatus::WantToRead->value,
                'rating' => null,
                'notes' => null,
                'isbn' => '9780132350884',
                'categories' => ['Software Engineering'],
            ],
        ];


        foreach ($books as $bookData) {
            $book = Book::updateOrCreate(
                ['isbn' => $bookData['isbn']],
                [
                    ...Arr::except($bookData, ['categories']),
                    'cover_url' => "https://covers.openlibrary.org/b/isbn/{$bookData['isbn']}-M.jpg",
                ],
            );

            $book->categories()->sync(
                $categoriesByName->only($bookData['categories'])->pluck('id')
            );
        }
    }
}
