<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rules\Unique;

// custom rule with modifyRuleUsing is added to make sure that admin can not add two identical books to the database
class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->string()->maxLength(255)
                    ->required()->unique(modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('author', $get('author')))
                    ->validationMessages([
                        'unique' => 'This book by this author is already in the database.',
                    ]),
                TextInput::make('author')->string()->maxLength(255)
                    ->required(),
                Select::make('status')
                    ->options([
                        'want_to_read' => 'Want to read',
                        'reading' => 'Reading',
                        'read' => 'Read',
                    ])
                    ->default('want_to_read')
                    ->required(),
                Select::make('categories')->relationship('categories', 'name')->multiple()->preload()->searchable(),
                // prohibitedUnless because rating only makes sense once status is set to read
                // requiredIf if status is set to read giving a rate is a must
                TextInput::make('rating')
                    ->integer()->minValue(1)->maxValue(5)->requiredIf('status', 'read')->prohibitedUnless('status', 'read')->validationMessages([
                        'prohibited_unless' => 'You can only rate a book after you have read it.',
                        'required_if' => 'Please rate the book once you have read it.'
                    ]),
                Textarea::make('notes')->maxLength(2000)
                    ->columnSpanFull(),
                TextInput::make('cover_url')
                    ->url()->label('cover url')->maxLength(255),
                TextInput::make('isbn')->label('ISBN')->regex('/^(\d{9}[\dX]|\d{13})$/')->validationMessages(['regex' => 'ISBN must be 10 or 13 characters (ISBN-10 may end with X)'])->unique(),
            ]);
    }
}
