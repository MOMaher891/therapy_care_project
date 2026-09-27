<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Models\Appointment;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-calendar';

    protected static string | \UnitEnum | null $navigationGroup = 'إدارة المواعيد والجدول';

    protected static ?string $modelLabel = 'حجز موعد';

    protected static ?string $pluralModelLabel = 'جدول الحجوزات (Appointments)';

    protected static ?int $navigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('بيانات الحجز والمريض')
                    ->schema([
                        Forms\Components\Select::make('patient_id')
                            ->label('المريض (Patient)')
                            ->relationship('patient', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('اسم المريض')
                                    ->required(),
                                Forms\Components\TextInput::make('phone')
                                    ->label('رقم الهاتف')
                                    ->tel()
                                    ->required(),
                                Forms\Components\TextInput::make('email')
                                    ->label('البريد الإلكتروني')
                                    ->email(),
                            ]),

                        Forms\Components\Select::make('session_plan_id')
                            ->label('نوع الجلسة / الخطة العلاجية (Plan)')
                            ->relationship('sessionPlan', 'name', fn (Builder $query) => $query->where('is_active', true)->orderBy('sort_order'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, \Filament\Forms\Set $set, \Filament\Forms\Get $get) {
                                if ($state) {
                                    $plan = \App\Models\SessionPlan::find($state);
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
                            ]),

                        Forms\Components\DatePicker::make('date')
                            ->label('تاريخ الجلسة (Date)')
                            ->required()
                            ->native(false)
                            ->default(today()),

                        Forms\Components\TimePicker::make('start_time')
                            ->label('وقت البدء (Start Time)')
                            ->required()
                            ->seconds(false)
                            ->live()
                            ->afterStateUpdated(function ($state, \Filament\Forms\Set $set, \Filament\Forms\Get $get) {
                                $planId = $get('session_plan_id');
                                if ($state && $planId) {
                                    $plan = \App\Models\SessionPlan::find($planId);
                                    if ($plan && $plan->duration_minutes) {
                                        $set('end_time', Carbon::parse($state)->addMinutes($plan->duration_minutes)->format('H:i'));
                                    }
                                }
                            }),

                        Forms\Components\TimePicker::make('end_time')
                            ->label('وقت الانتهاء (End Time)')
                            ->required()
                            ->seconds(false)
                            ->after('start_time'),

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

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الحجز / الشكوى')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('بيانات الدفع والتحصيل (Payment)')
                    ->schema([
                        Forms\Components\Select::make('payment_status')
                            ->label('حالة الدفع (Payment Status)')
                            ->options([
                                Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                                Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                            ])
                            ->default(Appointment::PAYMENT_STATUS_UNPAID)
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع (Payment Method)')
                            ->options([
                                Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                                Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                                Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                            ])
                            ->native(false),

                        Forms\Components\TextInput::make('amount')
                            ->label('قيمة الجلسة (Amount)')
                            ->numeric()
                            ->prefix('EGP'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient.name')
                    ->label('المريض')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Appointment $record): string => $record->patient?->phone ?? ''),

                Tables\Columns\TextColumn::make('sessionPlan.name')
                    ->label('نوع الجلسة / الخطة')
                    ->badge()
                    ->color('info')
                    ->placeholder('جلسة مخصصة')
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('date')
                    ->label('التاريخ')
                    ->date('l، d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('time')
                    ->label('الموعد')
                    ->state(fn (Appointment $record) => Carbon::parse($record->start_time)->format('h:i A') . ' - ' . Carbon::parse($record->end_time)->format('h:i A')),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Appointment::STATUS_PENDING => 'قيد الانتظار',
                        Appointment::STATUS_CONFIRMED => 'مؤكد',
                        Appointment::STATUS_COMPLETED => 'مكتمل',
                        Appointment::STATUS_CANCELLED => 'ملغي',
                        Appointment::STATUS_REJECTED => 'مرفوض',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Appointment::STATUS_PENDING => 'warning',
                        Appointment::STATUS_CONFIRMED => 'info',
                        Appointment::STATUS_COMPLETED => 'success',
                        Appointment::STATUS_CANCELLED => 'gray',
                        Appointment::STATUS_REJECTED => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('حالة الدفع')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Appointment::PAYMENT_STATUS_PAID => 'مدفوع',
                        Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Appointment::PAYMENT_STATUS_PAID => 'success',
                        Appointment::PAYMENT_STATUS_UNPAID => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Appointment::PAYMENT_METHOD_CASH => 'كاش (Cash)',
                        Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش',
                        Appointment::PAYMENT_METHOD_CARD => 'بطاقة',
                        default => '—',
                    })
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('EGP')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('حالة الحجز')
                    ->options([
                        Appointment::STATUS_PENDING => 'قيد الانتظار (Pending)',
                        Appointment::STATUS_CONFIRMED => 'مؤكد (Confirmed)',
                        Appointment::STATUS_COMPLETED => 'مكتمل (Completed)',
                        Appointment::STATUS_CANCELLED => 'ملغي (Cancelled)',
                        Appointment::STATUS_REJECTED => 'مرفوض (Rejected)',
                    ]),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('حالة الدفع')
                    ->options([
                        Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                        Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                    ]),

                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('appointment_date')
                            ->label('تاريخ محدد')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['appointment_date'],
                            fn (Builder $query, $date): Builder => $query->whereDate('date', $date),
                        );
                    }),

                Tables\Filters\Filter::make('today')
                    ->label('مواعيد اليوم فقط')
                    ->query(fn (Builder $query): Builder => $query->whereDate('date', today())),
            ])
            ->actions([
                // Quick Action: Confirm pending appointment
                \Filament\Actions\Action::make('confirm')
                    ->label('تأكيد')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === Appointment::STATUS_PENDING)
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد حجز الموعد')
                    ->modalDescription('هل أنت متأكد من رغبتك في تأكيد هذا الحجز وإبلاغ المريض؟')
                    ->action(function (Appointment $record) {
                        $record->update(['status' => Appointment::STATUS_CONFIRMED]);
                        Notification::make()
                            ->title('تم تأكيد الحجز بنجاح')
                            ->success()
                            ->send();
                    }),

                // Quick Action: Reject pending appointment
                \Filament\Actions\Action::make('reject')
                    ->label('رفض')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Appointment $record): bool => $record->status === Appointment::STATUS_PENDING)
                    ->requiresConfirmation()
                    ->modalHeading('رفض الحجز')
                    ->modalDescription('هل أنت متأكد من رفض هذا الحجز؟')
                    ->action(function (Appointment $record) {
                        $record->update(['status' => Appointment::STATUS_REJECTED]);
                        Notification::make()
                            ->title('تم رفض الحجز')
                            ->warning()
                            ->send();
                    }),

                // Quick Action: Complete appointment & record payment
                \Filament\Actions\Action::make('complete')
                    ->label('إتمام الجلسة')
                    ->icon('heroicon-o-check-badge')
                    ->color('primary')
                    ->visible(fn (Appointment $record): bool => !in_array($record->status, [Appointment::STATUS_COMPLETED, Appointment::STATUS_REJECTED, Appointment::STATUS_CANCELLED]))
                    ->modalHeading('إتمام الجلسة وتسجيل بيانات التحصيل')
                    ->form([
                        Forms\Components\Select::make('payment_status')
                            ->label('حالة الدفع (Payment Status)')
                            ->options([
                                Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                                Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                            ])
                            ->default(Appointment::PAYMENT_STATUS_PAID)
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع (Payment Method)')
                            ->options([
                                Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                                Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                                Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                            ])
                            ->default(Appointment::PAYMENT_METHOD_CASH)
                            ->native(false),

                        Forms\Components\TextInput::make('amount')
                            ->label('المبلغ المحصل (Amount)')
                            ->numeric()
                            ->prefix('EGP')
                            ->default(fn (Appointment $record) => $record->amount),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة والتشخيص')
                            ->placeholder('أضف أي ملاحظات طبية أو توصيات للجلسة القادمة'),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        $record->update([
                            'status' => Appointment::STATUS_COMPLETED,
                            'payment_status' => $data['payment_status'],
                            'payment_method' => $data['payment_method'] ?? $record->payment_method,
                            'amount' => $data['amount'] ?? $record->amount,
                            'notes' => !empty($data['notes'])
                                ? ($record->notes ? $record->notes . "\n---\n" . $data['notes'] : $data['notes'])
                                : $record->notes,
                        ]);

                        Notification::make()
                            ->title('تم إتمام الجلسة وتسجيل بيانات الدفع بنجاح')
                            ->success()
                            ->send();
                    }),

                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
