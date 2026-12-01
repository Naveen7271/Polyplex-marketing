<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactEnquiry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'city',
        'state',
        'country',
        'nature_of_enquiry',
        'product_category',
        'printing_technology',
        'application_requirement',
        'message',
        'privacy_agreed',
        'is_read',
        'read_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'privacy_agreed' => 'boolean',
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }
}
