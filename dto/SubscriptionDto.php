<?php
namespace app\dto;

class SubscriptionDto extends BaseDto
{
    public int $author_id;
    public ?int $user_id;
    public ?string $phone = null;

    public function rules(): array
    {
        return [
            [['author_id'], 'required'],
            ['author_id', 'integer'],
            ['phone', 'string', 'max' => 50],
            ['phone', 'unique', 'targetAttribute' => ['phone', 'author_id']],
        ];
    }
}
