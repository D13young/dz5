<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class BookTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Author::factory()->create();
        Company::factory()->create();
    }

    public function test_books_list(): void
    {
        Book::factory()->create();

        $response = $this->get(route('books.index'));

        $response->assertStatus(200);
        $response->assertViewHas('books');
    }

    public function test_book_store(): void
    {
        $author = Author::query()->first();
        $company = Company::query()->first();

        $createdDate = Carbon::now()->toDateString();
        $data = [
            'name' => 'Test Book Name',
            'description' => 'Test Book Description',
            'created_date' => $createdDate,
            'author_id' => $author->id,
            'company_id' => $company->id,
        ];

        $response = $this->post(route('books.store'), $data);
        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'name' => $data['name'],
            'description' => $data['description'],
            'author_id' => $author->id,
            'company_id' => $company->id,
        ]);

        $book = Book::query()->where('name', $data['name'])->first();
        $this->assertNotNull($book);
        $this->assertEquals($data['name'], $book->name);
        $this->assertEquals($data['description'], $book->description);
        $this->assertEquals($author->id, $book->author_id);
        $this->assertEquals($company->id, $book->company_id);
    }

    public function test_book_update(): void
    {
        $book = Book::factory()->create();

        $newAuthor = Author::factory()->create();
        $newCompany = Company::factory()->create();
        $newCreatedDate = Carbon::now()->addDays(rand(1, 30))->toDateString();

        $data = [
            'name' => 'Updated Book Name',
            'description' => 'Updated Book Description',
            'created_date' => $newCreatedDate,
            'author_id' => $newAuthor->id,
            'company_id' => $newCompany->id,
        ];

        $response = $this->patch(route('books.update', $book->id), $data);
        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $book->refresh();

        $this->assertEquals($data['name'], $book->name);
        $this->assertEquals($data['description'], $book->description);
        $this->assertEquals($data['author_id'], $book->author_id);
        $this->assertEquals($data['company_id'], $book->company_id);
    }

    public function test_book_destroy(): void
    {
        $book = Book::factory()->create();
        $bookId = $book->id;

        $response = $this->delete(route('books.destroy', $bookId));
        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('books', [
            'id' => $bookId,
        ]);
    }

    public function test_book_create_view(): void
    {
        $response = $this->get(route('books.create'));

        $response->assertStatus(200);
        $response->assertViewHas('authors');
        $response->assertViewHas('companies');
    }

    public function test_book_edit_view(): void
    {
        $book = Book::factory()->create();

        $response = $this->get(route('books.edit', $book->id));

        $response->assertStatus(200);
        $response->assertViewHas('book');
        $response->assertViewHas('authors');
        $response->assertViewHas('companies');
    }

    public function test_book_store_validation_required(): void
    {
        $response = $this->post(route('books.store'), []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['name', 'description', 'created_date', 'author_id', 'company_id']);
    }
}

