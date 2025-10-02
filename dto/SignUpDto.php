<?php
namespace app\dto;

class SignupDto extends BaseDto
{
    public string $username;
    public string $password;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['username', 'string', 'min' => 3, 'max' => 50],
            ['password', 'string', 'min' => 6],
        ];
    }
}
