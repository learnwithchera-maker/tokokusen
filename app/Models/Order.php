<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'order_code',
    'user_id',
    'customer_name',
    'customer_whatsapp',
    'design_source',
    'product_id',
    'custom_design_path',
    'wood_type_id',
    'height_cm',
    'width_cm',
    'area_m2',
    'quantity',
    'price_per_m2_snapshot',
    'total_price',
    'dp_amount',
    'deadline_date',
    'is_rush_order',
    'customer_notes',
    'admin_notes',
    'worker_note',
    'status',
    'rejection_reason',
    'dp_proof_path',
    'dp_paid_amount',
    'dp_uploaded_at',
    'dp_verified_at',
    'confirmed_at',
    'completed_at',
    'stock_deducted',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_MENUNGGU_KONFIRMASI = 'menunggu_konfirmasi';

    public const STATUS_MENUNGGU_DP = 'menunggu_dp';

    public const STATUS_VERIFIKASI_DP = 'verifikasi_dp';

    public const STATUS_DIKERJAKAN = 'dikerjakan';

    public const STATUS_FINISHING = 'finishing';

    public const STATUS_SIAP_KIRIM = 'siap_kirim';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DITOLAK = 'ditolak';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'height_cm' => 'integer',
            'width_cm' => 'integer',
            'area_m2' => 'decimal:2',
            'quantity' => 'integer',
            'price_per_m2_snapshot' => 'integer',
            'total_price' => 'integer',
            'dp_amount' => 'integer',
            'dp_paid_amount' => 'integer',
            'deadline_date' => 'date',
            'is_rush_order' => 'boolean',
            'stock_deducted' => 'boolean',
            'dp_uploaded_at' => 'datetime',
            'dp_verified_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get human-readable Bahasa Indonesia labels for all order statuses.
     *
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            self::STATUS_MENUNGGU_KONFIRMASI => 'Menunggu Konfirmasi',
            self::STATUS_MENUNGGU_DP => 'Menunggu Pembayaran DP',
            self::STATUS_VERIFIKASI_DP => 'Menunggu Verifikasi',
            self::STATUS_DIKERJAKAN => 'Dikerjakan',
            self::STATUS_FINISHING => 'Finishing',
            self::STATUS_SIAP_KIRIM => 'Siap Kirim',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DITOLAK => 'Ditolak',
        ];
    }

    /**
     * Generate a unique order code like KSN-261207-7K3MP.
     */
    public static function generateOrderCode(): string
    {
        do {
            $code = 'KSN-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (self::where('order_code', $code)->exists());

        return $code;
    }

    /**
     * Normalize Indonesian phone numbers to international WhatsApp digits (62...).
     */
    public static function normalizeWhatsAppNumber(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    /**
     * Format Rupiah helper.
     */
    public static function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Get the customer user who owns this order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the template product associated with this order.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the selected wood type for this order.
     */
    public function woodType(): BelongsTo
    {
        return $this->belongsTo(WoodType::class);
    }

    /**
     * Get chronological status tracking logs.
     */
    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->orderBy('created_at')->orderBy('id');
    }

    /**
     * Get financial transactions linked to this order.
     */
    public function financialTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    /**
     * Get localized status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    /**
     * Get semantic badge variant for Stitch design tokens.
     */
    public function getStatusVariantAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU_KONFIRMASI, self::STATUS_MENUNGGU_DP, self::STATUS_VERIFIKASI_DP => 'warning',
            self::STATUS_SIAP_KIRIM, self::STATUS_SELESAI => 'success',
            self::STATUS_DITOLAK => 'error',
            default => 'neutral',
        };
    }

    /**
     * Get display title for the design source.
     */
    public function getDesignTitleAttribute(): string
    {
        if ($this->design_source === 'template') {
            return $this->product?->name ?? 'Desain Template Toko';
        }

        return 'Desain Custom Pelanggan';
    }

    /**
     * Get formatted total price in Rupiah.
     */
    public function getFormattedTotalAttribute(): string
    {
        return self::formatRupiah($this->total_price);
    }

    /**
     * Get formatted DP amount in Rupiah.
     */
    public function getFormattedDpAttribute(): string
    {
        return self::formatRupiah($this->dp_amount);
    }

    /**
     * Get public URL for uploaded DP proof.
     */
    public function getDpProofUrlAttribute(): ?string
    {
        if (! $this->dp_proof_path) {
            return null;
        }

        return '/storage/'.ltrim($this->dp_proof_path, '/');
    }

    /**
     * Get public URL for custom uploaded design.
     */
    public function getCustomDesignUrlAttribute(): ?string
    {
        if (! $this->custom_design_path) {
            return null;
        }

        return '/storage/'.ltrim($this->custom_design_path, '/');
    }

    /**
     * Get thumbnail image URL for order list cards.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->design_source === 'template' && $this->product?->image_url) {
            return $this->product->image_url;
        }

        if ($this->custom_design_path && ! str_ends_with(strtolower($this->custom_design_path), '.pdf')) {
            return $this->custom_design_url;
        }

        return null;
    }

    /**
     * Build a prefilled WhatsApp URL to the customer.
     */
    public function customerWhatsAppUrl(string $message): string
    {
        $number = self::normalizeWhatsAppNumber($this->customer_whatsapp);

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    /**
     * Build a prefilled WhatsApp URL to the shop admin.
     */
    public function adminWhatsAppUrl(?string $message = null): string
    {
        $settings = ShopSetting::current();
        $number = self::normalizeWhatsAppNumber($settings->whatsapp_number);
        $text = $message ?? "Halo {$settings->shop_name}, saya ingin menanyakan pesanan dengan kode {$this->order_code} ({$this->design_title}).";

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }
}
