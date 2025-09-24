<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientPageSections extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'page_section_id',
        'file_image_name',
        'background_color',
        'color',
        'caption',
        'paragraph_text',
    ];
}
