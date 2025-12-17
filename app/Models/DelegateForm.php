<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DelegateForm extends Model
{
    use HasFactory;

    /**
     * Explicit table name (good practice)
     */
    protected $table = 'delegate_forms';

    /**
     * Mass assignable attributes
     * (Only fields that can be safely written via forms)
     */
    protected $fillable = [
        'form_no',
        'reference_id',

        'firstname',
        'lastname',

        'address',
        'city',
        'pincode',
        'country',

        'email',
        'phone',

        'dob',
        'gender',
        'category',

        'image',
        'id_doc',
        'id_number',
        'doc_proof',
        'identity_proof',

        'pick_location',

        'is_agree',

        'payment',
        'razorpay_payment_id',
        'upi_transaction_id',
        'pay_method',
        'amount',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'dob'       => 'date',
        'is_agree'  => 'boolean',
        'amount'    => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Default attribute values
     */
    protected $attributes = [
        'payment' => 'pending',
        'amount'  => 0.00,
        'is_agree' => false,
    ];

    /* =====================================================
       QUERY SCOPES (OPTIONAL BUT PRODUCTION-USEFUL)
    ====================================================== */

    /**
     * Only completed payments
     */
    public function scopePaid($query)
    {
        return $query->where('payment', 'completed');
    }

    /**
     * Only pending payments
     */
    public function scopePending($query)
    {
        return $query->where('payment', 'pending');
    }

    /**
     * Filter by category
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
