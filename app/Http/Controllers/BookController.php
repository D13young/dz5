<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookStoreRequest;
use App\Http\Requests\BookUpdateRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Company;
use App\Repository\BookRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    private BookRepository $bookRepository;
    private const PER_PAGE = 10;

    public function __construct(
        BookRepository $bookRepository
    )
    {
        $this->bookRepository = $bookRepository;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');
        $query = Book::query()->with(['author', 'company']);

        if (!empty($search)) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        return view('books.index', [
            'books' => $query->paginate(self::PER_PAGE),
        ]);
    }

    public function create(): View
    {
        $authors = Author::query()->where('active', true)->get();
        $companies = Company::query()->get();

        return view('books.create', [
            'authors' => $authors,
            'companies' => $companies,
        ]);
    }

    public function store(BookStoreRequest $bookRequest): RedirectResponse
    {
        $this->bookRepository->store($bookRequest);
        return redirect()->back()->with(['success' => 'Book created successfully']);
    }

    public function edit(Book $book): View
    {
        $authors = Author::query()->where('active', true)->get();
        $companies = Company::query()->get();

        return view('books.edit', [
            'book' => $book,
            'authors' => $authors,
            'companies' => $companies,
        ]);
    }

    public function update(Book $book, BookUpdateRequest $bookUpdateRequest): RedirectResponse
    {
        $this->bookRepository->update($book, $bookUpdateRequest);
        return redirect()->back()->with(['success' => 'Book updated successfully']);
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->bookRepository->delete($book);
        return redirect()->route('books.index')->with(['success' => 'Book deleted successfully']);
    }
}

