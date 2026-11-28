<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'diproses';

    public const STATUS_SHIPPED = 'dikirim';

    public const STATUS_COMPLETED = 'selesai';

    public const STATUS_CANCELLED = 'dibatalkan';

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'delivery_address',
        'delivery_date',
        'greeting_card',
        'payment_method',
        'status',
        'total_amount',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'total_amount' => 'integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu Konfirmasi',
            self::STATUS_PROCESSING => 'Sedang Dirangkai',
            self::STATUS_SHIPPED => 'Dalam Pengiriman',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function paymentMethods(): array
    {
        return [
            'transfer_bca' => 'Transfer Bank BCA',
            'qris' => 'QRIS (E-Wallet & Mobile Banking)',
            'cod' => 'Bayar di Tempat (COD)',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function formattedTotal(): string
    {
        return 'Rp '.number_format($this->total_amount, 0, ',', '.');
    }

    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-50 text-amber-800 ring-amber-600/20',
            self::STATUS_PROCESSING => 'bg-sky-50 text-sky-800 ring-sky-600/20',
            self::STATUS_SHIPPED => 'bg-indigo-50 text-indigo-800 ring-indigo-600/20',
            self::STATUS_COMPLETED => 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
            self::STATUS_CANCELLED => 'bg-rose-50 text-rose-800 ring-rose-600/20',
            default => 'bg-stone-100 text-stone-700 ring-stone-600/20',
        };
    }

    public function paymentMethodLabel(): string
    {
        return self::paymentMethods()[$this->payment_method] ?? $this->payment_method;
    }
}
