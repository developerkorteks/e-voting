<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'room_code',
        'tracking_code',
        'title',
        'organization',
        'buyer_name',
        'buyer_contact',
        'description',
        'status',
        'start_date',
        'end_date',
        'duration_days',
        'total_voters',
        'total_price',
        'payment_status',
        'gateway_invoice_id',
        'gateway_total_amount',
        'gateway_qris_string',
    ];

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(Token::class);
    }

    public static function toDatetimeLocal(?string $value): string
    {
        if (!$value) {
            return '';
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}/', $value)) {
            return substr($value, 0, 16);
        }

        $clean = trim(str_ireplace('WIB', '', $value));
        $clean = strtr($clean, [
            'Januari' => 'January', 'Februari' => 'February', 'Maret' => 'March',
            'Mei' => 'May', 'Juni' => 'June', 'Juli' => 'July',
            'Agustus' => 'August', 'Oktober' => 'October', 'Desember' => 'December',
            'Agt' => 'Aug', 'Okt' => 'Oct', 'Des' => 'Dec',
        ]);

        try {
            return Carbon::parse($clean)->format('Y-m-d\TH:i');
        } catch (\Throwable) {
            return '';
        }
    }
}
