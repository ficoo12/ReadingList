<?php

namespace App\Enums;

enum BookStatus: string 
{
  case WantToRead = 'want_to_read';
  case Reading = 'reading';
  case Read = 'read';
}