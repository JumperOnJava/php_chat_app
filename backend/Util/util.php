<?php


function createToken($username)
{
    return $username."$".generateRandomString(128);
}

function getUsernameFromToken($token)
{
    return explode("$", $token)[0];
}

function generateRandomString($length) {
    return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
}

