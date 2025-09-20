<?php

namespace LibraSys\Services\BookService\Repository;

use LibraSys\SharedKernel\Domain\Book;
use LibraSys\Infrastructure\EloquentModel\Book as BookModel;

class BookRepository
{
    public function save(Book $book): Book
    {
        if ($book->getId()) {
            // 更新
            $bookModel = BookModel::find($book->getId());
            if (!$bookModel) {
                throw new \Exception('Book not found for update');
            }
        } else {
            // 新規作成
            $bookModel = new BookModel();
        }

        $bookModel->title = $book->getTitle();
        $bookModel->author = $book->getAuthor();
        $bookModel->isbn = $book->getIsbn();
        $bookModel->save();

        if (!$book->getId()) {
            $book->setId($bookModel->id);
        }

        return $book;
    }

    public function findById(int $id): ?Book
    {
        $bookModel = BookModel::find($id);
        if (!$bookModel) {
            return null;
        }

        return new Book(
            $bookModel->title,
            $bookModel->author,
            $bookModel->isbn,
            $bookModel->id
        );
    }

    public function delete(int $id): bool
    {
        $bookModel = BookModel::find($id);
        if (!$bookModel) {
            return false;
        }

        return $bookModel->delete();
    }

    public function findAll(): array
    {
        $bookModels = BookModel::all();
        $books = [];

        foreach ($bookModels as $bookModel) {
            $books[] = new Book(
                $bookModel->title,
                $bookModel->author,
                $bookModel->isbn,
                $bookModel->id
            );
        }

        return $books;
    }
}
