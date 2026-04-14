<?php

namespace App\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;

class ArrayToStringTransformer implements DataTransformerInterface
{
    public function transform($value)
    {
        return $value ? explode(',', $value) : [];
    }

    public function reverseTransform($value)
    {
        return is_array($value) ? implode(',', $value) : $value;
    }
}
