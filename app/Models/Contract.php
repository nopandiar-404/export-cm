<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contract_number',
        'contract_name',
        'client_id',
        'description',
        'start_date',
        'end_date',
        'status',
        'grace_period_days',
        'actual_end_date',
        'termination_reason',
        'created_by'
    ];

    // Gunakan $casts untuk date fields (lebih modern dari $dates)
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'actual_end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'grace_period_days' => 'integer',
    ];

    protected $appends = [
        'days_remaining',
        'is_in_grace_period',
        'grace_period_end_date',
        'remaining_grace_period_days',
        'status_badge',
        'priority',
        'duration_in_days' // Tambahkan ini
    ];

    // Relationships
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function notifications()
    {
        return $this->hasMany(ContractNotification::class);
    }

    // Accessors
    public function getDaysRemainingAttribute()
    {
        if (in_array($this->status, ['expired', 'terminated'])) {
            return 0;
        }

        try {
            $endDate = $this->actual_end_date ?? $this->end_date;
            if (!$endDate) return 0;
            
            $days = Carbon::now()->diffInDays(Carbon::parse($endDate), false);
            return max(0, $days); // Pastikan tidak negatif
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function getIsInGracePeriodAttribute()
    {
        if ($this->status !== 'grace_period') {
            return false;
        }

        try {
            $gracePeriodEnd = Carbon::parse($this->end_date)->addDays($this->grace_period_days);
            return Carbon::now()->lte($gracePeriodEnd);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getGracePeriodEndDateAttribute()
    {
        try {
            if (!$this->end_date) return null;
            return Carbon::parse($this->end_date)->addDays($this->grace_period_days ?? 30);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getRemainingGracePeriodDaysAttribute()
    {
        if ($this->status !== 'grace_period') {
            return 0;
        }

        try {
            if (!$this->end_date) return 0;
            $gracePeriodEnd = Carbon::parse($this->end_date)->addDays($this->grace_period_days ?? 30);
            $remainingDays = Carbon::now()->diffInDays($gracePeriodEnd, false);
            return max(0, $remainingDays);
        } catch (\Exception $e) {
            return 0;
        }
    }

    // Tambahkan accessor untuk durasi kontrak
    public function getDurationInDaysAttribute()
    {
        try {
            if (!$this->start_date || !$this->end_date) return 0;
            return Carbon::parse($this->start_date)->diffInDays(Carbon::parse($this->end_date));
        } catch (\Exception $e) {
            return 0;
        }
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInGracePeriod($query)
    {
        return $query->where('status', 'grace_period');
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('status', 'active')
            ->whereDate('end_date', '<=', Carbon::now()->addDays($days))
            ->whereDate('end_date', '>=', Carbon::now());
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeTerminated($query)
    {
        return $query->where('status', 'terminated');
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('contract_number', 'like', "%{$search}%")
              ->orWhere('contract_name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereHas('client', function($clientQuery) use ($search) {
                  $clientQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
              });
        });
    }

    // Business Logic Methods
    public function canRenew()
    {
        return in_array($this->status, ['active', 'grace_period']) 
               && $this->days_remaining <= 30;
    }

    public function shouldNotify()
    {
        if ($this->status === 'active') {
            return $this->days_remaining <= 30;
        } elseif ($this->status === 'grace_period') {
            return $this->remaining_grace_period_days <= 7;
        }
        return false;
    }

    // Status Badge dengan HTML escape
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => ['color' => 'success', 'text' => 'Aktif', 'icon' => 'check-circle'],
            'grace_period' => ['color' => 'warning', 'text' => 'Masa Tenggang', 'icon' => 'clock'],
            'expired' => ['color' => 'danger', 'text' => 'Kadaluarsa', 'icon' => 'times-circle'],
            'terminated' => ['color' => 'secondary', 'text' => 'Dihentikan', 'icon' => 'ban']
        ];

        $status = $this->status;
        $badge = $badges[$status] ?? ['color' => 'secondary', 'text' => ucfirst($status), 'icon' => 'question-circle'];

        // Gunakan e() untuk escape HTML
        $html = '<span class="badge bg-' . e($badge['color']) . '">';
        $html .= '<i class="fas fa-' . e($badge['icon']) . ' me-1"></i>';
        $html .= e($badge['text']) . '</span>';
        
        return $html;
    }

    // Priority dengan status yang lebih detail
    public function getPriorityAttribute()
    {
        if ($this->status === 'grace_period') {
            $remainingDays = $this->remaining_grace_period_days;
            if ($remainingDays < 3) {
                return ['level' => 'high', 'text' => 'Tinggi', 'color' => 'danger'];
            } elseif ($remainingDays < 7) {
                return ['level' => 'medium', 'text' => 'Sedang', 'color' => 'warning'];
            } else {
                return ['level' => 'low', 'text' => 'Rendah', 'color' => 'info'];
            }
        }

        if ($this->status === 'active') {
            $daysRemaining = $this->days_remaining;
            if ($daysRemaining < 7) {
                return ['level' => 'high', 'text' => 'Tinggi', 'color' => 'danger'];
            } elseif ($daysRemaining < 14) {
                return ['level' => 'medium', 'text' => 'Sedang', 'color' => 'warning'];
            } elseif ($daysRemaining < 30) {
                return ['level' => 'low', 'text' => 'Rendah', 'color' => 'info'];
            }
        }

        return ['level' => 'none', 'text' => 'Normal', 'color' => 'secondary'];
    }

    // Boot method untuk event handlers
    protected static function boot()
    {
        parent::boot();

        // Auto-generate contract number jika kosong
        static::creating(function ($contract) {
            if (empty($contract->contract_number)) {
                $contract->contract_number = self::generateContractNumber();
            }
            
            // Set created_by jika kosong
            if (empty($contract->created_by) && auth()->check()) {
                $contract->created_by = auth()->id();
            }
        });

        // Auto-update status berdasarkan tanggal
        static::saving(function ($contract) {
            $contract->updateStatusBasedOnDate();
        });
    }

    // Method untuk generate contract number
    public static function generateContractNumber()
    {
        $prefix = 'CTR';
        $year = date('Y');
        $month = date('m');
        $sequence = static::whereYear('created_at', $year)
                         ->whereMonth('created_at', $month)
                         ->count() + 1;
        
        return sprintf('%s-%s%s-%04d', $prefix, $year, $month, $sequence);
    }

    // Method untuk update status otomatis berdasarkan tanggal
    public function updateStatusBasedOnDate()
    {
        if ($this->status === 'terminated') {
            return;
        }

        $now = Carbon::now();
        $endDate = Carbon::parse($this->end_date);
        $actualEndDate = $this->actual_end_date ? Carbon::parse($this->actual_end_date) : null;

        if ($actualEndDate && $actualEndDate->lt($now)) {
            $this->status = 'terminated';
            return;
        }

        if ($endDate->lt($now)) {
            $gracePeriodEnd = $endDate->copy()->addDays($this->grace_period_days ?? 30);
            
            if ($gracePeriodEnd->gte($now)) {
                $this->status = 'grace_period';
            } else {
                $this->status = 'expired';
            }
        } else {
            $this->status = 'active';
        }
    }

    // Formatted attributes
    public function getFormattedStartDateAttribute()
    {
        return $this->start_date ? $this->start_date->format('d/m/Y') : '-';
    }

    public function getFormattedEndDateAttribute()
    {
        return $this->end_date ? $this->end_date->format('d/m/Y') : '-';
    }

    public function getFormattedActualEndDateAttribute()
    {
        return $this->actual_end_date ? $this->actual_end_date->format('d/m/Y') : '-';
    }
}