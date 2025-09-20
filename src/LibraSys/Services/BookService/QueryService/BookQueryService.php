<?php

namespace LibraSys\Services\BookService\QueryService;

use LibraSys\Infrastructure\EloquentModel\Book as BookModel;
use LibraSys\Infrastructure\EloquentModel\BookRentalHistory;

class BookQueryService
{
    public function getBookWithRentalHistory(int $id): ?array
    {
        $bookModel = BookModel::with('rentalHistories')->find($id);
        
        if (!$bookModel) {
            return null;
        }

        return [
            'id' => $bookModel->id,
            'title' => $bookModel->title,
            'author' => $bookModel->author,
            'isbn' => $bookModel->isbn,
            'rental_histories' => $bookModel->rentalHistories->map(function ($history) {
                return [
                    'id' => $history->id,
                    'user_id' => $history->user_id,
                    'rented_at' => $history->rented_at,
                    'returned_at' => $history->returned_at,
                ];
            })->toArray()
        ];
    }

    public function getAllBooks(): array
    {
        $bookModels = BookModel::all();
        
        return $bookModels->map(function ($bookModel) {
            return [
                'id' => $bookModel->id,
                'title' => $bookModel->title,
                'author' => $bookModel->author,
                'isbn' => $bookModel->isbn,
            ];
        })->toArray();
    }
}
