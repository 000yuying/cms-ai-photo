<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Services\ImageCompressionService;
use App\Services\GeminiAIService;
use Illuminate\Http\UploadedFile;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('商品圖片')
                    ->schema([
                        Forms\Components\FileUpload::make('image_path')
                            ->image()
                            ->directory('products')
                            ->saveUploadedFileUsing(function (UploadedFile $file, ImageCompressionService $service) {
                                return $service->compress($file, 'products');
                            })
                            ->columnSpanFull()
                            ->hintAction(
                                Action::make('generateAIContent')
                                    ->label('AI 自動生成文案')
                                    ->icon('heroicon-m-sparkles')
                                    ->action(function (Forms\Set $set, $state, GeminiAIService $service) {
                                        if (!$state) {
                                            Notification::make()
                                                ->title('請先上傳圖片')
                                                ->danger()
                                                ->send();
                                            return;
                                        }

                                        try {
                                            $imageData = Storage::disk('public')->get($state);
                                            $mimeType = Storage::disk('public')->mimeType($state);
                                            
                                            $result = $service->analyzeImage($imageData, $mimeType);

                                            $set('title.zh_TW', $result['zh_TW']['title']);
                                            $set('seo_description.zh_TW', $result['zh_TW']['description']);
                                            $set('title.en', $result['en']['title']);
                                            $set('seo_description.en', $result['en']['description']);

                                            Notification::make()
                                                ->title('文案已自動生成')
                                                ->success()
                                                ->send();
                                        } catch (\Exception $e) {
                                            Notification::make()
                                                ->title('AI 生成失敗')
                                                ->body($e->getMessage())
                                                ->danger()
                                                ->send();
                                        }
                                    })
                            ),
                    ]),

                Forms\Components\Tabs::make('Languages')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('繁體中文')
                            ->schema([
                                Forms\Components\TextInput::make('title.zh_TW')
                                    ->label('商品名稱')
                                    ->required(),
                                Forms\Components\Textarea::make('seo_description.zh_TW')
                                    ->label('SEO 描述')
                                    ->rows(5),
                            ]),
                        Forms\Components\Tabs\Tab::make('English')
                            ->schema([
                                Forms\Components\TextInput::make('title.en')
                                    ->label('Product Title')
                                    ->required(),
                                Forms\Components\Textarea::make('seo_description.en')
                                    ->label('SEO Description')
                                    ->rows(5),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('圖片'),
                Tables\Columns\TextColumn::make('title.zh_TW')
                    ->label('商品名稱 (中)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title.en')
                    ->label('Product Title (EN)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
