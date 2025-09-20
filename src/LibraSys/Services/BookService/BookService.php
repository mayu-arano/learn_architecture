<?php

namespace LibraSys\Services\BookService;

use LibraSys\SharedKernel\Infrastructure\ServiceInterface;
use LibraSys\SharedKernel\Domain\Book;
use LibraSys\Services\BookService\Repository\BookRepository;
use LibraSys\Services\BookService\QueryService\BookQueryService;
use Illuminate\Http\Request;

class BookService implements ServiceInterface
{
    private BookRepository $bookRepository;
    private BookQueryService $bookQueryService;

    public function __construct(BookRepository $bookRepository, BookQueryService $bookQueryService)
    {
        $this->bookRepository = $bookRepository;
        $this->bookQueryService = $bookQueryService;
    }

    public function getName(): string
    {
        return 'book-service';
    }

    public function getVersion(): string
    {
        return '2.0.0';
    }

    public function boot(): void
    {
        // サービス初期化処理
    }

    public function getEndpoints(): array
    {
        return [
            'POST api/books' => 'createBook',
            'GET api/books/{id}' => 'getBook',
            'GET api/books' => 'getAllBooks',
            'PUT api/books/{id}' => 'updateBook',
            'DELETE api/books/{id}' => 'deleteBook',
        ];
    }

    public function createBook(Request $request): array
    {
        $book = new Book(
            $request->input('title'),
            $request->input('author'),
            $request->input('isbn')
        );

        $savedBook = $this->bookRepository->save($book);

        return $savedBook->toArray();
    }

    public function getBook(Request $request): ?array
    {
        $id = $request->route('id');
        $book = $this->bookQueryService->getBookWithRentalHistory($id);

        return $book;
    }

    public function getAllBooks(Request $request): array
    {
        return $this->bookQueryService->getAllBooks();
    }

    public function updateBook(Request $request): array
    {
        $id = $request->route('id');
        $book = $this->bookRepository->findById($id);

        if (!$book) {
            throw new \Exception('Book not found');
        }

        $updatedBook = new Book(
            $request->input('title', $book->getTitle()),
            $request->input('author', $book->getAuthor()),
            $request->input('isbn', $book->getIsbn()),
            $book->getId()
        );

        $savedBook = $this->bookRepository->save($updatedBook);

        return $savedBook->toArray();
    }

    public function deleteBook(Request $request): array
    {
        $id = $request->route('id');
        $result = $this->bookRepository->delete($id);

        return ['deleted' => $result];
    }
}
