<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use App\Models\Appointment;
use App\Models\SessionPlan;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Illuminate\Database\Eloquent\Builder;

class ViewPatient extends ViewRecord
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('createAppointment')
                ->label('حجز زيارة / جلسة جديدة')
                ->icon('heroicon-o-calendar-days')
                ->color('primary')
                ->visible(fn () => auth()->user()?->hasPermission(User::PERM_APPOINTMENTS_CREATE) ?? false)
                ->modalHeading(fn () => 'حجز زيارة / جلسة جديدة للمريض: ' . $this->record->name)
                ->modalDescription('قم بتسجيل موعد الجلسة، نوع الخطة العلاجية، والتفاصيل المالية والملاحظات.')
                ->modalWidth('3xl')
                ->form([
                    Grid::make(2)
                        ->schema([
                            Forms\Components\Select::make('session_plan_id')
                                ->label('نوع الجلسة / الخطة العلاجية (Plan)')
                                ->options(fn () => SessionPlan::query()->where('is_active', true)->orderBy('sort_order')->pluck('name', 'id'))
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(function ($state, $set, $get) {
                                    if ($state) {
                                        $plan = SessionPlan::find($state);
                                        if ($plan) {
                                            $set('amount', $plan->price);
                                            $startTime = $get('start_time');
                                            if ($startTime && $plan->duration_minutes) {
                                                $endTime = Carbon::parse($startTime)->addMinutes($plan->duration_minutes)->format('H:i');
                                                $set('end_time', $endTime);
                                            }
                                        }
                                    }
                                })
                                ->createOptionForm([
                                    Forms\Components\TextInput::make('name')->label('اسم الخطة')->required(),
                                    Forms\Components\TextInput::make('price')->label('السعر')->numeric()->required()->prefix('EGP'),
                                    Forms\Components\TextInput::make('duration_minutes')->label('المدة بالدقائق')->numeric()->default(45),
                                ])
                                ->columnSpanFull(),

                            Forms\Components\DatePicker::make('date')
                                ->label('تاريخ الجلسة (Date)')
                                ->required()
                                ->native(false)
                                ->default(today()),

                            Forms\Components\TimePicker::make('start_time')
                                ->label('وقت البدء (Start Time)')
                                ->required()
                                ->seconds(false)
                                ->default(now()->format('H:i'))
                                ->live()
                                ->afterStateUpdated(function ($state, $set, $get) {
                                    $planId = $get('session_plan_id');
                                    if ($state && $planId) {
                                        $plan = SessionPlan::find($planId);
                                        if ($plan && $plan->duration_minutes) {
                                            $set('end_time', Carbon::parse($state)->addMinutes($plan->duration_minutes)->format('H:i'));
                                        }
                                    }
                                }),

                            Forms\Components\TimePicker::make('end_time')
                                ->label('وقت الانتهاء (End Time)')
                                ->required()
                                ->seconds(false)
                                ->default(now()->addMinutes(45)->format('H:i'))
                                ->rules([
                                    fn ($get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                                        $startTime = $get('start_time');
                                        if (! $startTime || ! $value) {
                                            return;
                                        }
                                        if ($startTime === $value) {
                                            $fail('وقت الانتهاء لا يمكن أن يكون نفس وقت البدء.');
                                            return;
                                        }
                                        $start = Carbon::parse($startTime);
                                        $end = Carbon::parse($value);
                                        if ($end->lessThan($start)) {
                                            $durationHours = $start->diffInMinutes($end->copy()->addDay()) / 60;
                                            if ($durationHours > 12) {
                                                $fail('وقت الانتهاء يجب أن يكون بعد وقت البدء.');
                                            }
                                        }
                                    },
                                ]),

                            Forms\Components\Select::make('status')
                                ->label('حالة الحجز (Status)')
                                ->options([
                                    Appointment::STATUS_PENDING => 'قيد الانتظار (Pending)',
                                    Appointment::STATUS_CONFIRMED => 'مؤكد (Confirmed)',
                                    Appointment::STATUS_COMPLETED => 'مكتمل (Completed)',
                                    Appointment::STATUS_CANCELLED => 'ملغي (Cancelled)',
                                    Appointment::STATUS_REJECTED => 'مرفوض (Rejected)',
                                ])
                                ->default(Appointment::STATUS_PENDING)
                                ->required()
                                ->native(false),

                            Forms\Components\Select::make('payment_status')
                                ->label('حالة الدفع (Payment Status)')
                                ->options([
                                    Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                                    Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                                ])
                                ->default(Appointment::PAYMENT_STATUS_UNPAID)
                                ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                                ->required()
                                ->native(false),

                            Forms\Components\Select::make('payment_method')
                                ->label('طريقة الدفع (Payment Method)')
                                ->options([
                                    Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                                    Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                                    Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                                ])
                                ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                                ->native(false),

                            Forms\Components\TextInput::make('amount')
                                ->label('المبلغ (Amount)')
                                ->numeric()
                                ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_PAYMENTS_MANAGE) ?? false))
                                ->prefix('EGP'),

                            Forms\Components\Textarea::make('preparation_notes')
                                ->label('ملاحظات التحضير للجلسة (Pre-Session Notes) 📋')
                                ->placeholder('اكتب هنا خطة الجلسة، المحاور المراد مناقشتها، الأسئلة، الواجب المنزلي السابق...')
                                ->rows(3)
                                ->visible(fn () => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                                ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                                ->columnSpanFull(),

                            Forms\Components\Textarea::make('notes')
                                ->label('ملاحظات الجلسة والتشخيص والتوصيات (Clinical Notes) 🩺')
                                ->placeholder('اكتب هنا ملاحظات أثناء أو بعد انتهاء الجلسة، التوصيات، والمهام...')
                                ->rows(3)
                                ->visible(fn () => auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_VIEW) ?? false)
                                ->disabled(fn () => ! (auth()->user()?->hasPermission(User::PERM_CLINICAL_NOTES_EDIT) ?? false))
                                ->columnSpanFull(),
                        ]),
                ])
                ->action(function (array $data) {
                    $data['patient_id'] = $this->record->id;
                    Appointment::create($data);

                    Notification::make()
                        ->title('تم حجز الزيارة / الجلسة بنجاح')
                        ->success()
                        ->send();
                }),

            Actions\EditAction::make(),
        ];
    }
}
