<?php
namespace app\dto;

interface IDto
{
    public function getAttributes($names = null, $except = []);

    public function validate($attributeNames = null, $clearErrors = true);

    public function getErrors($attribute = null);
}
