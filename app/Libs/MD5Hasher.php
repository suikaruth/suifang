<?php

namespace App\Libs;

use Illuminate\Contracts\Hashing\Hasher;

class MD5Hasher implements Hasher
{
    public function check($value, $hashedValue, array $options = [])
    {

        return $this->make($value) === $hashedValue;
    }

    public function needsRehash($hashedValue, array $options = [])
    {
        return false;
    }

    public function make($value, array $options = [])
    {
        $value = env('APP_MD5_SALT', '').$value;

        if(env('APP_MD5'))
            return md5($value);
        return $value;
    }

}