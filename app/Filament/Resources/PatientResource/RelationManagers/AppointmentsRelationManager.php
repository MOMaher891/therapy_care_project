<?php

namespace App\Filament\Resources\PatientResource\RelationManagers;

use App\Models\Appointment;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'سجل الحجوزات والجلسات (Appointments History)';

    protected static ?string $modelLabel = 'حجز';

    protected static ?string $pluralModelLabel = 'الحجوزات';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\DatePicker::make('date')
                    ->label('تاريخ الحجز')
                    ->required()
                    ->native(false),

                Forms\Components\TimePicker::make('start_time')
                    ->label('وقت البدء')
                    ->required()
                    ->seconds(false),

                Forms\Components\TimePicker::make('end_time')
                    ->label('وقت الانتهاء')
                    ->required()
                    ->seconds(false)
                    ->after('start_time'),

                Forms\Components\Select::make('status')
                    ->label('حالة الحجز')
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
                    ->label('حالة الدفع')
                    ->options([
                        Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                        Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                    ])
                    ->default(Appointment::PAYMENT_STATUS_UNPAID)
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options([
                        Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                        Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                        Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                    ])
                    ->native(false),

                Forms\Components\TextInput::make('amount')
                    ->label('المبلغ')
                    ->numeric()
                    ->prefix('EGP'),

                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات الجلسة')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('date')
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('التاريخ')
                    ->date('Y-m-d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('time')
                    ->label('الوقت')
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
                    ->label('الدفع')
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
                        Appointment::PAYMENT_METHOD_CASH => 'كاش',
                        Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش',
                        Appointment::PAYMENT_METHOD_CARD => 'بطاقة',
                        default => '—',
                    })
                    ->color('gray'),

                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('EGP')
                    ->placeholder('—'),
            ])
            ->defaultSort('date', 'desc')
            ->headerActions([
                \Filament\Actions\CreateAction::make()->label('إضافة حجز جديد'),
            ])
            ->actions([
                \Filament\Actions\Action::make('confirm')
                    ->label('تأكيد')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Appointment $record): bool => $record->status === Appointment::STATUS_PENDING)
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد الحجز')
                    ->modalDescription('هل أنت متأكد من تأكيد موعد هذا الحجز؟')
                    ->action(function (Appointment $record) {
                        $record->update(['status' => Appointment::STATUS_CONFIRMED]);
                        Notification::make()
                            ->title('تم تأكيد الحجز بنجاح')
                            ->success()
                            ->send();
                    }),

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

                \Filament\Actions\Action::make('complete')
                    ->label('إتمام ودفع')
                    ->icon('heroicon-o-check-badge')
                    ->color('primary')
                    ->visible(fn (Appointment $record): bool => !in_array($record->status, [Appointment::STATUS_COMPLETED, Appointment::STATUS_REJECTED, Appointment::STATUS_CANCELLED]))
                    ->form([
                        Forms\Components\Select::make('payment_status')
                            ->label('حالة الدفع')
                            ->options([
                                Appointment::PAYMENT_STATUS_PAID => 'مدفوع (Paid)',
                                Appointment::PAYMENT_STATUS_UNPAID => 'غير مدفوع (Unpaid)',
                            ])
                            ->default(Appointment::PAYMENT_STATUS_PAID)
                            ->required(),

                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع')
                            ->options([
                                Appointment::PAYMENT_METHOD_CASH => 'نقداً (Cash)',
                                Appointment::PAYMENT_METHOD_VODAFONE_CASH => 'فودافون كاش (Vodafone Cash)',
                                Appointment::PAYMENT_METHOD_CARD => 'بطاقة بنكية (Card)',
                            ])
                            ->default(Appointment::PAYMENT_METHOD_CASH),

                        Forms\Components\TextInput::make('amount')
                            ->label('المبلغ المحصل')
                            ->numeric()
                            ->prefix('EGP'),

                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات الجلسة'),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        $record->update([
                            'status' => Appointment::STATUS_COMPLETED,
                            'payment_status' => $data['payment_status'],
                            'payment_method' => $data['payment_method'] ?? $record->payment_method,
                            'amount' => $data['amount'] ?? $record->amount,
                            'notes' => !empty($data['notes']) ? ($record->notes ? $record->notes . "\n" . $data['notes'] : $data['notes']) : $record->notes,
                        ]);

                        Notification::make()
                            ->title('تم إتمام الجلسة وتسجيل الدفع بنجاح')
                            ->success()
                            ->send();
                    }),

                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }
}
