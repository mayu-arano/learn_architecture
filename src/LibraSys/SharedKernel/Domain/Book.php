<?php

namespace LibraSys\SharedKernel\Domain;

class Book
{
    private string $title;
    private string $author;
    private string $isbn;
    private ?int $id = null;

    public function __construct(string $title, string $author, string $isbn, ?int $id = null)
    {
        $this->title = $title;
        $this->author = $author;
        $this->isbn = $isbn;
        $this->id = $id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'isbn' => $this->isbn,
        ];
    }
}
