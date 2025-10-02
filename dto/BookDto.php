<?php
namespace app\dto;

class BookDto extends BaseDto{
    public string $title;
    public ?string $description = null;
    public int $year;
    public ?string $cover = null;
    public ?array $authorsIds = null;

    public function rules(): array{
        return [
          [['title', 'year'], 'required'],
          ['title', 'string', 'max' => 255],
          ['description', 'string', 'max' => 2000],
          ['cover', 'string', 'max' => 1024],
          ['authorsIds', 'each', 'rule' => ['integer']],
        ];
    }
}