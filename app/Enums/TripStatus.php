<?php

namespace App\Enums;

enum TripStatus: string
{
    case Draft = 'draft';           // اقتراح، لسا ما اعتمده المشرف
    case Published = 'published';   // معتمدة وظاهرة للطلاب
}