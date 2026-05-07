<?php

namespace App\Enums;

enum MenuTarget: string
{
    case SameTab = '_self';
    case NewTab = '_blank';
}
