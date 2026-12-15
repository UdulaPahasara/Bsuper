<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateProductRequest extends StoreProductRequest
{
    // Inherits product validation rules; image remains nullable on update.
}

