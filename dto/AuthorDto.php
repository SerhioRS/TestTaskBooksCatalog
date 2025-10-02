<?php
namespace app\dto;

class AuthorDto extends BaseDto
{
    public string $name;

    public function rules(): array
    {
        return [
            ['name', 'required'],
            ['name', 'string', 'max' => 150],
        ];
    }
}
