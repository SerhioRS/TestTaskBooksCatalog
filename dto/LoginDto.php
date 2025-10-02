<?php
namespace app\dto;

class LoginDto extends BaseDto
{
    public string $username;
    public string $password;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
        ];
    }
}
