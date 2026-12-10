<?php

namespace App\Support;

/** Shared validation patterns (spec section 5). */
class Rules
{
    public const NAME = "/^[\p{L}\p{M}][\p{L}\p{M}\s'\-]*$/u";

    public const PHONE = '/^(09\d{9}|\+639\d{9})$/';

    public const PLATE = '/^[A-Z0-9]{2,4}[- ]?[A-Z0-9]{2,4}$/i';

    public const DECAL = '/^[A-Za-z0-9 ]*$/';
}
