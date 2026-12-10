<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'pan_number',
        'address',
        'city',
        'state',
        'pincode',
        'avatar',
        'standard_grade',
        'verification_status',
        'is_active',
        'qualification',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'standard_grade' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCollaborator(): bool
    {
        return $this->role === 'collaborator';
    }

    public function isAdminOrCollaborator(): bool
    {
        return in_array($this->role, ['admin', 'collaborator'], true);
    }

    public function collaboratorProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Collaborator::class, 'user_id');
    }

    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function investmentAccounts(): HasMany
    {
        return $this->hasMany(CustomerInvestmentAccount::class);
    }

    public function cashCuttingBookings(): HasMany
    {
        return $this->hasMany(CashCuttingBooking::class);
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(Standard::class, 'standard_grade', 'standard_number');
    }

    public function coursesAsMentor(): HasMany
    {
        return $this->hasMany(Course::class, 'mentor_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(CoursePurchase::class, 'user_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function examSubmissions(): HasMany
    {
        return $this->hasMany(ExamSubmission::class, 'student_id');
    }

    public function doubts(): HasMany
    {
        return $this->hasMany(Doubt::class, 'student_id');
    }

    public function assignedDoubts(): HasMany
    {
        return $this->hasMany(Doubt::class, 'mentor_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function hasPurchasedCourse(int|Course $course): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $courseId = $course instanceof Course ? $course->id : $course;

        if ($this->isMentor()) {
            return Course::where('id', $courseId)->where('mentor_id', $this->id)->exists();
        }

        // Student purchase check:
        // Free course or approved purchase
        $isFree = Course::where('id', $courseId)->where('is_free', true)->exists();
        if ($isFree) {
            return true;
        }

        return $this->purchases()
            ->where('course_id', $courseId)
            ->where('payment_status', 'completed')
            ->exists();
    }

    public function avatarUrl(): string
    {
        if ($this->avatar) {
            return asset($this->avatar);
        }

        // Friendly kid/avatar generator based on name
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=6366F1&color=fff&rounded=true&bold=true";
    }
}
