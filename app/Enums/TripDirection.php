<?php

namespace App\Enums;

enum TripDirection: string
{
    case Outbound = 'outbound';   // ذهاب: من موقع الصعود إلى الجامعة
    case Returning = 'return';    // عودة: من الجامعة إلى موقع النزول
}